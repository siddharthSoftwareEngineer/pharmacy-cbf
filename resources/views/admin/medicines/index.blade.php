@extends('layouts.admin')

@section('title', 'All Medicines')
@section('heading', 'Medicine Catalog')
@section('breadcrumb')
    <span>Medicine Management</span> / <span class="font-semibold">All Medicines</span>
@endsection

@section('actions')
    <a href="{{ route('admin.medicines.index', ['archived' => $showArchived ? 0 : 1]) }}" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
        {{ $showArchived ? 'Active Medicines' : 'Archived' }}
    </a>
    @can('medicines.import')
        <a href="{{ route('admin.imports.upload', 'medicines') }}" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">Import Excel/CSV</a>
    @endcan
    @can('medicines.create')
        <a href="{{ route('admin.medicines.create') }}" class="rounded-xl bg-teal-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-teal-800">+ Add Medicine</a>
    @endcan
@endsection

@section('content')
<div class="space-y-4">
    <form method="GET" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-xs sm:grid-cols-5 dark:border-slate-800 dark:bg-slate-900">
        <input type="text" name="search" value="{{ $search }}" placeholder="Name, generic, SKU, barcode..." class="rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        <select name="category_id" class="rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <option value="">All Categories</option>
            @foreach($categories as $cat)<option value="{{ $cat->id }}" @selected((string) $categoryId === (string) $cat->id)>{{ $cat->name }}</option>@endforeach
        </select>
        <select name="manufacturer_id" class="rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <option value="">All Manufacturers</option>
            @foreach($manufacturers as $mfg)<option value="{{ $mfg->id }}" @selected((string) $manufacturerId === (string) $mfg->id)>{{ $mfg->name }}</option>@endforeach
        </select>
        <select name="stock_status" class="rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <option value="">All Stock Statuses</option>
            <option value="in_stock" @selected($stockStatus === 'in_stock')>In Stock</option>
            <option value="low_stock" @selected($stockStatus === 'low_stock')>Low Stock</option>
            <option value="out_of_stock" @selected($stockStatus === 'out_of_stock')>Out of Stock</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-teal-700 px-4 py-2 text-xs font-semibold text-white">Filter</button>
            <a href="{{ route('admin.medicines.index') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold dark:border-slate-700">Reset</a>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.medicines.bulk-action') }}">
        @csrf
        @can('medicines.edit')
            <div class="mb-3 flex flex-wrap items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs dark:border-slate-800 dark:bg-slate-900">
                <span class="font-semibold text-slate-500">Bulk Action:</span>
                <select name="bulk_action" class="rounded-lg border border-slate-200 px-2.5 py-1.5 dark:border-slate-700 dark:bg-slate-800">
                    <option value="publish">Publish Selected</option>
                    <option value="unpublish">Unpublish Selected</option>
                    <option value="assign_category">Assign Category</option>
                    <option value="archive">Archive Selected</option>
                </select>
                <select name="category_id" class="rounded-lg border border-slate-200 px-2.5 py-1.5 dark:border-slate-700 dark:bg-slate-800">
                    <option value="">Target Category (if assigning)</option>
                    @foreach($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach
                </select>
                <button type="submit" class="rounded-lg bg-slate-900 px-3 py-1.5 font-semibold text-white">Apply</button>
            </div>
        @endcan

        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
                    <tr>
                        <th class="px-4 py-3 w-8"><input type="checkbox" onclick="document.querySelectorAll('.med-check').forEach(c => c.checked = this.checked)"></th>
                        <th class="px-4 py-3">Code / Medicine</th>
                        <th class="px-4 py-3">Category & Mfg</th>
                        <th class="px-4 py-3">Stock</th>
                        <th class="px-4 py-3">MRP / Price</th>
                        <th class="px-4 py-3">Publish</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($medicines as $med)
                        <tr>
                            <td class="px-4 py-3"><input type="checkbox" name="medicine_ids[]" value="{{ $med->id }}" class="med-check"></td>
                            <td class="px-4 py-3">
                                <div class="font-mono text-[11px] text-teal-700 font-bold">{{ $med->product_code }}</div>
                                <div class="font-semibold">{{ $med->name }}</div>
                                <div class="text-xs text-slate-500">{{ $med->generic_name }} • {{ $med->strength }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div class="font-semibold">{{ $med->category?->name }}</div>
                                <div class="text-slate-500">{{ $med->manufacturer?->name }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <x-status-badge :status="$med->stock?->stock_status ?? 'out_of_stock'" />
                                <div class="mt-1 text-xs font-semibold">{{ $med->stock?->available_quantity ?? 0 }} units</div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div>MRP: ₹{{ number_format((float) ($med->price?->mrp ?? 0), 2) }}</div>
                                <div class="text-slate-500">PTC: ₹{{ number_format((float) ($med->price?->ptc ?? 0), 2) }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <span class="font-semibold {{ $med->is_published ? 'text-emerald-600' : 'text-slate-400' }}">
                                    {{ $med->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2 text-xs">
                                <a href="{{ route('medicines.show', $med->slug) }}" target="_blank" class="text-sky-700 hover:underline">Preview</a>
                                @if($showArchived)
                                    <form method="POST" action="{{ route('admin.medicines.restore', $med->id) }}" class="inline">@csrf<button class="font-semibold text-teal-700 hover:underline">Restore</button></form>
                                @else
                                    @can('medicines.edit')<a href="{{ route('admin.medicines.edit', $med) }}" class="font-semibold text-teal-700 hover:underline">Edit</a>@endcan
                                    @can('medicines.delete')
                                        <form method="POST" action="{{ route('admin.medicines.destroy', $med) }}" class="inline" onsubmit="return confirm('Archive this medicine?')">@csrf @method('DELETE')<button class="font-semibold text-rose-600 hover:underline">Archive</button></form>
                                    @endcan
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-sm text-slate-500">No medicines found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </form>
    {{ $medicines->links() }}
</div>
@endsection
