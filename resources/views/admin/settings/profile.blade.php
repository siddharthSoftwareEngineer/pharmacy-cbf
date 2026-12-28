@extends('layouts.admin')

@section('title', 'Profile Settings')
@section('heading', 'My Staff Profile & Password')
@section('breadcrumb')
    <span>System Settings</span> / <span class="font-semibold">Profile Settings</span>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.settings.profile.update') }}" enctype="multipart/form-data" class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4 dark:border-slate-800 dark:bg-slate-900">
    @csrf @method('PUT')
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="block text-xs font-semibold">Full Name *</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="mt-1 w-full rounded-xl border px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="mt-1 w-full rounded-xl border px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Designation</label>
            <input type="text" name="designation" value="{{ old('designation', $user->designation) }}" class="mt-1 w-full rounded-xl border px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Avatar Image</label>
            <input type="file" name="avatar" class="mt-1 w-full text-xs">
        </div>
    </div>

    <div class="border-t border-slate-100 pt-4 dark:border-slate-800">
        <h3 class="text-xs font-bold uppercase text-slate-500">Change Password (Optional)</h3>
        <div class="mt-3 grid gap-3 sm:grid-cols-3">
            <input type="password" name="current_password" placeholder="Current Password" class="rounded-xl border px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-800">
            <input type="password" name="password" placeholder="New Password" class="rounded-xl border px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-800">
            <input type="password" name="password_confirmation" placeholder="Confirm New Password" class="rounded-xl border px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-800">
        </div>
    </div>

    <button type="submit" class="rounded-xl bg-teal-700 px-6 py-2.5 text-xs font-semibold text-white">Save My Profile</button>
</form>
@endsection
