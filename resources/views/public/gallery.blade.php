@extends('layouts.public')
@inject('media', 'App\Services\MediaStorageService')

@section('content')
<section class="accent-bg py-14 text-white">
    <div class="public-container">
        <p class="text-sm font-bold uppercase tracking-wider text-teal-300">Visual Tour</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold">Pharmacy Gallery</h1>
        <p class="mt-2 text-base text-slate-200">Explore our pharmacy interior, cold-chain storage, and customer facilities.</p>
    </div>
</section>

<section class="public-container py-12" x-data="{ lightboxUrl: null, lightboxTitle: '', lightboxCaption: '' }">
    <div class="mb-8 flex flex-wrap gap-2.5">
        <a href="{{ route('gallery') }}" class="rounded-xl px-5 py-2.5 text-sm font-semibold {{ blank($categorySlug) ? 'brand-bg text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
            All Photos
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('gallery', ['category' => $cat->slug]) }}" class="rounded-xl px-5 py-2.5 text-sm font-semibold {{ $categorySlug === $cat->slug ? 'brand-bg text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>

    <div class="grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($items as $item)
            <button type="button"
                    @click="lightboxUrl = '{{ $media->publicUrl($item->image_path) }}'; lightboxTitle = '{{ addslashes($item->title) }}'; lightboxCaption = '{{ addslashes((string) $item->caption) }}'"
                    class="group overflow-hidden rounded-3xl border border-slate-200 bg-white text-left shadow-sm hover:shadow-xl transition">
                <div class="overflow-hidden">
                    <img src="{{ $media->publicUrl($item->image_path) }}" alt="{{ $item->alt_text ?: $item->title }}" class="h-64 w-full object-cover group-hover:scale-105 transition duration-300" loading="lazy">
                </div>
                <div class="p-5">
                    <span class="text-xs font-bold uppercase tracking-wider brand-text">{{ $item->category?->name }}</span>
                    <h2 class="mt-1 text-lg font-bold text-slate-900">{{ $item->title }}</h2>
                    @if($item->caption)
                        <p class="mt-1.5 text-sm text-slate-500">{{ $item->caption }}</p>
                    @endif
                </div>
            </button>
        @empty
            <div class="col-span-full">
                <x-empty-state title="No Gallery Photos" message="No photos found for the selected category." icon="images" />
            </div>
        @endforelse
    </div>

    <div class="mt-10">{{ $items->links() }}</div>

    {{-- Lightbox --}}
    <div x-show="lightboxUrl" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/80 p-4" @click.self="lightboxUrl = null">
        <div class="max-w-4xl w-full rounded-3xl bg-white p-5 shadow-2xl">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <div>
                    <h3 class="text-base font-bold text-slate-900" x-text="lightboxTitle"></h3>
                    <p class="text-sm text-slate-500" x-text="lightboxCaption"></p>
                </div>
                <button type="button" @click="lightboxUrl = null" class="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>
            <div class="mt-4">
                <img :src="lightboxUrl" :alt="lightboxTitle" class="mx-auto max-h-[75vh] rounded-2xl object-contain">
            </div>
        </div>
    </div>
</section>
@endsection
