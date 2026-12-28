@extends('layouts.admin')

@section('title', 'Customer Enquiries')
@section('heading', 'Customer Enquiry Management')
@section('breadcrumb')
    <span class="font-semibold">Customer Enquiries</span>
@endsection

@section('actions')
    @can('enquiries.export')
        <a href="{{ route('admin.enquiries.export') }}" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">Export CSV</a>
    @endcan
@endsection

@section('content')
<div class="space-y-4">
    <form method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search name, mobile, subject, ref..." class="w-64 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900">
        <select name="status" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900">
            <option value="">All Statuses</option>
            @foreach(['new', 'contacted', 'resolved', 'archived'] as $st)
                <option value="{{ $st }}" @selected($status === $st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
        <button class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white">Filter</button>
    </form>

    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
                <tr>
                    <th class="px-4 py-3">Reference</th>
                    <th class="px-4 py-3">Customer</th>
                    <th class="px-4 py-3">Subject</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($enquiries as $enq)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs font-bold">{{ $enq->reference_number }}</td>
                        <td class="px-4 py-3 text-xs"><div class="font-semibold">{{ $enq->full_name }}</div><div class="text-slate-500">{{ $enq->mobile_number }}</div></td>
                        <td class="px-4 py-3 text-xs">{{ $enq->subject }}</td>
                        <td class="px-4 py-3"><x-status-badge :status="$enq->status" /></td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $enq->created_at?->format('d M Y, h:i A') }}</td>
                        <td class="px-4 py-3 text-right"><a href="{{ route('admin.enquiries.show', $enq) }}" class="text-xs font-semibold text-teal-700 hover:underline">Manage</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">No enquiries found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $enquiries->links() }}
</div>
@endsection
