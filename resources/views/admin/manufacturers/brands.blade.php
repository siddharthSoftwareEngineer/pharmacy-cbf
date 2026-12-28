@extends('layouts.admin')

@section('title', 'Brands')
@section('heading', 'Medicine Brands')
@section('breadcrumb')
    <a href="{{ route('admin.manufacturers.index') }}">Manufacturers</a> / <span class="font-semibold">Brands</span>
@endsection

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <h2 class="text-sm font-bold">Add Brand</h2>
        <form method="POST" action="{{ route('admin.manufacturers.brands.store') }}" class="mt-4 space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold">Brand Name *</label>
                <input type="text" name="name" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Manufacturer</label>
                <select name="manufacturer_id" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    <option value="">Select Manufacturer</option>
                    @foreach($manufacturers as $mfg)
                        <option value="{{ $mfg->id }}">{{ $mfg->name }}</option>
                    @endforeach
                </select>
            </div>
            <label class="inline-flex items-center gap-2 text-xs"><input type="checkbox" name="is_active" value="1" checked> Active</label>
            <button type="submit" class="w-full rounded-xl bg-teal-700 py-2 text-xs font-semibold text-white">Add Brand</button>
        </form>
    </div>

    <div class="lg:col-span-8">
        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
                    <tr>
                        <th class="px-4 py-3">Brand</th>
                        <th class="px-4 py-3">Manufacturer</th>
                        <th class="px-4 py-3">Medicines</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach($brands as $brand)
                        <tr>
                            <td class="px-4 py-3 font-semibold">{{ $brand->name }}</td>
                            <td class="px-4 py-3 text-xs">{{ $brand->manufacturer?->name ?: '—' }}</td>
                            <td class="px-4 py-3 text-xs">{{ $brand->medicines_count }}</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('admin.manufacturers.brands.destroy', $brand) }}" class="inline" onsubmit="return confirm('Delete brand?')">@csrf @method('DELETE')<button class="text-xs font-semibold text-rose-600 hover:underline">Delete</button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $brands->links() }}</div>
    </div>
</div>
@endsection
