<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\MedicinePriceHistory;
use App\Services\PricingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PriceController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $medicines = Medicine::query()
            ->with(['category', 'manufacturer', 'price'])
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('product_code', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return view('admin.prices.index', compact('medicines', 'search'));
    }

    public function updateSingle(Request $request, Medicine $medicine, PricingService $pricingService): RedirectResponse
    {
        $data = $request->validate([
            'mrp' => ['required', 'numeric', 'min:0'],
            'ptr' => ['nullable', 'numeric', 'min:0'],
            'ptc' => ['nullable', 'numeric', 'min:0'],
            'selling_price' => ['nullable', 'numeric', 'min:0'],
            'change_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $pricingService->updatePrice(
            medicine: $medicine,
            attributes: [
                'mrp' => $data['mrp'],
                'ptr' => $data['ptr'] ?? null,
                'ptc' => $data['ptc'] ?? null,
                'selling_price' => $data['selling_price'] ?? $data['mrp'],
                'show_mrp' => $request->boolean('show_mrp'),
                'show_ptr' => $request->boolean('show_ptr'),
                'show_ptc' => $request->boolean('show_ptc'),
                'show_selling_price' => $request->boolean('show_selling_price'),
            ],
            reason: $data['change_reason'] ?: 'Individual medicine price update',
        );

        return back()->with('success', "Price updated for [{$medicine->name}].");
    }

    public function bulkForm(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $medicines = Medicine::query()
            ->with(['price', 'manufacturer'])
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('product_code', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate(40)
            ->withQueryString();

        return view('admin.prices.bulk-update', compact('medicines', 'search'));
    }

    public function processBulk(Request $request, PricingService $pricingService): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
            'items' => ['required', 'array'],
            'items.*.medicine_id' => ['required', 'integer', 'exists:medicines,id'],
            'items.*.mrp' => ['required', 'numeric', 'min:0'],
            'items.*.ptr' => ['nullable', 'numeric', 'min:0'],
            'items.*.ptc' => ['nullable', 'numeric', 'min:0'],
            'items.*.selling_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $updated = 0;
        foreach ($data['items'] as $row) {
            $medicine = Medicine::with('price')->find($row['medicine_id']);
            if (! $medicine) {
                continue;
            }
            $existing = $medicine->price;
            $changed = ! $existing
                || (float) $existing->mrp !== (float) $row['mrp']
                || (string) $existing->ptr !== (string) ($row['ptr'] ?? '')
                || (string) $existing->ptc !== (string) ($row['ptc'] ?? '')
                || (string) $existing->selling_price !== (string) ($row['selling_price'] ?? '');

            if ($changed) {
                $pricingService->updatePrice($medicine, [
                    'mrp' => $row['mrp'],
                    'ptr' => $row['ptr'] ?? null,
                    'ptc' => $row['ptc'] ?? null,
                    'selling_price' => $row['selling_price'] ?? $row['mrp'],
                ], $data['reason']);
                $updated++;
            }
        }

        return back()->with('success', "Bulk price update completed for {$updated} medicine(s).");
    }

    public function history(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $histories = MedicinePriceHistory::query()
            ->with(['medicine', 'updater'])
            ->when($search !== '', fn ($q) => $q->whereHas('medicine', fn ($mq) => $mq->where('name', 'like', "%{$search}%")->orWhere('product_code', 'like', "%{$search}%")))
            ->latest('changed_at')
            ->paginate(30)
            ->withQueryString();

        return view('admin.prices.history', compact('histories', 'search'));
    }
}
