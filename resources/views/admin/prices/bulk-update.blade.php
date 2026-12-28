@extends('layouts.admin')

@section('title', 'Bulk Price Update')
@section('heading', 'Bulk Medicine Price Update')
@section('breadcrumb')
    <a href="{{ route('admin.prices.index') }}">Prices</a> / <span class="font-semibold">Bulk Update</span>
@endsection

@section('content')
<div class="space-y-4">
    <form method="GET" class="flex gap-2">
        <input type="text" name="search" value="{{ $search }}" placeholder="Filter medicines..." class="w-64 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900">
        <button class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white">Filter</button>
    </form>

    <form method="POST" action="{{ route('admin.prices.bulk-update.process') }}" class="space-y-4">
        @csrf
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs flex flex-wrap gap-3 dark:border-slate-800 dark:bg-slate-900">
            <input type="text" name="reason" value="Scheduled batch price revision" required class="flex-1 min-w-[240px] rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <button type="submit" class="rounded-xl bg-teal-700 px-5 py-2 text-xs font-semibold text-white hover:bg-teal-800">Save Changed Prices</button>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
                    <tr>
                        <th class="px-4 py-3">Medicine</th>
                        <th class="px-4 py-3">MRP (₹)</th>
                        <th class="px-4 py-3">PTR (₹)</th>
                        <th class="px-4 py-3">PTC (₹)</th>
                        <th class="px-4 py-3">Selling Price (₹)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach($medicines as $idx => $med)
                        <tr>
                            <td class="px-4 py-3">
                                <input type="hidden" name="items[{{ $idx }}][medicine_id]" value="{{ $med->id }}">
                                <div class="font-semibold">{{ $med->name }}</div>
                                <div class="text-xs text-slate-500">{{ $med->product_code }}</div>
                            </td>
                            <td class="px-4 py-3"><input type="number" step="0.01" name="items[{{ $idx }}][mrp]" value="{{ $med->price?->mrp ?? 0 }}" required class="w-28 rounded-lg border px-2 py-1 text-xs dark:border-slate-700 dark:bg-slate-800"></td>
                            <td class="px-4 py-3"><input type="number" step="0.01" name="items[{{ $idx }}][ptr]" value="{{ $med->price?->ptr }}" class="w-28 rounded-lg border px-2 py-1 text-xs dark:border-slate-700 dark:bg-slate-800"></td>
                            <td class="px-4 py-3"><input type="number" step="0.01" name="items[{{ $idx }}][ptc]" value="{{ $med->price?->ptc }}" class="w-28 rounded-lg border px-2 py-1 text-xs dark:border-slate-700 dark:bg-slate-800"></td>
                            <td class="px-4 py-3"><input type="number" step="0.01" name="items[{{ $idx }}][selling_price]" value="{{ $med->price?->selling_price }}" class="w-28 rounded-lg border px-2 py-1 text-xs dark:border-slate-700 dark:bg-slate-800"></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </form>
    {{ $medicines->links() }}
</div>
@endsection
