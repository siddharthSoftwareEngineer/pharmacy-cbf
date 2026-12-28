@extends('layouts.admin')

@section('title', 'SEO Settings')
@section('heading', 'Page-Level SEO & Search Console Settings')
@section('breadcrumb')
    <span>Website Management</span> / <span class="font-semibold">SEO Settings</span>
@endsection

@section('content')
<div class="space-y-5">
    @foreach($seoPages as $seo)
        <form method="POST" action="{{ route('admin.cms.seo.update', $seo) }}" enctype="multipart/form-data" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs space-y-3 dark:border-slate-800 dark:bg-slate-900">
            @csrf @method('PUT')
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-teal-700">{{ $seo->page_label }} ({{ $seo->page_key }})</h2>
                <button type="submit" class="rounded-xl bg-teal-700 px-4 py-1.5 text-xs font-semibold text-white">Save SEO</button>
            </div>
            <div class="grid gap-3 sm:grid-cols-2 text-xs">
                <div>
                    <label class="font-semibold">Meta Title</label>
                    <input type="text" name="meta_title" value="{{ $seo->meta_title }}" class="mt-1 w-full rounded-lg border px-3 py-1.5 dark:border-slate-700 dark:bg-slate-800">
                </div>
                <div>
                    <label class="font-semibold">Robots Directive</label>
                    <input type="text" name="robots_directive" value="{{ $seo->robots_directive }}" class="mt-1 w-full rounded-lg border px-3 py-1.5 dark:border-slate-700 dark:bg-slate-800">
                </div>
                <div class="sm:col-span-2">
                    <label class="font-semibold">Meta Description</label>
                    <textarea name="meta_description" rows="2" class="mt-1 w-full rounded-lg border px-3 py-1.5 dark:border-slate-700 dark:bg-slate-800">{{ $seo->meta_description }}</textarea>
                </div>
                <div>
                    <label class="font-semibold">Google Analytics ID (GA4)</label>
                    <input type="text" name="google_analytics_id" value="{{ $seo->google_analytics_id }}" placeholder="G-XXXXXXXXXX" class="mt-1 w-full rounded-lg border px-3 py-1.5 dark:border-slate-700 dark:bg-slate-800">
                </div>
                <div>
                    <label class="font-semibold">Google Search Console Verification</label>
                    <input type="text" name="google_search_console_meta" value="{{ $seo->google_search_console_meta }}" class="mt-1 w-full rounded-lg border px-3 py-1.5 dark:border-slate-700 dark:bg-slate-800">
                </div>
            </div>
        </form>
    @endforeach
</div>
@endsection
