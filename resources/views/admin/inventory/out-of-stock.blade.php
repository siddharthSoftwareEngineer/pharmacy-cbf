@extends('layouts.admin')

@section('title', 'Out of Stock Medicines')
@section('heading', 'Out of Stock Medicines')
@section('breadcrumb')
    <a href="{{ route('admin.inventory.index') }}">Inventory</a> / <span class="font-semibold">Out of Stock</span>
@endsection

@section('content')
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
    <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
            <tr>
                <th class="px-4 py-3">Medicine</th>
                <th class="px-4 py-3">Category</th>
                <th class="px-4 py-3">Manufacturer</th>
                <th class="px-4 py-3">Last Stock Update</th>
                <th class="px-4 py-3 text-right">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($medicines as $med)
                <tr>
                    <td class="px-4 py-3"><div class="font-semibold">{{ $med->name }}</div><div class="text-xs text-slate-500">{{ $med->product_code }}</div></td>
                    <td class="px-4 py-3 text-xs">{{ $med->category?->name }}</td>
                    <td class="px-4 py-3 text-xs">{{ $med->manufacturer?->name }}</td>
                    <td class="px-4 py-3 text-xs text-slate-500">{{ $med->stock?->last_stock_updated_at?->format('d M Y, h:i A') ?? '—' }}</td>
                    <td class="px-4 py-3 text-right"><a href="{{ route('admin.inventory.adjustment') }}" class="text-xs font-semibold text-teal-700 hover:underline">Restock</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">No out-of-stock medicines.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $medicines->links() }}</div>
@endsection
