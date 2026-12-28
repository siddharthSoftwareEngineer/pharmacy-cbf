@extends('layouts.admin')

@section('title', 'Medicine Prices')
@section('heading', 'Medicine Price Management')
@section('breadcrumb')
    <span>Price Management</span> / <span class="font-semibold">Medicine Prices</span>
@endsection

@section('actions')
    @can('prices.edit')
        <a href="{{ route('admin.prices.bulk-update') }}" class="rounded-xl bg-teal-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-teal-800">Bulk Price Update</a>
    @endcan
@endsection

@section('content')
<div class="space-y-4">
    <form method="GET" class="flex gap-2">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search medicine or code..." class="w-64 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900">
        <button class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white">Filter</button>
    </form>

    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
                <tr>
                    <th class="px-4 py-3">Medicine</th>
                    <th class="px-4 py-3">MRP (₹)</th>
                    <th class="px-4 py-3">PTR (₹)</th>
                    <th class="px-4 py-3">PTC (₹)</th>
                    <th class="px-4 py-3">Selling Price (₹)</th>
                    <th class="px-4 py-3">Public Flags & Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach($medicines as $med)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="font-semibold">{{ $med->name }}</div>
                            <div class="text-xs text-slate-500">{{ $med->product_code }} • {{ $med->packaging_unit }}</div>
                        </td>
                        <td colspan="5" class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.prices.update', $med) }}" class="grid gap-2 sm:grid-cols-6 items-center">
                                @csrf @method('PUT')
                                <input type="number" step="0.01" name="mrp" value="{{ $med->price?->mrp ?? 0 }}" required class="rounded-lg border border-slate-200 px-2 py-1 text-xs dark:border-slate-700 dark:bg-slate-800">
                                <input type="number" step="0.01" name="ptr" value="{{ $med->price?->ptr }}" placeholder="PTR" class="rounded-lg border border-slate-200 px-2 py-1 text-xs dark:border-slate-700 dark:bg-slate-800">
                                <input type="number" step="0.01" name="ptc" value="{{ $med->price?->ptc }}" placeholder="PTC" class="rounded-lg border border-slate-200 px-2 py-1 text-xs dark:border-slate-700 dark:bg-slate-800">
                                <input type="number" step="0.01" name="selling_price" value="{{ $med->price?->selling_price }}" placeholder="Selling" class="rounded-lg border border-slate-200 px-2 py-1 text-xs dark:border-slate-700 dark:bg-slate-800">
                                <div class="flex flex-wrap gap-2 text-[11px] sm:col-span-2 items-center justify-end">
                                    <label><input type="checkbox" name="show_mrp" value="1" @checked($med->price?->show_mrp ?? true)> MRP</label>
                                    <label><input type="checkbox" name="show_ptc" value="1" @checked($med->price?->show_ptc ?? true)> PTC</label>
                                    <label><input type="checkbox" name="show_selling_price" value="1" @checked($med->price?->show_selling_price ?? true)> Sell</label>
                                    <label><input type="checkbox" name="show_ptr" value="1" @checked($med->price?->show_ptr ?? false)> PTR</label>
                                    @can('prices.edit')
                                        <button type="submit" class="rounded-lg bg-teal-700 px-3 py-1 text-xs font-semibold text-white">Save</button>
                                    @endcan
                                </div>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $medicines->links() }}
</div>
@endsection
