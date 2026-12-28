@extends('layouts.admin')

@section('title', 'Users Management')
@section('heading', 'Admin & Staff Users Management')
@section('breadcrumb')
    <span>User Management</span> / <span class="font-semibold">Users</span>
@endsection

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    @can('users.create')
        <div class="lg:col-span-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-sm font-bold">Create Staff / Admin Account</h2>
            <form method="POST" action="{{ route('admin.users.store') }}" class="mt-4 space-y-3 text-xs">
                @csrf
                <input type="text" name="name" required placeholder="Full Name *" class="w-full rounded-xl border px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                <input type="email" name="email" required placeholder="Email Address *" class="w-full rounded-xl border px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                <input type="text" name="phone" placeholder="Mobile Number" class="w-full rounded-xl border px-3 py-2 dark:border-slate-700 dark:bg-slate-800">
                <input type="text" name="designation" placeholder="Designation" class="w-full rounded-xl border px-3 py-2 dark:border-slate-700 dark:bg-slate-800">
                <select name="role" required class="w-full rounded-xl border px-3 py-2 dark:border-slate-700 dark:bg-slate-800">
                    @foreach($roles as $role)<option value="{{ $role->name }}">{{ $role->name }}</option>@endforeach
                </select>
                <input type="password" name="password" required minlength="8" placeholder="Password (min 8 chars) *" class="w-full rounded-xl border px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_active" value="1" checked> Active Account</label>
                <button type="submit" class="w-full rounded-xl bg-teal-700 py-2 font-semibold text-white">Create Account</button>
            </form>
        </div>
    @endcan

    <div class="lg:col-span-8 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <table class="min-w-full divide-y divide-slate-200 text-xs dark:divide-slate-800">
            <thead class="bg-slate-50 text-left font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
                <tr>
                    <th class="px-4 py-3">User</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Last Login</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach($users as $u)
                    <tr x-data="{ editing: false }">
                        <td class="px-4 py-3">
                            <div class="font-semibold">{{ $u->name }}</div>
                            <div class="text-slate-500">{{ $u->email }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <span x-show="!editing" class="rounded bg-teal-50 px-2 py-0.5 font-semibold text-teal-800">{{ $u->getRoleNames()->first() }}</span>
                            <form x-show="editing" x-cloak method="POST" action="{{ route('admin.users.update', $u) }}" class="space-y-1.5">
                                @csrf @method('PUT')
                                <input type="text" name="name" value="{{ $u->name }}" class="w-full rounded border px-2 py-1">
                                <input type="email" name="email" value="{{ $u->email }}" class="w-full rounded border px-2 py-1">
                                <select name="role" class="w-full rounded border px-2 py-1">
                                    @foreach($roles as $role)<option value="{{ $role->name }}" @selected($u->hasRole($role->name))>{{ $role->name }}</option>@endforeach
                                </select>
                                <label class="inline-flex items-center gap-1"><input type="checkbox" name="is_active" value="1" @checked($u->is_active)> Active</label>
                                <button class="rounded bg-teal-700 px-3 py-1 text-white font-semibold">Save</button>
                            </form>
                        </td>
                        <td class="px-4 py-3"><x-status-badge :status="$u->is_active ? 'active' : 'archived'" :label="$u->is_active ? 'Active' : 'Disabled'" /></td>
                        <td class="px-4 py-3 text-slate-500">{{ $u->last_login_at?->diffForHumans() ?? 'Never' }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            @can('users.edit')<button type="button" @click="editing = !editing" class="font-semibold text-teal-700 hover:underline">Edit</button>@endcan
                            @can('users.delete')
                                @if($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline" onsubmit="return confirm('Deactivate & archive user?')">@csrf @method('DELETE')<button class="font-semibold text-rose-600 hover:underline">Archive</button></form>
                                @endif
                            @endcan
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
