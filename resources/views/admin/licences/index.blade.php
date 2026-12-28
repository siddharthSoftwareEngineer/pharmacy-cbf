@extends('layouts.admin')

@section('title', 'Drug Licences')
@section('heading', 'Drug Licence Management')
@section('breadcrumb')
    <span>Pharmacy Management</span> / <span class="font-semibold">Drug Licences</span>
@endsection

@section('actions')
    <a href="{{ route('admin.licences.index', ['archived' => $showArchived ? 0 : 1]) }}" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
        {{ $showArchived ? 'View Active Licences' : 'View Archived' }}
    </a>
    @can('drug_licences.create')
        <a href="{{ route('admin.licences.create') }}" class="rounded-xl bg-teal-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-teal-800">+ Add Drug Licence</a>
    @endcan
@endsection

@section('content')
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
    <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
            <tr>
                <th class="px-4 py-3">Licence Type & Form</th>
                <th class="px-4 py-3">Licence Number</th>
                <th class="px-4 py-3">Holder & Authority</th>
                <th class="px-4 py-3">Valid Until</th>
                <th class="px-4 py-3">Visibility</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($licences as $lic)
                <tr>
                    <td class="px-4 py-3">
                        <div class="font-semibold">{{ $lic->licence_type }}</div>
                        <div class="text-xs text-slate-500">{{ $lic->form_code }}</div>
                    </td>
                    <td class="px-4 py-3 font-mono text-xs font-semibold">{{ $lic->licence_number }}</td>
                    <td class="px-4 py-3 text-xs">
                        <div class="font-semibold">{{ $lic->licence_holder_name }}</div>
                        <div class="text-slate-500">{{ \Illuminate\Support\Str::limit($lic->issuing_authority, 50) }}</div>
                    </td>
                    <td class="px-4 py-3 text-xs">{{ $lic->valid_until?->format('d M Y') ?? '—' }}</td>
                    <td class="px-4 py-3 text-xs">
                        @if($lic->is_publicly_visible)
                            <span class="text-emerald-700 font-semibold">Public</span>
                        @else
                            <span class="text-slate-500">Private</span>
                        @endif
                        @if($lic->is_mandatory_disclosure)
                            <span class="block text-[10px] text-teal-600">Mandatory Disclosure</span>
                        @endif
                    </td>
                    <td class="px-4 py-3"><x-status-badge :status="$lic->status" /></td>
                    <td class="px-4 py-3 text-right space-x-2">
                        @if($lic->original_document_path)
                            <a href="{{ route('admin.licences.download-original', $lic) }}" class="text-xs font-semibold text-sky-700 hover:underline">Original</a>
                        @endif
                        @if($showArchived)
                            <form method="POST" action="{{ route('admin.licences.restore', $lic->id) }}" class="inline">@csrf<button class="text-xs font-semibold text-teal-700 hover:underline">Restore</button></form>
                        @else
                            @can('drug_licences.edit')
                                <a href="{{ route('admin.licences.edit', $lic) }}" class="text-xs font-semibold text-teal-700 hover:underline">Edit</a>
                            @endcan
                            @can('drug_licences.delete')
                                <form method="POST" action="{{ route('admin.licences.destroy', $lic) }}" class="inline" onsubmit="return confirm('Archive this licence?')">@csrf @method('DELETE')<button class="text-xs font-semibold text-rose-600 hover:underline">Archive</button></form>
                            @endcan
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-sm text-slate-500">No drug licences found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $licences->links() }}</div>
@endsection
