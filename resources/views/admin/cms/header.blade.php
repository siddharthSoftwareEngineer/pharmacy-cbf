@extends('layouts.admin')

@section('title', 'Header Settings')
@section('heading', 'Website Header Settings')
@section('breadcrumb')
    <span>Website Management</span> / <span class="font-semibold">Header Settings</span>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.cms.header.update') }}" class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4 dark:border-slate-800 dark:bg-slate-900">
    @csrf @method('PUT')
    <div>
        <label class="block text-xs font-semibold">Top Announcement Bar Text</label>
        <input type="text" name="header_announcement" value="{{ $settings['header_announcement']?->value ?? '' }}" class="mt-1 w-full rounded-xl border px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="block text-xs font-semibold">Header CTA Button Text</label>
            <input type="text" name="header_cta_text" value="{{ $settings['header_cta_text']?->value ?? 'Check Medicine Stock' }}" class="mt-1 w-full rounded-xl border px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Header CTA URL</label>
            <input type="text" name="header_cta_url" value="{{ $settings['header_cta_url']?->value ?? '/medicines' }}" class="mt-1 w-full rounded-xl border px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
    </div>
    <button type="submit" class="rounded-xl bg-teal-700 px-6 py-2.5 text-xs font-semibold text-white">Save Header Settings</button>
</form>
@endsection
