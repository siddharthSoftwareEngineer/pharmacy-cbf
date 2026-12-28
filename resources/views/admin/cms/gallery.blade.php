@extends('layouts.admin')
@inject('media', 'App\Services\MediaStorageService')

@section('title', 'Gallery Management')
@section('heading', 'Pharmacy Gallery Management')
@section('breadcrumb')
    <span>Website Management</span> / <span class="font-semibold">Gallery</span>
@endsection

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-4 space-y-5">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-sm font-bold">Upload Gallery Images</h2>
            <form method="POST" action="{{ route('admin.cms.gallery.store') }}" enctype="multipart/form-data" class="mt-4 space-y-3">
                @csrf
                <select name="gallery_category_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    @foreach($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach
                </select>
                <input type="text" name="title" required placeholder="Photo Title *" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                <input type="text" name="caption" placeholder="Caption" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-800">
                <input type="file" name="images[]" multiple required accept="image/*" class="w-full text-xs">
                <button type="submit" class="w-full rounded-xl bg-teal-700 py-2 text-xs font-semibold text-white">Upload Images</button>
            </form>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-sm font-bold">Add Gallery Category</h2>
            <form method="POST" action="{{ route('admin.cms.gallery.categories.store') }}" class="mt-3 flex gap-2">
                @csrf
                <input type="text" name="name" required placeholder="Category name" class="flex-1 rounded-xl border px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-800">
                <button class="rounded-xl bg-slate-900 px-3 py-2 text-xs font-semibold text-white">Add</button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-8">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($items as $item)
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <img src="{{ $media->publicUrl($item->image_path) }}" class="h-40 w-full object-cover">
                    <div class="p-3 text-xs space-y-2">
                        <div class="font-bold">{{ $item->title }}</div>
                        <div class="text-slate-500">{{ $item->category?->name }}</div>
                        <form method="POST" action="{{ route('admin.cms.gallery.delete', $item) }}" onsubmit="return confirm('Delete image?')">
                            @csrf @method('DELETE')
                            <button class="text-rose-600 font-semibold hover:underline">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $items->links() }}</div>
    </div>
</div>
@endsection
