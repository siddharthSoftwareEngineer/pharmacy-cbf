@extends('layouts.admin')

@section('title', 'Weekly Stock Review')
@section('heading', 'Periodic Inventory Review & Confirmation')
@section('breadcrumb')
    <a href="{{ route('admin.inventory.index') }}">Inventory</a> / <span class="font-semibold">Weekly Stock Review</span>
@endsection

@section('content')
<div class="space-y-6">
    <div class="rounded-2xl border {{ $isOverdue ? 'border-amber-300 bg-amber-50 dark:bg-amber-950/30' : 'border-slate-200 bg-white dark:bg-slate-900 dark:border-slate-800' }} p-6 shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold">{{ $isOverdue ? 'Inventory Review Overdue / Pending' : 'Inventory Review Up to Date' }}</h2>
                <div class="mt-2 grid gap-x-8 gap-y-1 sm:grid-cols-3 text-xs">
                    <div>Last Inventory Update: <strong>{{ $profile->last_inventory_updated_at?->format('d M Y, h:i A') ?? '—' }}</strong></div>
                    <div>Last Confirmed Review: <strong>{{ $profile->last_inventory_reviewed_at?->format('d M Y, h:i A') ?? 'Never' }}</strong></div>
                    <div>Next Scheduled Review: <strong>{{ $profile->next_inventory_review_at?->format('d M Y') ?? 'Due Now' }}</strong> (Every {{ $profile->review_frequency_days }} days)</div>
                </div>
            </div>
            <a href="{{ route('admin.reports.export', ['type' => 'weekly_reviews', 'format' => 'pdf']) }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Download PDF Report</a>
        </div>

        @can('inventory.edit')
            <form method="POST" action="{{ route('admin.inventory.weekly-review.confirm') }}" class="mt-5 flex flex-wrap gap-3 border-t border-slate-200/70 pt-4">
                @csrf
                <input type="text" name="remarks" placeholder="Review remarks (e.g. Physical count verified against shelf stock)" class="flex-1 min-w-[260px] rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                <button type="submit" class="rounded-xl bg-teal-700 px-5 py-2 text-xs font-semibold text-white hover:bg-teal-800">Confirm Inventory Review Completed</button>
            </form>
        @endcan
    </div>

    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
                <tr>
                    <th class="px-4 py-3">Reviewed At</th>
                    <th class="px-4 py-3">Reviewed By</th>
                    <th class="px-4 py-3">Total / Available / Low / Out</th>
                    <th class="px-4 py-3">Next Due</th>
                    <th class="px-4 py-3">Remarks</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($logs as $log)
                    <tr>
                        <td class="px-4 py-3 text-xs">{{ $log->reviewed_at?->format('d M Y, h:i A') }}</td>
                        <td class="px-4 py-3 text-xs font-semibold">{{ $log->reviewer?->name ?? 'System' }}</td>
                        <td class="px-4 py-3 text-xs">{{ $log->total_medicines_count }} / <span class="text-emerald-600 font-semibold">{{ $log->available_count }}</span> / <span class="text-amber-600">{{ $log->low_stock_count }}</span> / <span class="text-rose-600">{{ $log->out_of_stock_count }}</span></td>
                        <td class="px-4 py-3 text-xs">{{ $log->next_scheduled_review_at?->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $log->remarks ?: '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">No inventory reviews logged yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $logs->links() }}
</div>
@endsection
