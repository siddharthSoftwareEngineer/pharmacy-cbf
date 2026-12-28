@extends('layouts.admin')
@inject('media', 'App\Services\MediaStorageService')

@section('title', 'Registered Pharmacists')
@section('heading', 'Registered Pharmacist Management')
@section('breadcrumb')
    <span>Pharmacy Management</span> / <span class="font-semibold">Registered Pharmacists</span>
@endsection

@section('actions')
    <a href="{{ route('admin.pharmacists.index', ['archived' => $showArchived ? 0 : 1]) }}" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
        {{ $showArchived ? 'Active Pharmacists' : 'Archived' }}
    </a>
    @can('pharmacists.create')
        <a href="{{ route('admin.pharmacists.create') }}" class="rounded-xl bg-teal-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-teal-800">+ Add Pharmacist</a>
    @endcan
@endsection

@section('content')
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
    <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
            <tr>
                <th class="px-4 py-3">Pharmacist</th>
                <th class="px-4 py-3">Registration No. & Council</th>
                <th class="px-4 py-3">Qualification & Exp.</th>
                <th class="px-4 py-3">Availability</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($pharmacists as $ph)
                <tr>
                    <td class="px-4 py-3 flex items-center gap-3">
                        <img src="{{ $media->publicUrl($ph->photo_path) ?? '' }}" class="h-10 w-10 rounded-xl object-cover bg-slate-100">
                        <div>
                            <div class="font-semibold">{{ $ph->full_name }}</div>
                            <div class="text-xs text-slate-500">{{ $ph->designation }}</div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-xs">
                        <div class="font-mono font-bold">{{ $ph->registration_number }}</div>
                        <div class="text-slate-500">{{ $ph->pharmacy_council_name }}</div>
                    </td>
                    <td class="px-4 py-3 text-xs">{{ $ph->qualification }} ({{ $ph->experience_years }} yrs)</td>
                    <td class="px-4 py-3 text-xs">{{ $ph->availability_schedule ?: '—' }}</td>
                    <td class="px-4 py-3"><x-status-badge :status="$ph->is_active ? 'active' : 'archived'" :label="$ph->is_active ? 'Active' : 'Inactive'" /></td>
                    <td class="px-4 py-3 text-right space-x-2">
                        @if($showArchived)
                            <form method="POST" action="{{ route('admin.pharmacists.restore', $ph->id) }}" class="inline">@csrf<button class="text-xs font-semibold text-teal-700 hover:underline">Restore</button></form>
                        @else
                            @can('pharmacists.edit')<a href="{{ route('admin.pharmacists.edit', $ph) }}" class="text-xs font-semibold text-teal-700 hover:underline">Edit</a>@endcan
                            @can('pharmacists.delete')
                                <form method="POST" action="{{ route('admin.pharmacists.destroy', $ph) }}" class="inline" onsubmit="return confirm('Archive pharmacist?')">@csrf @method('DELETE')<button class="text-xs font-semibold text-rose-600 hover:underline">Archive</button></form>
                            @endcan
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">No pharmacist records found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $pharmacists->links() }}</div>
@endsection
