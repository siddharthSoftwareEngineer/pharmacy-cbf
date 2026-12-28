<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryReviewLog;
use App\Models\InventoryTransaction;
use App\Models\Medicine;
use App\Models\PharmacyProfile;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $status = $request->query('status');

        $medicines = Medicine::query()
            ->with(['category', 'manufacturer', 'stock'])
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('name', 'like', "%{$search}%")->orWhere('product_code', 'like', "%{$search}%")->orWhere('generic_name', 'like', "%{$search}%")))
            ->when(filled($status), fn ($q) => $q->whereHas('stock', fn ($sq) => $sq->where('stock_status', $status)))
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return view('admin.inventory.index', compact('medicines', 'search', 'status'));
    }

    public function lowStock(): View
    {
        $medicines = Medicine::query()
            ->with(['category', 'manufacturer', 'stock'])
            ->whereHas('stock', fn ($q) => $q->where('stock_status', 'low_stock'))
            ->orderBy('name')
            ->paginate(25);

        return view('admin.inventory.low-stock', compact('medicines'));
    }

    public function outOfStock(): View
    {
        $medicines = Medicine::query()
            ->with(['category', 'manufacturer', 'stock'])
            ->whereHas('stock', fn ($q) => $q->where('stock_status', 'out_of_stock'))
            ->orderBy('name')
            ->paginate(25);

        return view('admin.inventory.out-of-stock', compact('medicines'));
    }

    public function bulkUpdateForm(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $medicines = Medicine::query()
            ->with(['category', 'stock'])
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('product_code', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate(40)
            ->withQueryString();

        return view('admin.inventory.bulk-update', compact('medicines', 'search'));
    }

    public function processBulkUpdate(Request $request, InventoryService $inventoryService): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
            'items' => ['required', 'array'],
            'items.*.medicine_id' => ['required', 'integer', 'exists:medicines,id'],
            'items.*.available_quantity' => ['required', 'integer', 'min:0'],
            'items.*.low_stock_threshold' => ['nullable', 'integer', 'min:0'],
        ]);

        $changed = [];
        foreach ($data['items'] as $row) {
            $medicine = Medicine::with('stock')->find($row['medicine_id']);
            if (! $medicine) {
                continue;
            }
            $prevQty = $medicine->stock?->available_quantity ?? 0;
            $prevThresh = $medicine->stock?->low_stock_threshold ?? 10;
            $newQty = (int) $row['available_quantity'];
            $newThresh = isset($row['low_stock_threshold']) ? (int) $row['low_stock_threshold'] : $prevThresh;

            if ($newQty !== $prevQty || $newThresh !== $prevThresh) {
                $changed[] = [
                    'medicine_id' => $medicine->id,
                    'available_quantity' => $newQty,
                    'low_stock_threshold' => $newThresh,
                ];
            }
        }

        if ($changed === []) {
            return back()->with('success', 'No stock quantities were changed.');
        }

        $count = $inventoryService->bulkUpdateStock($changed, $data['reason']);

        return back()->with('success', "Bulk stock update completed for {$count} medicine(s).");
    }

    public function adjustmentForm(): View
    {
        $medicines = Medicine::query()->with('stock')->orderBy('name')->get(['id', 'name', 'product_code', 'packaging_unit']);

        return view('admin.inventory.adjustment', compact('medicines'));
    }

    public function storeAdjustment(Request $request, InventoryService $inventoryService): RedirectResponse
    {
        $data = $request->validate([
            'medicine_id' => ['required', 'exists:medicines,id'],
            'available_quantity' => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['nullable', 'integer', 'min:0'],
            'adjustment_reason' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'batch_number' => ['nullable', 'string', 'max:80'],
            'expiry_date' => ['nullable', 'date'],
        ]);

        $medicine = Medicine::findOrFail($data['medicine_id']);

        $inventoryService->updateStock(
            medicine: $medicine,
            newQuantity: (int) $data['available_quantity'],
            reason: $data['adjustment_reason'],
            transactionType: 'adjustment',
            lowStockThreshold: isset($data['low_stock_threshold']) ? (int) $data['low_stock_threshold'] : null,
            notes: $data['notes'] ?? null,
            batchNumber: $data['batch_number'] ?? null,
            expiryDate: $data['expiry_date'] ?? null,
        );

        return back()->with('success', "Stock updated for [{$medicine->name}].");
    }

    public function history(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $transactions = InventoryTransaction::query()
            ->with(['medicine', 'updater'])
            ->when($search !== '', fn ($q) => $q->whereHas('medicine', fn ($mq) => $mq->where('name', 'like', "%{$search}%")->orWhere('product_code', 'like', "%{$search}%")))
            ->latest('transacted_at')
            ->paginate(30)
            ->withQueryString();

        return view('admin.inventory.history', compact('transactions', 'search'));
    }

    public function weeklyReview(): View
    {
        $profile = PharmacyProfile::query()->firstOrFail();
        $logs = InventoryReviewLog::query()->with('reviewer')->latest('reviewed_at')->paginate(15);

        $isOverdue = ! $profile->last_inventory_reviewed_at || ($profile->next_inventory_review_at && $profile->next_inventory_review_at->isPast());

        return view('admin.inventory.weekly-review', compact('profile', 'logs', 'isOverdue'));
    }

    public function confirmWeeklyReview(Request $request, InventoryService $inventoryService): RedirectResponse
    {
        $data = $request->validate([
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $inventoryService->confirmWeeklyReview($data['remarks'] ?? null);

        return back()->with('success', 'Inventory review confirmed and next scheduled review date updated.');
    }
}
