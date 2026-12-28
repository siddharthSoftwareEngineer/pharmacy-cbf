@extends('layouts.admin')

@section('title', 'Current Inventory')
@section('heading', 'Current Medicine Inventory')
@section('breadcrumb')
    <span>Inventory Management</span> / <span class="font-semibold">Current Inventory</span>
@endsection

@section('actions')
    @can('inventory.edit')
        <a href="{{ route('admin.inventory.bulk-update') }}" class="rounded-xl bg-teal-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-teal-800">Bulk Stock Update</a>
    @endcan
@endsection

@section('content')
<div class="space-y-4">
    <form method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search medicine or product code..." class="w-64 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900">
        <select name="status" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900">
            <option value="">All Statuses</option>
            <option value="in_stock" @selected($status === 'in_stock')>In Stock</option>
            <option value="low_stock" @selected($status === 'low_stock')>Low Stock</option>
            <option value="out_of_stock" @selected($status === 'out_of_stock')>Out of Stock</option>
        </select>
        <button class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white">Filter</button>
    </form>

    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
                <tr>
                    <th class="px-4 py-3">Medicine</th>
                    <th class="px-4 py-3">Category</th>
                    <th class="px-4 py-3">Available Qty</th>
                    <th class="px-4 py-3">Threshold</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Last Updated</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($medicines as $med)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="font-semibold">{{ $med->name }}</div>
                            <div class="text-xs text-slate-500">{{ $med->product_code }} • {{ $med->generic_name }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs">{{ $med->category?->name }}</td>
                        <td class="px-4 py-3 font-bold">{{ $med->stock?->available_quantity ?? 0 }}</td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $med->stock?->low_stock_threshold ?? 10 }}</td>
                        <td class="px-4 py-3"><x-status-badge :status="$med->stock?->stock_status ?? 'out_of_stock'" /></td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $med->stock?->last_stock_updated_at?->format('d M Y, h:i A') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">No inventory records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $medicines->links() }}
</div>
@endsection
