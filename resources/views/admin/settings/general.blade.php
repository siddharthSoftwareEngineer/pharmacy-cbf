@extends('layouts.admin')

@section('title', 'General Settings')
@section('heading', 'General & Notification Settings')
@section('breadcrumb')
    <span>System Settings</span> / <span class="font-semibold">General</span>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.settings.general.update') }}" class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4 dark:border-slate-800 dark:bg-slate-900">
    @csrf @method('PUT')
    @php $map = $settings->keyBy('key'); @endphp
    <label class="flex items-center justify-between rounded-xl border p-3 text-sm dark:border-slate-700">
        <span>Enable Email Notifications for Overdue Reviews & Stock Alerts</span>
        <input type="checkbox" name="notify_email_enabled" value="1" @checked(($map['notify_email_enabled']?->value ?? '0') === '1')>
    </label>
    <label class="flex items-center justify-between rounded-xl border p-3 text-sm dark:border-slate-700">
        <span>Send Email on New Customer Enquiry</span>
        <input type="checkbox" name="enquiry_email_notifications" value="1" @checked(($map['enquiry_email_notifications']?->value ?? '0') === '1')>
    </label>
    <div>
        <label class="block text-xs font-semibold">Alert Recipient Email Address</label>
        <input type="email" name="notify_email_recipient" value="{{ $map['notify_email_recipient']?->value ?? '' }}" class="mt-1 w-full rounded-xl border px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
    </div>
    <button type="submit" class="rounded-xl bg-teal-700 px-6 py-2.5 text-xs font-semibold text-white">Save General Settings</button>
</form>
@endsection
