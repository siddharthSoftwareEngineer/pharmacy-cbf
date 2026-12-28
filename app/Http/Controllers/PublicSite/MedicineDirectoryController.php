<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Manufacturer;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Services\SiteDataService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MedicineDirectoryController extends Controller
{
    public function index(Request $request, SiteDataService $siteData): View
    {
        $profile = $siteData->profile();
        $appearance = $siteData->appearance();
        $search = trim((string) $request->query('search'));
        $categoryId = $request->query('category');
        $manufacturerId = $request->query('manufacturer');
        $availability = $request->query('availability');
        $sort = $request->query('sort', 'name_asc');
        $viewMode = $request->query('view', 'cards');

        $query = Medicine::query()
            ->publicCatalog()
            ->with(['category', 'manufacturer', 'brand', 'stock', 'price']);

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('generic_name', 'like', "%{$search}%")
                    ->orWhere('product_code', 'like', "%{$search}%")
                    ->orWhereHas('brand', fn ($bq) => $bq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('manufacturer', fn ($mq) => $mq->where('name', 'like', "%{$search}%"));
            });
        }

        if (filled($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        if (filled($manufacturerId)) {
            $query->where('manufacturer_id', $manufacturerId);
        }

        if ($availability === 'available') {
            $query->whereHas('stock', fn ($q) => $q->where('available_quantity', '>', 0));
        } elseif ($availability === 'out_of_stock') {
            $query->whereHas('stock', fn ($q) => $q->where('available_quantity', '<=', 0));
        } elseif ($availability === 'low_stock') {
            $query->whereHas('stock', fn ($q) => $q->where('stock_status', 'low_stock'));
        }

        match ($sort) {
            'name_desc' => $query->orderByDesc('name'),
            'latest' => $query->latest('updated_at'),
            default => $query->orderBy('name'),
        };

        $medicines = $query->paginate(18)->withQueryString();
        $categories = MedicineCategory::query()->active()->get();
        $manufacturers = Manufacturer::query()->active()->get();
        $seo = $siteData->seoFor('medicines', 'Medicine Availability & Stock');

        return view('public.medicines.index', compact(
            'profile',
            'appearance',
            'medicines',
            'categories',
            'manufacturers',
            'search',
            'categoryId',
            'manufacturerId',
            'availability',
            'sort',
            'viewMode',
            'seo'
        ));
    }

    public function show(Medicine $medicine, SiteDataService $siteData): View
    {
        abort_unless($medicine->is_published && $medicine->is_publicly_visible, 404);

        $medicine->load(['category', 'subcategory', 'manufacturer', 'brand', 'stock', 'price']);
        $profile = $siteData->profile();
        $appearance = $siteData->appearance();

        $relatedMedicines = Medicine::query()
            ->publicCatalog()
            ->where('id', '!=', $medicine->id)
            ->where('category_id', $medicine->category_id)
            ->with(['stock', 'price', 'manufacturer'])
            ->limit(4)
            ->get();

        $seo = $siteData->seoFor(
            'medicines',
            $medicine->name.' - '.$medicine->generic_name,
            "Check live availability, pack unit ({$medicine->packaging_unit}), and applicable pricing for {$medicine->name} at {$profile?->pharmacy_name}."
        );

        return view('public.medicines.show', compact('medicine', 'profile', 'appearance', 'relatedMedicines', 'seo'));
    }

    public function prices(Request $request, SiteDataService $siteData): View
    {
        $profile = $siteData->profile();
        $appearance = $siteData->appearance();
        $search = trim((string) $request->query('search'));
        $categoryId = $request->query('category');
        $manufacturerId = $request->query('manufacturer');

        $medicines = Medicine::query()
            ->publicCatalog()
            ->with(['category', 'manufacturer', 'brand', 'price', 'stock'])
            ->whereHas('price')
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('name', 'like', "%{$search}%")->orWhere('generic_name', 'like', "%{$search}%")->orWhere('product_code', 'like', "%{$search}%")))
            ->when(filled($categoryId), fn ($q) => $q->where('category_id', $categoryId))
            ->when(filled($manufacturerId), fn ($q) => $q->where('manufacturer_id', $manufacturerId))
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        $categories = MedicineCategory::query()->active()->get();
        $manufacturers = Manufacturer::query()->active()->get();
        $seo = $siteData->seoFor('prices', 'Medicine Price Transparency');

        return view('public.prices', compact(
            'profile',
            'appearance',
            'medicines',
            'categories',
            'manufacturers',
            'search',
            'categoryId',
            'manufacturerId',
            'seo'
        ));
    }
}
