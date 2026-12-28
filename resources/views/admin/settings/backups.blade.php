@extends('layouts.admin')

@section('title', 'Database Backups')
@section('heading', 'Database Backup Management')
@section('breadcrumb')
    <span>System Settings</span> / <span class="font-semibold">Backups</span>
@endsection

@section('actions')
    @can('system_settings.manage_settings')
        <form method="POST" action="{{ route('admin.settings.backups.create') }}">
            @csrf
            <button type="submit" class="rounded-xl bg-teal-700 px-4 py-2 text-xs font-semibold text-white hover:bg-teal-800">Create SQL Backup Now</button>
        </form>
    @endcan
@endsection

@section('content')
<div class="rounded-2xl border border-slate-200 bg-white shadow-xs overflow-hidden dark:border-slate-800 dark:bg-slate-900">
    <table class="min-w-full divide-y divide-slate-200 text-xs dark:divide-slate-800">
        <thead class="bg-slate-50 text-left font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
            <tr>
                <th class="px-4 py-3">Backup File (Private Storage)</th>
                <th class="px-4 py-3">Size</th>
                <th class="px-4 py-3">Created</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($backups as $b)
                <tr>
                    <td class="px-4 py-3 font-mono font-semibold">{{ $b['name'] }}</td>
                    <td class="px-4 py-3">{{ number_format($b['size'] / 1024, 1) }} KB</td>
                    <td class="px-4 py-3 text-slate-500">{{ \Carbon\Carbon::createFromTimestamp($b['last_modified'])->format('d M Y, h:i A') }}</td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('admin.settings.backups.download', $b['name']) }}" class="font-semibold text-teal-700 hover:underline">Download</a>
                        <form method="POST" action="{{ route('admin.settings.backups.delete', $b['name']) }}" class="inline" onsubmit="return confirm('Delete backup?')">@csrf @method('DELETE')<button class="font-semibold text-rose-600 hover:underline">Delete</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">No backups created yet. Backups are stored privately outside the public directory.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
