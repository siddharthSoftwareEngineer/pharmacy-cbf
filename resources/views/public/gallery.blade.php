@extends('layouts.public')
@inject('media', 'App\Services\MediaStorageService')

@section('content')
<section class="accent-bg py-14 sm:py-16 text-white">
    <div class="public-container">
        <span class="inline-flex items-center gap-2 rounded-full bg-teal-500/20 border border-teal-300/30 px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-teal-200">
            <i data-lucide="images" class="h-4 w-4"></i>
            Visual Tour
        </span>
        <h1 class="mt-3 text-3xl sm:text-5xl font-extrabold">Pharmacy Gallery</h1>
        <p class="mt-3 max-w-2xl text-base sm:text-lg text-slate-200">Explore our pharmacy interior, dispensing counters, 2°C–8°C cold-chain storage, and customer facilities.</p>
    </div>
</section>

<section class="public-container py-12" x-data="{ lightboxUrl: null, lightboxTitle: '', lightboxCaption: '' }" @keydown.escape.window="lightboxUrl = null">
    <div class="mb-8 flex flex-wrap gap-2.5">
        <a href="{{ route('gallery') }}" class="rounded-xl px-5 py-2.5 text-sm font-semibold transition {{ blank($categorySlug) ? 'brand-bg text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
            All Photos
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('gallery', ['category' => $cat->slug]) }}" class="rounded-xl px-5 py-2.5 text-sm font-semibold transition {{ $categorySlug === $cat->slug ? 'brand-bg text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>

    <div class="grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($items as $item)
            <button type="button"
                    @click="lightboxUrl = '{{ $media->publicUrl($item->image_path) }}'; lightboxTitle = '{{ addslashes($item->title) }}'; lightboxCaption = '{{ addslashes((string) $item->caption) }}'"
                    class="group overflow-hidden rounded-3xl border border-slate-200 bg-white text-left shadow-sm hover:shadow-xl hover:border-teal-200 transition">
                <div class="relative overflow-hidden bg-slate-100">
                    <img src="{{ $media->publicUrl($item->image_path) }}" alt="{{ $item->alt_text ?: $item->title }}" class="h-64 w-full object-cover group-hover:scale-105 transition duration-300" loading="lazy">
                    <span class="absolute top-3 right-3 inline-flex h-9 w-9 items-center justify-center rounded-xl bg-white/90 text-slate-700 shadow-xs opacity-0 group-hover:opacity-100 transition">
                        <i data-lucide="maximize-2" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="p-5">
                    @if($item->category)
                        <span class="inline-block rounded-lg bg-teal-50 px-2.5 py-0.5 text-xs font-bold uppercase tracking-wider brand-text">{{ $item->category->name }}</span>
                    @endif
                    <h2 class="mt-2 text-lg font-bold text-slate-900">{{ $item->title }}</h2>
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
