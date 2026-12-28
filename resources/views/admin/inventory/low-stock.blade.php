@extends('layouts.admin')

@section('title', 'Low Stock Medicines')
@section('heading', 'Low Stock Medicines')
@section('breadcrumb')
    <a href="{{ route('admin.inventory.index') }}">Inventory</a> / <span class="font-semibold">Low Stock</span>
@endsection

@section('content')
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
    <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
            <tr>
                <th class="px-4 py-3">Medicine</th>
                <th class="px-4 py-3">Manufacturer</th>
                <th class="px-4 py-3">Available Qty</th>
                <th class="px-4 py-3">Low Stock Threshold</th>
                <th class="px-4 py-3 text-right">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($medicines as $med)
                <tr>
                    <td class="px-4 py-3"><div class="font-semibold">{{ $med->name }}</div><div class="text-xs text-slate-500">{{ $med->product_code }}</div></td>
                    <td class="px-4 py-3 text-xs">{{ $med->manufacturer?->name }}</td>
                    <td class="px-4 py-3 font-bold text-amber-600">{{ $med->stock?->available_quantity ?? 0 }}</td>
                    <td class="px-4 py-3 text-xs">{{ $med->stock?->low_stock_threshold ?? 10 }}</td>
                    <td class="px-4 py-3 text-right"><a href="{{ route('admin.inventory.adjustment') }}" class="text-xs font-semibold text-teal-700 hover:underline">Adjust Stock</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">No low-stock medicines.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $medicines->links() }}</div>
@endsection
