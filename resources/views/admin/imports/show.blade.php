@extends('layouts.admin')

@section('title', 'Import Result')
@section('heading', 'Import Summary #'.$import->id)
@section('breadcrumb')
    <a href="{{ route('admin.imports.history') }}">Import History</a> / <span class="font-semibold">Details</span>
@endsection

@section('content')
<div class="space-y-6">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold">{{ $import->file_name }} ({{ ucfirst($import->import_type) }})</h2>
                <p class="mt-1 text-xs text-slate-500">{{ $import->summary }}</p>
            </div>
            <x-status-badge :status="$import->status" />
        </div>

        <div class="mt-5 grid gap-4 sm:grid-cols-4 text-center">
            <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800"><div class="text-xs text-slate-500">Processed</div><div class="text-xl font-bold">{{ $import->processed_rows }}</div></div>
            <div class="rounded-xl bg-emerald-50 p-3 dark:bg-emerald-950/40"><div class="text-xs text-emerald-700">Inserted</div><div class="text-xl font-bold text-emerald-700">{{ $import->inserted_rows }}</div></div>
            <div class="rounded-xl bg-sky-50 p-3 dark:bg-sky-950/40"><div class="text-xs text-sky-700">Updated</div><div class="text-xl font-bold text-sky-700">{{ $import->updated_rows }}</div></div>
            <div class="rounded-xl bg-rose-50 p-3 dark:bg-rose-950/40"><div class="text-xs text-rose-700">Failed</div><div class="text-xl font-bold text-rose-700">{{ $import->failed_rows }}</div></div>
        </div>

        @if($import->failed_rows > 0)
            <div class="mt-4">
                <a href="{{ route('admin.imports.errors', $import) }}" class="inline-flex items-center gap-2 rounded-xl bg-rose-600 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-700">
                    Download Validation Error Report (CSV)
                </a>
            </div>
        @endif
    </div>

    @if($import->errors->isNotEmpty())
        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <table class="min-w-full divide-y divide-slate-200 text-xs dark:divide-slate-800">
                <thead class="bg-slate-50 text-left font-semibold uppercase text-slate-500 dark:bg-slate-800">
                    <tr>
                        <th class="px-4 py-3">Row #</th>
                        <th class="px-4 py-3">Product Code</th>
                        <th class="px-4 py-3">Validation Error</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach($import->errors as $err)
                        <tr>
                            <td class="px-4 py-2 font-mono">{{ $err->row_number }}</td>
                            <td class="px-4 py-2 font-mono">{{ $err->product_code ?: '—' }}</td>
                            <td class="px-4 py-2 text-rose-600">{{ $err->error_message }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
