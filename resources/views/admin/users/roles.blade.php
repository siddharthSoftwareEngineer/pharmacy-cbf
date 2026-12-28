@extends('layouts.admin')

@section('title', 'Roles Management')
@section('heading', 'Roles & Access Control')
@section('breadcrumb')
    <a href="{{ route('admin.users.index') }}">User Management</a> / <span class="font-semibold">Roles</span>
@endsection

@section('content')
<div class="space-y-6">
    @foreach($roles as $role)
        <form method="POST" action="{{ route('admin.users.roles.permissions', $role) }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
            @csrf @method('PUT')
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3 dark:border-slate-800">
                <div>
                    <h2 class="text-base font-bold">{{ $role->name }}</h2>
                    <p class="text-xs text-slate-500">{{ $role->users_count }} assigned user(s) • {{ $role->permissions->count() }} permissions</p>
                </div>
                @can('users.manage_settings')
                    <button type="submit" class="rounded-xl bg-teal-700 px-4 py-1.5 text-xs font-semibold text-white">Update Permissions</button>
                @endcan
            </div>

            <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3 text-xs">
                @foreach($modules as $module => $actions)
                    <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/60">
                        <div class="font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">{{ str_replace('_', ' ', $module) }}</div>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach($actions as $action)
                                @php $perm = "{$module}.{$action}"; @endphp
                                <label class="inline-flex items-center gap-1">
                                    <input type="checkbox" name="permissions[]" value="{{ $perm }}" @checked($role->hasPermissionTo($perm)) @disabled($role->name === 'Administrator')>
                                    <span>{{ $action }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </form>
    @endforeach
</div>
@endsection
