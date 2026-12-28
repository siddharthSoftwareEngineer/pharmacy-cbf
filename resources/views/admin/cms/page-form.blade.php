@extends('layouts.admin')

@section('title', $page->exists ? 'Edit Page' : 'Create Page')
@section('heading', $page->exists ? 'Edit Page: '.$page->title : 'Create Custom Page')
@section('breadcrumb')
    <a href="{{ route('admin.cms.pages') }}">Pages</a> / <span class="font-semibold">{{ $page->exists ? 'Edit' : 'Create' }}</span>
@endsection

@section('content')
<form method="POST" action="{{ $page->exists ? route('admin.cms.pages.update', $page) : route('admin.cms.pages.store') }}"
      class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4 dark:border-slate-800 dark:bg-slate-900">
    @csrf
    @if($page->exists) @method('PUT') @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="block text-xs font-semibold">Page Title *</label>
            <input type="text" name="title" value="{{ old('title', $page->title) }}" required class="mt-1 w-full rounded-xl border px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">URL Slug *</label>
            <input type="text" name="slug" value="{{ old('slug', $page->slug) }}" @readonly($page->is_system_page) required class="mt-1 w-full rounded-xl border px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs font-semibold">Subtitle</label>
            <input type="text" name="subtitle" value="{{ old('subtitle', $page->subtitle) }}" class="mt-1 w-full rounded-xl border px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs font-semibold">Page Content (HTML supported) *</label>
            <textarea name="content" rows="10" required class="mt-1 w-full rounded-xl border px-3 py-2 font-mono text-xs dark:border-slate-700 dark:bg-slate-800">{{ old('content', $page->content) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-semibold">SEO Meta Title</label>
            <input type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}" class="mt-1 w-full rounded-xl border px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Canonical URL</label>
            <input type="url" name="canonical_url" value="{{ old('canonical_url', $page->canonical_url) }}" class="mt-1 w-full rounded-xl border px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs font-semibold">SEO Meta Description</label>
            <textarea name="meta_description" rows="2" class="mt-1 w-full rounded-xl border px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-800">{{ old('meta_description', $page->meta_description) }}</textarea>
        </div>
    </div>

    <label class="inline-flex items-center gap-2 text-xs font-semibold">
        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $page->is_published))> Published
    </label>

    <div class="flex justify-end gap-3">
        <a href="{{ route('admin.cms.pages') }}" class="rounded-xl border px-4 py-2 text-xs font-semibold">Cancel</a>
        <button type="submit" class="rounded-xl bg-teal-700 px-6 py-2 text-xs font-semibold text-white">Save Page</button>
    </div>
</form>
@endsection
