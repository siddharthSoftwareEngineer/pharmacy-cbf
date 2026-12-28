@extends('layouts.admin')

@section('title', 'Activity Logs')
@section('heading', 'Administrative Audit & Activity Logs')
@section('breadcrumb')
    <span class="font-semibold">Activity Logs</span>
@endsection

@section('content')
<div class="space-y-4">
    <form method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search user, action, subject..." class="w-64 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900">
        <select name="module" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900">
            <option value="">All Modules</option>
            @foreach($modules as $m)<option value="{{ $m }}" @selected($module === $m)>{{ ucfirst(str_replace('_', ' ', $m)) }}</option>@endforeach
        </select>
        <button class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white">Filter</button>
    </form>

    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <table class="min-w-full divide-y divide-slate-200 text-xs dark:divide-slate-800">
            <thead class="bg-slate-50 text-left font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
                <tr>
                    <th class="px-4 py-3">Date & Time</th>
                    <th class="px-4 py-3">User</th>
                    <th class="px-4 py-3">Module / Action</th>
                    <th class="px-4 py-3">Affected Record</th>
                    <th class="px-4 py-3">Changes</th>
                    <th class="px-4 py-3">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($logs as $log)
                    <tr>
                        <td class="px-4 py-2.5 text-slate-500">{{ $log->performed_at?->format('d M Y, h:i:s A') }}</td>
                        <td class="px-4 py-2.5 font-semibold">{{ $log->user_name }}</td>
                        <td class="px-4 py-2.5"><span class="font-semibold">{{ $log->module }}</span> / {{ $log->action }}</td>
                        <td class="px-4 py-2.5">{{ $log->subject_label ?: '—' }}</td>
                        <td class="px-4 py-2.5 font-mono text-[11px] max-w-xs truncate">
                            @if($log->updated_values) {{ json_encode($log->updated_values) }} @else — @endif
                        </td>
                        <td class="px-4 py-2.5 text-slate-400">{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No activity logs found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $logs->links() }}
</div>
@endsection
