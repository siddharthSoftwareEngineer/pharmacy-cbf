@extends('layouts.admin')

@section('title', 'Map Columns & Preview Import')
@section('heading', 'Step 2: Map Spreadsheet Columns & Preview')
@section('breadcrumb')
    <a href="{{ route('admin.imports.upload', $import->import_type) }}">Import</a> / <span class="font-semibold">Column Mapping & Preview</span>
@endsection

@section('content')
<div class="space-y-6">
    <form method="POST" action="{{ route('admin.imports.execute', $import) }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-5 dark:border-slate-800 dark:bg-slate-900">
        @csrf
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-bold">File: {{ $import->file_name }}</h2>
                <p class="text-xs text-slate-500">Estimated data rows: <strong>{{ $totalEstimatedRows }}</strong> • Processed in chunked batches for shared-hosting efficiency.</p>
            </div>
            <button type="submit" class="rounded-xl bg-teal-700 px-6 py-2.5 text-xs font-semibold text-white hover:bg-teal-800">Run Import Now</button>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($expectedFields as $fieldKey => $meta)
                <div>
                    <label class="block text-xs font-semibold">
                        {{ $meta['label'] }} @if($meta['required'])<span class="text-rose-600">*</span>@endif
                    </label>
                    <select name="mapping[{{ $fieldKey }}]" @if($meta['required']) required @endif class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-800">
                        <option value="">-- Ignore / Not in File --</option>
                        @foreach($headers as $header)
                            @php
                                $normalizedHeader = strtolower(str_replace([' ', '-'], '_', trim($header)));
                                $autoMatched = $normalizedHeader === $fieldKey || str_contains($normalizedHeader, $fieldKey);
                            @endphp
                            <option value="{{ $header }}" @selected($autoMatched)>{{ $header }}</option>
                        @endforeach
                    </select>
                </div>
            @endforeach
        </div>
    </form>

    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <h3 class="mb-3 text-sm font-bold">First {{ count($previewRows) }} Rows Preview</h3>
        <table class="min-w-full divide-y divide-slate-200 text-xs dark:divide-slate-800">
            <thead class="bg-slate-50 dark:bg-slate-800">
                <tr>
                    @foreach($headers as $h)<th class="px-3 py-2 text-left font-semibold">{{ $h }}</th>@endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach($previewRows as $row)
                    <tr>
                        @foreach($headers as $idx => $h)<td class="px-3 py-2">{{ $row[$idx] ?? '' }}</td>@endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
