@extends('layouts.admin')

@section('title', 'Import History')
@section('heading', 'Bulk Import History')
@section('breadcrumb')
    <span>Import & Export</span> / <span class="font-semibold">Import History</span>
@endsection

@section('content')
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
    <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
            <tr>
                <th class="px-4 py-3">Date</th>
                <th class="px-4 py-3">File & Type</th>
                <th class="px-4 py-3">Processed / Ins / Upd / Fail</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Imported By</th>
                <th class="px-4 py-3 text-right">Details</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($imports as $imp)
                <tr>
                    <td class="px-4 py-3 text-xs text-slate-500">{{ $imp->created_at?->format('d M Y, h:i A') }}</td>
                    <td class="px-4 py-3 text-xs"><div class="font-semibold">{{ $imp->file_name }}</div><div class="text-slate-500 uppercase">{{ $imp->import_type }}</div></td>
                    <td class="px-4 py-3 text-xs">{{ $imp->processed_rows }} / {{ $imp->inserted_rows }} / {{ $imp->updated_rows }} / <span class="text-rose-600 font-semibold">{{ $imp->failed_rows }}</span></td>
                    <td class="px-4 py-3"><x-status-badge :status="$imp->status" /></td>
                    <td class="px-4 py-3 text-xs">{{ $imp->importer?->name ?? 'System' }}</td>
                    <td class="px-4 py-3 text-right"><a href="{{ route('admin.imports.show', $imp) }}" class="text-xs font-semibold text-teal-700 hover:underline">View</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">No imports recorded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $imports->links() }}</div>
@endsection
