@extends('layouts.admin')

@section('title', 'Regulatory Update History')
@section('heading', 'Regulatory & Disclosure Update History')
@section('breadcrumb')
    <span>Regulatory Information</span> / <span class="font-semibold">Update History</span>
@endsection

@section('content')
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
    <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
            <tr>
                <th class="px-4 py-3">Date & Time</th>
                <th class="px-4 py-3">Staff User</th>
                <th class="px-4 py-3">Module</th>
                <th class="px-4 py-3">Action</th>
                <th class="px-4 py-3">Subject</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($logs as $log)
                <tr>
                    <td class="px-4 py-3 text-xs text-slate-500">{{ $log->performed_at?->format('d M Y, h:i A') }}</td>
                    <td class="px-4 py-3 font-semibold text-xs">{{ $log->user_name }}</td>
                    <td class="px-4 py-3 text-xs">{{ $log->module }}</td>
                    <td class="px-4 py-3 text-xs">{{ $log->action }}</td>
                    <td class="px-4 py-3 text-xs">{{ $log->subject_label }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">No regulatory updates recorded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $logs->links() }}</div>
@endsection
