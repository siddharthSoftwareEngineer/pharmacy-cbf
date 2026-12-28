@extends('layouts.admin')

@section('title', $medicine->exists ? 'Edit Medicine' : 'Add Medicine')
@section('heading', $medicine->exists ? 'Edit Medicine: '.$medicine->name : 'Add New Medicine')
@section('breadcrumb')
    <a href="{{ route('admin.medicines.index') }}" class="hover:text-teal-700">Medicines</a> / <span class="font-semibold">{{ $medicine->exists ? 'Edit' : 'Add' }}</span>
@endsection

@section('content')
@if($duplicateCandidates->isNotEmpty())
    <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 p-4 text-xs text-amber-900">
        <strong>Possible Duplicate Medicines Detected:</strong>
        @foreach($duplicateCandidates as $cand)
            <span class="ml-2 inline-block rounded bg-white px-2 py-0.5 border border-amber-200">{{ $cand->product_code }} — {{ $cand->name }} ({{ $cand->strength }})</span>
        @endforeach
    </div>
@endif

<form method="POST" action="{{ $medicine->exists ? route('admin.medicines.update', $medicine) : route('admin.medicines.store') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @if($medicine->exists) @method('PUT') @endif

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <h2 class="text-sm font-bold uppercase tracking-wider text-teal-700">Medicine Catalog Details</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-3">
            <div>
                <label class="block text-xs font-semibold">Unique Product Code / SKU *</label>
                <input type="text" name="product_code" value="{{ old('product_code', $medicine->product_code) }}" required placeholder="MED-1015" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Medicine Name *</label>
                <input type="text" name="name" value="{{ old('name', $medicine->name) }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Generic Name *</label>
                <input type="text" name="generic_name" value="{{ old('generic_name', $medicine->generic_name) }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Category *</label>
                <select name="category_id" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    @foreach($categories as $cat)<option value="{{ $cat->id }}" @selected(old('category_id', $medicine->category_id) == $cat->id)>{{ $cat->name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold">Subcategory</label>
                <select name="subcategory_id" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    <option value="">None</option>
                    @foreach($subcategories as $sub)<option value="{{ $sub->id }}" @selected(old('subcategory_id', $medicine->subcategory_id) == $sub->id)>{{ $sub->name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold">Manufacturer *</label>
                <select name="manufacturer_id" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    @foreach($manufacturers as $mfg)<option value="{{ $mfg->id }}" @selected(old('manufacturer_id', $medicine->manufacturer_id) == $mfg->id)>{{ $mfg->name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold">Brand</label>
                <select name="brand_id" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    <option value="">None</option>
                    @foreach($brands as $brand)<option value="{{ $brand->id }}" @selected(old('brand_id', $medicine->brand_id) == $brand->id)>{{ $brand->name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold">Strength</label>
                <input type="text" name="strength" value="{{ old('strength', $medicine->strength) }}" placeholder="e.g. 650 mg" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Dosage Form</label>
                <input type="text" name="dosage_form" value="{{ old('dosage_form', $medicine->dosage_form) }}" placeholder="Tablet / Capsule / Syrup" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Packaging Unit *</label>
                <input type="text" name="packaging_unit" value="{{ old('packaging_unit', $medicine->packaging_unit) }}" required placeholder="Strip of 15 Tablets" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Barcode (Optional)</label>
                <input type="text" name="barcode" value="{{ old('barcode', $medicine->barcode) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Medicine Image</label>
                <input type="file" name="image" class="mt-1 w-full text-xs">
            </div>
            <div class="sm:col-span-3">
                <label class="block text-xs font-semibold">Description (Non-medical catalog summary)</label>
                <textarea name="description" rows="2" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ old('description', $medicine->description) }}</textarea>
            </div>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-sm font-bold uppercase tracking-wider text-teal-700">Stock & Inventory</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold">Available Quantity *</label>
                    <input type="number" name="available_quantity" value="{{ old('available_quantity', $medicine->stock?->available_quantity ?? 0) }}" required min="0" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                </div>
                <div>
                    <label class="block text-xs font-semibold">Low Stock Threshold *</label>
                    <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', $medicine->stock?->low_stock_threshold ?? 10) }}" required min="0" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                </div>
                <div>
                    <label class="block text-xs font-semibold">Batch Number</label>
                    <input type="text" name="batch_number" value="{{ old('batch_number', $medicine->stock?->batch_number) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                </div>
                <div>
                    <label class="block text-xs font-semibold">Expiry Date</label>
                    <input type="date" name="expiry_date" value="{{ old('expiry_date', $medicine->stock?->expiry_date?->format('Y-m-d')) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-sm font-bold uppercase tracking-wider text-teal-700">Pricing (₹ INR)</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold">MRP (₹) *</label>
                    <input type="number" step="0.01" name="mrp" value="{{ old('mrp', $medicine->price?->mrp ?? 0) }}" required min="0" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                </div>
                <div>
                    <label class="block text-xs font-semibold">Selling Price (₹)</label>
                    <input type="number" step="0.01" name="selling_price" value="{{ old('selling_price', $medicine->price?->selling_price) }}" min="0" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                </div>
                <div>
                    <label class="block text-xs font-semibold">PTC - Price to Consumer (₹)</label>
                    <input type="number" step="0.01" name="ptc" value="{{ old('ptc', $medicine->price?->ptc) }}" min="0" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                </div>
                <div>
                    <label class="block text-xs font-semibold">PTR - Price to Retailer (₹)</label>
                    <input type="number" step="0.01" name="ptr" value="{{ old('ptr', $medicine->price?->ptr) }}" min="0" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                </div>
            </div>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <h2 class="text-sm font-bold uppercase tracking-wider text-teal-700">Visibility & Compliance Flags</h2>
        <div class="mt-4 flex flex-wrap gap-5 text-xs font-semibold">
            <label class="inline-flex items-center gap-2"><input type="checkbox" name="prescription_required" value="1" @checked(old('prescription_required', $medicine->prescription_required))> Prescription Required (Rx)</label>
            <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $medicine->is_published))> Published</label>
            <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_publicly_visible" value="1" @checked(old('is_publicly_visible', $medicine->is_publicly_visible))> Publicly Visible</label>
            <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $medicine->is_featured))> Featured on Homepage</label>
            <label class="inline-flex items-center gap-2"><input type="checkbox" name="show_quantity_publicly" value="1" @checked(old('show_quantity_publicly', $medicine->show_quantity_publicly))> Show Quantity Publicly</label>
            <label class="inline-flex items-center gap-2"><input type="checkbox" name="show_mrp_publicly" value="1" @checked(old('show_mrp_publicly', $medicine->show_mrp_publicly))> Show MRP</label>
            <label class="inline-flex items-center gap-2"><input type="checkbox" name="show_ptc_publicly" value="1" @checked(old('show_ptc_publicly', $medicine->show_ptc_publicly))> Show PTC</label>
            <label class="inline-flex items-center gap-2"><input type="checkbox" name="show_selling_price_publicly" value="1" @checked(old('show_selling_price_publicly', $medicine->show_selling_price_publicly))> Show Selling Price</label>
            <label class="inline-flex items-center gap-2"><input type="checkbox" name="show_ptr_publicly" value="1" @checked(old('show_ptr_publicly', $medicine->show_ptr_publicly))> Show PTR</label>
        </div>
    </div>

    <div class="flex justify-end gap-3">
        <a href="{{ route('admin.medicines.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold">Cancel</a>
        <button type="submit" class="rounded-xl bg-teal-700 px-6 py-2.5 text-xs font-semibold text-white hover:bg-teal-800">Save Medicine</button>
    </div>
</form>
@endsection
