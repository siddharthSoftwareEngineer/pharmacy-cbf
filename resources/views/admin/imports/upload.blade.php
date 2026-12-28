@extends('layouts.admin')

@section('title', 'Import '.ucfirst($importType))
@section('heading', 'Bulk Excel & CSV Import — '.ucfirst($importType))
@section('breadcrumb')
    <span>Import & Export</span> / <span class="font-semibold">Import {{ ucfirst($importType) }}</span>
@endsection

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-7 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <h2 class="text-base font-bold">Step 1: Upload Excel (.xlsx / .xls) or CSV File</h2>
        <p class="mt-1 text-xs text-slate-500">Existing medicines are matched by unique <strong>product_code</strong>. Repeated imports update matching records without creating duplicates.</p>

        <form method="POST" action="{{ route('admin.imports.preview') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
            @csrf
            <input type="hidden" name="import_type" value="{{ $importType }}">
            <div>
                <label class="block text-xs font-semibold">Select Spreadsheet File *</label>
                <input type="file" name="file" required accept=".xlsx,.xls,.csv,.txt" class="mt-2 w-full rounded-xl border border-dashed border-slate-300 p-4 text-xs dark:border-slate-700">
            </div>
            <button type="submit" class="rounded-xl bg-teal-700 px-5 py-2.5 text-xs font-semibold text-white hover:bg-teal-800">Upload & Preview Columns</button>
        </form>
    </div>

    <div class="lg:col-span-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4 dark:border-slate-800 dark:bg-slate-900">
        <h2 class="text-base font-bold">Download Sample Templates</h2>
        <p class="text-xs text-slate-500">Use our pre-formatted templates to guarantee smooth validation and column mapping.</p>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.imports.template', ['type' => $importType, 'format' => 'xlsx']) }}" class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-2 text-xs font-semibold text-emerald-800 hover:bg-emerald-100">Download Excel (.xlsx)</a>
            <a href="{{ route('admin.imports.template', ['type' => $importType, 'format' => 'csv']) }}" class="rounded-xl bg-slate-100 border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-200">Download CSV (.csv)</a>
        </div>

        <div class="border-t border-slate-100 pt-4 dark:border-slate-800">
            <h3 class="text-xs font-bold uppercase text-slate-500">Expected Columns</h3>
            <ul class="mt-2 space-y-1 text-xs">
                @foreach($expectedFields as $key => $meta)
                    <li class="flex justify-between">
                        <span class="font-mono">{{ $key }}</span>
                        <span class="{{ $meta['required'] ? 'text-rose-600 font-semibold' : 'text-slate-400' }}">{{ $meta['required'] ? 'Required' : 'Optional' }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
