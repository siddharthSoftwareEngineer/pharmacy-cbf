<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Manufacturer;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Models\MedicineSubcategory;
use App\Services\ActivityLogger;
use App\Services\InventoryService;
use App\Services\MediaStorageService;
use App\Services\PricingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MedicineController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $categoryId = $request->query('category_id');
        $manufacturerId = $request->query('manufacturer_id');
        $stockStatus = $request->query('stock_status');
        $showArchived = $request->boolean('archived');
        $sort = $request->query('sort', 'name_asc');

        $query = Medicine::query()
            ->with(['category', 'manufacturer', 'brand', 'stock', 'price']);

        if ($showArchived) {
            $query->onlyTrashed();
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('generic_name', 'like', "%{$search}%")
                    ->orWhere('product_code', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        if (filled($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        if (filled($manufacturerId)) {
            $query->where('manufacturer_id', $manufacturerId);
        }

        if (filled($stockStatus)) {
            $query->whereHas('stock', fn ($q) => $q->where('stock_status', $stockStatus));
        }

        match ($sort) {
            'name_desc' => $query->orderByDesc('name'),
            'latest' => $query->latest('updated_at'),
            default => $query->orderBy('name'),
        };

        $medicines = $query->paginate(20)->withQueryString();
        $categories = MedicineCategory::query()->active()->get();
        $manufacturers = Manufacturer::query()->active()->get();

        return view('admin.medicines.index', compact(
            'medicines',
            'categories',
            'manufacturers',
            'search',
            'categoryId',
            'manufacturerId',
            'stockStatus',
            'showArchived',
            'sort'
        ));
    }

    public function create(): View
    {
        return view('admin.medicines.form', [
            'medicine' => new Medicine([
                'is_published' => true,
                'is_publicly_visible' => true,
                'show_quantity_publicly' => true,
                'show_mrp_publicly' => true,
                'show_selling_price_publicly' => true,
                'show_ptc_publicly' => true,
            ]),
            'categories' => MedicineCategory::query()->active()->get(),
            'subcategories' => MedicineSubcategory::query()->where('is_active', true)->orderBy('name')->get(),
            'manufacturers' => Manufacturer::query()->active()->get(),
            'brands' => Brand::query()->active()->get(),
            'duplicateCandidates' => collect(),
        ]);
    }

    public function store(
        Request $request,
        MediaStorageService $media,
        InventoryService $inventoryService,
        PricingService $pricingService,
        ActivityLogger $logger
    ): RedirectResponse {
        $data = $this->validateMedicine($request);

        $medicine = DB::transaction(function () use ($request, $data, $media, $inventoryService, $pricingService): Medicine {
            $imagePath = $request->hasFile('image')
                ? $media->storePublic($request->file('image'), 'medicines')
                : null;

            $medicine = Medicine::create([
                'category_id' => $data['category_id'],
                'subcategory_id' => $data['subcategory_id'] ?? null,
                'manufacturer_id' => $data['manufacturer_id'],
                'brand_id' => $data['brand_id'] ?? null,
                'product_code' => $data['product_code'],
                'barcode' => $data['barcode'] ?? null,
                'name' => $data['name'],
                'slug' => Str::slug($data['name'].'-'.$data['product_code']),
                'generic_name' => $data['generic_name'],
                'strength' => $data['strength'] ?? null,
                'dosage_form' => $data['dosage_form'] ?? null,
                'packaging_unit' => $data['packaging_unit'],
                'image_path' => $imagePath,
                'description' => $data['description'] ?? null,
                'composition' => $data['composition'] ?? null,
                'storage_instructions' => $data['storage_instructions'] ?? null,
                'prescription_required' => $request->boolean('prescription_required'),
                'is_publicly_visible' => $request->boolean('is_publicly_visible', true),
                'is_published' => $request->boolean('is_published', true),
                'is_featured' => $request->boolean('is_featured'),
                'show_quantity_publicly' => $request->boolean('show_quantity_publicly', true),
                'show_mrp_publicly' => $request->boolean('show_mrp_publicly', true),
                'show_selling_price_publicly' => $request->boolean('show_selling_price_publicly', true),
                'show_ptc_publicly' => $request->boolean('show_ptc_publicly', true),
                'show_ptr_publicly' => $request->boolean('show_ptr_publicly'),
                'updated_by' => Auth::id(),
            ]);

            $inventoryService->updateStock(
                medicine: $medicine,
                newQuantity: (int) $data['available_quantity'],
                reason: 'Initial medicine creation stock entry',
                transactionType: 'manual_update',
                lowStockThreshold: (int) $data['low_stock_threshold'],
                batchNumber: $data['batch_number'] ?? null,
                expiryDate: $data['expiry_date'] ?? null,
            );

            $pricingService->updatePrice(
                medicine: $medicine,
                attributes: [
                    'mrp' => $data['mrp'],
                    'ptr' => $data['ptr'] ?? null,
                    'ptc' => $data['ptc'] ?? null,
                    'selling_price' => $data['selling_price'] ?? $data['mrp'],
                    'gst_percentage' => $data['gst_percentage'] ?? null,
                    'show_mrp' => $request->boolean('show_mrp_publicly', true),
                    'show_ptr' => $request->boolean('show_ptr_publicly'),
                    'show_ptc' => $request->boolean('show_ptc_publicly', true),
                    'show_selling_price' => $request->boolean('show_selling_price_publicly', true),
                ],
                reason: 'Initial medicine creation pricing',
            );

            return $medicine;
        });

        $logger->log('medicine_created', 'medicines', $medicine, $medicine->name.' ('.$medicine->product_code.')');

        return redirect()->route('admin.medicines.index')->with('success', "Medicine [{$medicine->name}] created.");
    }

    public function edit(Medicine $medicine): View
    {
        $medicine->load(['stock', 'price']);
        $duplicateCandidates = Medicine::query()
            ->where('id', '!=', $medicine->id)
            ->where(function ($q) use ($medicine): void {
                $q->where('name', $medicine->name)
                    ->orWhere(function ($q2) use ($medicine): void {
                        $q2->where('generic_name', $medicine->generic_name)
                            ->where('strength', $medicine->strength);
                    });
            })
            ->limit(5)
            ->get();

        return view('admin.medicines.form', [
            'medicine' => $medicine,
            'categories' => MedicineCategory::query()->active()->get(),
            'subcategories' => MedicineSubcategory::query()->where('is_active', true)->orderBy('name')->get(),
            'manufacturers' => Manufacturer::query()->active()->get(),
            'brands' => Brand::query()->active()->get(),
            'duplicateCandidates' => $duplicateCandidates,
        ]);
    }

    public function update(
        Request $request,
        Medicine $medicine,
        MediaStorageService $media,
        InventoryService $inventoryService,
        PricingService $pricingService,
        ActivityLogger $logger
    ): RedirectResponse {
        $data = $this->validateMedicine($request, $medicine);
        $previous = $medicine->only(['name', 'generic_name', 'product_code', 'is_published', 'is_publicly_visible']);

        DB::transaction(function () use ($request, $medicine, $data, $media, $inventoryService, $pricingService): void {
            $imagePath = $medicine->image_path;
            if ($request->hasFile('image')) {
                $media->deletePublic($medicine->image_path);
                $imagePath = $media->storePublic($request->file('image'), 'medicines');
            }

            $medicine->update([
                'category_id' => $data['category_id'],
                'subcategory_id' => $data['subcategory_id'] ?? null,
                'manufacturer_id' => $data['manufacturer_id'],
                'brand_id' => $data['brand_id'] ?? null,
                'product_code' => $data['product_code'],
                'barcode' => $data['barcode'] ?? null,
                'name' => $data['name'],
                'generic_name' => $data['generic_name'],
                'strength' => $data['strength'] ?? null,
                'dosage_form' => $data['dosage_form'] ?? null,
                'packaging_unit' => $data['packaging_unit'],
                'image_path' => $imagePath,
                'description' => $data['description'] ?? null,
                'composition' => $data['composition'] ?? null,
                'storage_instructions' => $data['storage_instructions'] ?? null,
                'prescription_required' => $request->boolean('prescription_required'),
                'is_publicly_visible' => $request->boolean('is_publicly_visible'),
                'is_published' => $request->boolean('is_published'),
                'is_featured' => $request->boolean('is_featured'),
                'show_quantity_publicly' => $request->boolean('show_quantity_publicly'),
                'show_mrp_publicly' => $request->boolean('show_mrp_publicly'),
                'show_selling_price_publicly' => $request->boolean('show_selling_price_publicly'),
                'show_ptc_publicly' => $request->boolean('show_ptc_publicly'),
                'show_ptr_publicly' => $request->boolean('show_ptr_publicly'),
                'updated_by' => Auth::id(),
            ]);

            $currentQty = $medicine->stock?->available_quantity ?? 0;
            $currentThreshold = $medicine->stock?->low_stock_threshold ?? 10;
            if ((int) $data['available_quantity'] !== $currentQty || (int) $data['low_stock_threshold'] !== $currentThreshold) {
                $inventoryService->updateStock(
                    medicine: $medicine,
                    newQuantity: (int) $data['available_quantity'],
                    reason: 'Medicine edit stock adjustment',
                    transactionType: 'manual_update',
                    lowStockThreshold: (int) $data['low_stock_threshold'],
                    batchNumber: $data['batch_number'] ?? null,
                    expiryDate: $data['expiry_date'] ?? null,
                );
            }

            $pricingService->updatePrice(
                medicine: $medicine,
                attributes: [
                    'mrp' => $data['mrp'],
                    'ptr' => $data['ptr'] ?? null,
                    'ptc' => $data['ptc'] ?? null,
                    'selling_price' => $data['selling_price'] ?? $data['mrp'],
                    'gst_percentage' => $data['gst_percentage'] ?? null,
                    'show_mrp' => $request->boolean('show_mrp_publicly'),
                    'show_ptr' => $request->boolean('show_ptr_publicly'),
                    'show_ptc' => $request->boolean('show_ptc_publicly'),
                    'show_selling_price' => $request->boolean('show_selling_price_publicly'),
                ],
                reason: 'Medicine edit price update',
            );
        });

        $logger->log('medicine_updated', 'medicines', $medicine, $medicine->name.' ('.$medicine->product_code.')', $previous, $medicine->only(['name', 'generic_name', 'product_code', 'is_published', 'is_publicly_visible']));

        return redirect()->route('admin.medicines.index')->with('success', "Medicine [{$medicine->name}] updated.");
    }

    public function destroy(Medicine $medicine, ActivityLogger $logger): RedirectResponse
    {
        $medicine->delete();
        $logger->log('medicine_archived', 'medicines', $medicine, $medicine->name.' ('.$medicine->product_code.')');

        return redirect()->route('admin.medicines.index')->with('success', 'Medicine archived.');
    }

    public function restore(int $id, ActivityLogger $logger): RedirectResponse
    {
        $medicine = Medicine::onlyTrashed()->findOrFail($id);
        $medicine->restore();
        $logger->log('medicine_restored', 'medicines', $medicine, $medicine->name.' ('.$medicine->product_code.')');

        return redirect()->route('admin.medicines.index')->with('success', 'Medicine restored.');
    }

    public function bulkAction(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'medicine_ids' => ['required', 'array', 'min:1'],
            'medicine_ids.*' => ['integer', 'exists:medicines,id'],
            'bulk_action' => ['required', 'in:publish,unpublish,assign_category,archive'],
            'category_id' => ['nullable', 'exists:medicine_categories,id'],
        ]);

        $count = count($data['medicine_ids']);
        $query = Medicine::query()->whereIn('id', $data['medicine_ids']);

        match ($data['bulk_action']) {
            'publish' => $query->update(['is_published' => true, 'updated_by' => Auth::id()]),
            'unpublish' => $query->update(['is_published' => false, 'updated_by' => Auth::id()]),
            'assign_category' => $data['category_id']
                ? $query->update(['category_id' => $data['category_id'], 'updated_by' => Auth::id()])
                : null,
            'archive' => $query->delete(),
        };

        $logger->log('medicine_bulk_action', 'medicines', null, "{$data['bulk_action']} ({$count} items)");

        return back()->with('success', "Bulk action [{$data['bulk_action']}] applied to {$count} medicine(s).");
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateMedicine(Request $request, ?Medicine $medicine = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:medicine_categories,id'],
            'subcategory_id' => ['nullable', 'exists:medicine_subcategories,id'],
            'manufacturer_id' => ['required', 'exists:manufacturers,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'product_code' => [
                'required',
                'string',
                'max:80',
                Rule::unique('medicines', 'product_code')->ignore($medicine?->id),
            ],
            'barcode' => ['nullable', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:255'],
            'generic_name' => ['required', 'string', 'max:255'],
            'strength' => ['nullable', 'string', 'max:120'],
            'dosage_form' => ['nullable', 'string', 'max:80'],
            'packaging_unit' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string'],
            'composition' => ['nullable', 'string'],
            'storage_instructions' => ['nullable', 'string', 'max:255'],
            'available_quantity' => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['required', 'integer', 'min:0'],
            'batch_number' => ['nullable', 'string', 'max:80'],
            'expiry_date' => ['nullable', 'date'],
            'mrp' => ['required', 'numeric', 'min:0'],
            'ptr' => ['nullable', 'numeric', 'min:0'],
            'ptc' => ['nullable', 'numeric', 'min:0'],
            'selling_price' => ['nullable', 'numeric', 'min:0'],
            'gst_percentage' => ['nullable', 'numeric', 'min:0', 'max:28'],
            'image' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
        ]);
    }
}
