@extends('layouts.admin')

@section('title', 'Permissions Matrix')
@section('heading', 'Granular Permissions Matrix')
@section('breadcrumb')
    <a href="{{ route('admin.users.index') }}">User Management</a> / <span class="font-semibold">Permissions</span>
@endsection

@section('content')
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
    <table class="min-w-full divide-y divide-slate-200 text-xs dark:divide-slate-800">
        <thead class="bg-slate-50 text-left font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
            <tr>
                <th class="px-4 py-3">Permission</th>
                @foreach($roles as $role)<th class="px-4 py-3 text-center">{{ $role->name }}</th>@endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @foreach($modules as $module => $actions)
                @foreach($actions as $action)
                    @php $perm = "{$module}.{$action}"; @endphp
                    <tr>
                        <td class="px-4 py-2 font-mono font-semibold">{{ $perm }}</td>
                        @foreach($roles as $role)
                            <td class="px-4 py-2 text-center">
                                @if($role->hasPermissionTo($perm))
                                    <span class="text-emerald-600 font-bold">✓</span>
                                @else
                                    <span class="text-slate-300">—</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
</div>
@endsection
