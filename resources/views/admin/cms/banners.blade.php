@extends('layouts.admin')
@inject('media', 'App\Services\MediaStorageService')

@section('title', 'Homepage Banners')
@section('heading', 'Homepage Banner Management')
@section('breadcrumb')
    <span>Website Management</span> / <span class="font-semibold">Homepage Banners</span>
@endsection

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <h2 class="text-sm font-bold">Add Homepage Banner</h2>
        <form method="POST" action="{{ route('admin.cms.banners.store') }}" enctype="multipart/form-data" class="mt-4 space-y-3">
            @csrf
            <input type="text" name="badge_text" placeholder="Badge text (optional)" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-800">
            <input type="text" name="title" required placeholder="Headline *" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <input type="text" name="subtitle" placeholder="Subheadline" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <textarea name="description" rows="2" placeholder="Description" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-800"></textarea>
            <div class="grid grid-cols-2 gap-2">
                <input type="text" name="button_text" placeholder="Button Text" class="rounded-xl border border-slate-200 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-800">
                <input type="text" name="button_url" placeholder="Button URL (/medicines)" class="rounded-xl border border-slate-200 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div class="grid grid-cols-2 gap-2 text-xs">
                <div><label>Desktop Image</label><input type="file" name="desktop_image" class="mt-1 w-full"></div>
                <div><label>Mobile Image</label><input type="file" name="mobile_image" class="mt-1 w-full"></div>
            </div>
            <div class="flex items-center justify-between text-xs">
                <label><input type="checkbox" name="is_active" value="1" checked> Active</label>
                <input type="number" name="display_order" value="1" class="w-20 rounded-lg border px-2 py-1" placeholder="Order">
            </div>
            <button type="submit" class="w-full rounded-xl bg-teal-700 py-2 text-xs font-semibold text-white">Add Banner</button>
        </form>
    </div>

    <div class="lg:col-span-7 space-y-4">
        @foreach($banners as $banner)
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="text-xs font-semibold text-teal-700">{{ $banner->badge_text }}</div>
                        <h3 class="text-base font-bold">{{ $banner->title }}</h3>
                        <p class="text-xs text-slate-500">{{ $banner->subtitle }}</p>
                    </div>
                    <x-status-badge :status="$banner->is_active ? 'active' : 'archived'" :label="$banner->is_active ? 'Active' : 'Inactive'" />
                </div>
                @if($banner->desktop_image_path)
                    <img src="{{ $media->publicUrl($banner->desktop_image_path) }}" class="mt-3 h-28 w-full rounded-xl object-cover">
                @endif
                <form method="POST" action="{{ route('admin.cms.banners.update', $banner) }}" enctype="multipart/form-data" class="mt-4 grid gap-2 sm:grid-cols-3 text-xs border-t border-slate-100 pt-3 dark:border-slate-800">
                    @csrf @method('PUT')
                    <input type="text" name="title" value="{{ $banner->title }}" required class="rounded-lg border px-2 py-1.5 sm:col-span-2 dark:border-slate-700 dark:bg-slate-800">
                    <input type="number" name="display_order" value="{{ $banner->display_order }}" class="rounded-lg border px-2 py-1.5 dark:border-slate-700 dark:bg-slate-800">
                    <input type="text" name="subtitle" value="{{ $banner->subtitle }}" class="rounded-lg border px-2 py-1.5 sm:col-span-2 dark:border-slate-700 dark:bg-slate-800">
                    <label class="flex items-center gap-1.5"><input type="checkbox" name="is_active" value="1" @checked($banner->is_active)> Active</label>
                    <div class="sm:col-span-3 flex justify-between pt-1">
                        <button class="rounded-lg bg-teal-700 px-3 py-1.5 font-semibold text-white">Update</button>
                        <button type="submit" form="del-banner-{{ $banner->id }}" class="text-rose-600 font-semibold hover:underline">Delete</button>
                    </div>
                </form>
                <form id="del-banner-{{ $banner->id }}" method="POST" action="{{ route('admin.cms.banners.delete', $banner) }}" onsubmit="return confirm('Delete banner?')">@csrf @method('DELETE')</form>
            </div>
        @endforeach
    </div>
</div>
@endsection
