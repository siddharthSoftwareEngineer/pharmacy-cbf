@extends('layouts.admin')

@section('title', 'Email Settings')
@section('heading', 'SMTP & Email Configuration')
@section('breadcrumb')
    <span>System Settings</span> / <span class="font-semibold">Email</span>
@endsection

@section('content')
<div class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4 dark:border-slate-800 dark:bg-slate-900">
    <p class="text-xs text-slate-500">For security, SMTP credentials are managed via environment variables in your server's <code>.env</code> file.</p>
    <dl class="space-y-3 text-sm">
        <div class="flex justify-between border-b pb-2 dark:border-slate-800"><dt class="text-slate-500">Active Mailer</dt><dd class="font-mono font-semibold">{{ $mailConfig['mailer'] }}</dd></div>
        <div class="flex justify-between border-b pb-2 dark:border-slate-800"><dt class="text-slate-500">SMTP Host</dt><dd class="font-mono">{{ $mailConfig['host'] ?: 'Not set' }}</dd></div>
        <div class="flex justify-between border-b pb-2 dark:border-slate-800"><dt class="text-slate-500">SMTP Port</dt><dd class="font-mono">{{ $mailConfig['port'] ?: 'Not set' }}</dd></div>
        <div class="flex justify-between border-b pb-2 dark:border-slate-800"><dt class="text-slate-500">From Address</dt><dd class="font-mono">{{ $mailConfig['from_address'] }}</dd></div>
        <div class="flex justify-between"><dt class="text-slate-500">From Name</dt><dd class="font-semibold">{{ $mailConfig['from_name'] }}</dd></div>
    </dl>
</div>
@endsection
