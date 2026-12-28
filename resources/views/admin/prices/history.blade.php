@extends('layouts.admin')

@section('title', 'Price Update History')
@section('heading', 'Medicine Price Update History')
@section('breadcrumb')
    <a href="{{ route('admin.prices.index') }}">Prices</a> / <span class="font-semibold">History</span>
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
                    <th class="px-4 py-3">Date & Time</th>
                    <th class="px-4 py-3">Medicine</th>
                    <th class="px-4 py-3">MRP (Prev &rarr; New)</th>
                    <th class="px-4 py-3">PTC (Prev &rarr; New)</th>
                    <th class="px-4 py-3">Reason</th>
                    <th class="px-4 py-3">Updated By</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($histories as $h)
                    <tr>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $h->changed_at?->format('d M Y, h:i A') }}</td>
                        <td class="px-4 py-3">
                            <div class="font-semibold">{{ $h->medicine?->name }}</div>
                            <div class="text-xs text-slate-500">{{ $h->medicine?->product_code }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs">₹{{ $h->previous_mrp ?? '—' }} &rarr; <strong>₹{{ $h->updated_mrp ?? '—' }}</strong></td>
                        <td class="px-4 py-3 text-xs">₹{{ $h->previous_ptc ?? '—' }} &rarr; <strong>₹{{ $h->updated_ptc ?? '—' }}</strong></td>
                        <td class="px-4 py-3 text-xs">{{ $h->change_reason }}</td>
                        <td class="px-4 py-3 text-xs">{{ $h->updater?->name ?? 'System' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">No price history recorded.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $histories->links() }}
</div>
@endsection
