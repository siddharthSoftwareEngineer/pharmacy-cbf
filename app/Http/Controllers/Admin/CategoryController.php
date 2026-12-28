<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MedicineCategory;
use App\Models\MedicineSubcategory;
use App\Services\ActivityLogger;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $categories = MedicineCategory::query()
            ->withCount(['medicines', 'subcategories'])
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('display_order')
            ->paginate(20)
            ->withQueryString();

        return view('admin.categories.index', compact('categories', 'search'));
    }

    public function store(Request $request, MediaStorageService $media, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'icon' => ['nullable', 'string', 'max:60'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'image' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
        ]);

        $slug = Str::slug($data['name']);
        if (MedicineCategory::withTrashed()->where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(4));
        }

        $payload = [
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'icon' => $data['icon'] ?? 'pill',
            'display_order' => (int) ($data['display_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
            'is_featured' => $request->boolean('is_featured'),
        ];

        if ($request->hasFile('image')) {
            $payload['image_path'] = $media->storePublic($request->file('image'), 'categories');
        }

        $category = MedicineCategory::create($payload);
        $logger->log('category_created', 'categories', $category, $category->name);

        return back()->with('success', 'Category created successfully.');
    }

    public function update(Request $request, MedicineCategory $category, MediaStorageService $media, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'icon' => ['nullable', 'string', 'max:60'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'image' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
        ]);

        $payload = [
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'icon' => $data['icon'] ?? $category->icon,
            'display_order' => (int) ($data['display_order'] ?? $category->display_order),
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
        ];

        if ($request->hasFile('image')) {
            $media->deletePublic($category->image_path);
            $payload['image_path'] = $media->storePublic($request->file('image'), 'categories');
        }

        $category->update($payload);
        $logger->log('category_updated', 'categories', $category, $category->name);

        return back()->with('success', 'Category updated successfully.');
    }

    public function destroy(MedicineCategory $category, ActivityLogger $logger): RedirectResponse
    {
        if ($category->medicines()->exists()) {
            return back()->withErrors(['error' => 'Cannot delete category with assigned medicines. Reassign medicines first.']);
        }

        $category->delete();
        $logger->log('category_deleted', 'categories', $category, $category->name);

        return back()->with('success', 'Category deleted.');
    }

    public function subcategories(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $categories = MedicineCategory::query()->orderBy('display_order')->get();
        $subcategories = MedicineSubcategory::query()
            ->with('category')
            ->withCount('medicines')
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('display_order')
            ->paginate(25)
            ->withQueryString();

        return view('admin.categories.subcategories', compact('subcategories', 'categories', 'search'));
    }

    public function storeSubcategory(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:medicine_categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $slug = Str::slug($data['category_id'].'-'.$data['name']);
        if (MedicineSubcategory::withTrashed()->where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(4));
        }

        $sub = MedicineSubcategory::create([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'display_order' => (int) ($data['display_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $logger->log('subcategory_created', 'categories', $sub, $sub->name);

        return back()->with('success', 'Subcategory created.');
    }

    public function updateSubcategory(Request $request, MedicineSubcategory $subcategory, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:medicine_categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $subcategory->update([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'display_order' => (int) ($data['display_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        $logger->log('subcategory_updated', 'categories', $subcategory, $subcategory->name);

        return back()->with('success', 'Subcategory updated.');
    }

    public function destroySubcategory(MedicineSubcategory $subcategory, ActivityLogger $logger): RedirectResponse
    {
        $subcategory->delete();
        $logger->log('subcategory_deleted', 'categories', $subcategory, $subcategory->name);

        return back()->with('success', 'Subcategory deleted.');
    }
}
