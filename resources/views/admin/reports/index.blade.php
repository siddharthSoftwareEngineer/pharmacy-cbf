@extends('layouts.admin')

@section('title', 'Reports')
@section('heading', 'Reports & Regulatory Exports')
@section('breadcrumb')
    <span class="font-semibold">Reports</span>
@endsection

@section('content')
<div class="space-y-5">
    <form method="GET" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs grid gap-3 sm:grid-cols-5 items-end dark:border-slate-800 dark:bg-slate-900">
        <div class="sm:col-span-2">
            <label class="block text-xs font-semibold">Report Type</label>
            <select name="type" class="mt-1 w-full rounded-xl border px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                @foreach($reportTypes as $key => $label)
                    <option value="{{ $key }}" @selected($type === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold">From Date</label>
            <input type="date" name="from" value="{{ $from }}" class="mt-1 w-full rounded-xl border px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">To Date</label>
            <input type="date" name="to" value="{{ $to }}" class="mt-1 w-full rounded-xl border px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <button type="submit" class="rounded-xl bg-teal-700 px-4 py-2.5 text-xs font-semibold text-white">Generate</button>
    </form>

    @can('reports.export')
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.reports.export', ['type' => $type, 'from' => $from, 'to' => $to, 'format' => 'pdf']) }}" class="rounded-xl bg-rose-700 px-4 py-2 text-xs font-semibold text-white">Download Printable PDF</a>
            <a href="{{ route('admin.reports.export', ['type' => $type, 'from' => $from, 'to' => $to, 'format' => 'xlsx']) }}" class="rounded-xl bg-emerald-700 px-4 py-2 text-xs font-semibold text-white">Export Excel (.xlsx)</a>
            <a href="{{ route('admin.reports.export', ['type' => $type, 'from' => $from, 'to' => $to, 'format' => 'csv']) }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700">Export CSV</a>
        </div>
    @endcan

    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <table class="min-w-full divide-y divide-slate-200 text-xs dark:divide-slate-800">
            <thead class="bg-slate-50 text-left font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
                <tr>
                    @foreach($report['headers'] as $h)<th class="px-4 py-3">{{ $h }}</th>@endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($report['rows'] as $row)
                    <tr>
                        @foreach($row as $cell)<td class="px-4 py-2.5">{{ $cell ?? '—' }}</td>@endforeach
                    </tr>
                @empty
                    <tr><td colspan="{{ count($report['headers']) }}" class="px-4 py-8 text-center text-slate-500">No records in this report range.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
