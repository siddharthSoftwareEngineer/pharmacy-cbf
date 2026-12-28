<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Manufacturer;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ManufacturerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $manufacturers = Manufacturer::query()
            ->withCount(['medicines', 'brands'])
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('short_name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.manufacturers.index', compact('manufacturers', 'search'));
    }

    public function store(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'short_name' => ['nullable', 'string', 'max:60'],
            'country' => ['nullable', 'string', 'max:80'],
            'website' => ['nullable', 'url', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
        ]);

        $slug = Str::slug($data['name']);
        if (Manufacturer::withTrashed()->where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(4));
        }

        $manufacturer = Manufacturer::create([
            'name' => $data['name'],
            'slug' => $slug,
            'short_name' => $data['short_name'] ?? null,
            'country' => $data['country'] ?? 'India',
            'website' => $data['website'] ?? null,
            'contact_email' => $data['contact_email'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $logger->log('manufacturer_created', 'manufacturers', $manufacturer, $manufacturer->name);

        return back()->with('success', 'Manufacturer created.');
    }

    public function update(Request $request, Manufacturer $manufacturer, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'short_name' => ['nullable', 'string', 'max:60'],
            'country' => ['nullable', 'string', 'max:80'],
            'website' => ['nullable', 'url', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
        ]);

        $manufacturer->update([
            'name' => $data['name'],
            'short_name' => $data['short_name'] ?? null,
            'country' => $data['country'] ?? 'India',
            'website' => $data['website'] ?? null,
            'contact_email' => $data['contact_email'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        $logger->log('manufacturer_updated', 'manufacturers', $manufacturer, $manufacturer->name);

        return back()->with('success', 'Manufacturer updated.');
    }

    public function destroy(Manufacturer $manufacturer, ActivityLogger $logger): RedirectResponse
    {
        if ($manufacturer->medicines()->exists()) {
            return back()->withErrors(['error' => 'Cannot delete manufacturer with assigned medicines.']);
        }

        $manufacturer->delete();
        $logger->log('manufacturer_deleted', 'manufacturers', $manufacturer, $manufacturer->name);

        return back()->with('success', 'Manufacturer deleted.');
    }

    public function brands(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $manufacturers = Manufacturer::query()->orderBy('name')->get();
        $brands = Brand::query()
            ->with('manufacturer')
            ->withCount('medicines')
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return view('admin.manufacturers.brands', compact('brands', 'manufacturers', 'search'));
    }

    public function storeBrand(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'manufacturer_id' => ['nullable', 'exists:manufacturers,id'],
            'name' => ['required', 'string', 'max:180'],
        ]);

        $slug = Str::slug($data['name']);
        if (Brand::withTrashed()->where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(4));
        }

        $brand = Brand::create([
            'manufacturer_id' => $data['manufacturer_id'] ?? null,
            'name' => $data['name'],
            'slug' => $slug,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $logger->log('brand_created', 'manufacturers', $brand, $brand->name);

        return back()->with('success', 'Brand created.');
    }

    public function updateBrand(Request $request, Brand $brand, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'manufacturer_id' => ['nullable', 'exists:manufacturers,id'],
            'name' => ['required', 'string', 'max:180'],
        ]);

        $brand->update([
            'manufacturer_id' => $data['manufacturer_id'] ?? null,
            'name' => $data['name'],
            'is_active' => $request->boolean('is_active'),
        ]);

        $logger->log('brand_updated', 'manufacturers', $brand, $brand->name);

        return back()->with('success', 'Brand updated.');
    }

    public function destroyBrand(Brand $brand, ActivityLogger $logger): RedirectResponse
    {
        $brand->delete();
        $logger->log('brand_deleted', 'manufacturers', $brand, $brand->name);

        return back()->with('success', 'Brand deleted.');
    }
}
