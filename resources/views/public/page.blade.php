@extends('layouts.public')

@section('content')
<section class="accent-bg py-14 text-white">
    <div class="public-container max-w-5xl">
        <nav class="mb-4 flex items-center gap-2 text-xs font-medium text-teal-200">
            <a href="{{ route('home') }}" class="hover:text-white">Home</a>
            <span>/</span>
            <span class="text-white">{{ $page->title }}</span>
        </nav>
        <h1 class="text-3xl sm:text-5xl font-extrabold">{{ $page->title }}</h1>
        @if($page->subtitle)
            <p class="mt-3 max-w-3xl text-base sm:text-lg text-slate-200">{{ $page->subtitle }}</p>
        @endif
    </div>
</section>

<section class="public-container max-w-5xl py-12 space-y-8">
    <div class="rounded-3xl border border-slate-200 bg-white p-8 sm:p-10 shadow-sm prose prose-lg prose-slate max-w-none">
        {!! $page->content !!}
    </div>

    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white px-6 py-4 text-sm text-slate-600">
        <span>Last updated: {{ $page->updated_at?->format('d M Y') }}</span>
        <div class="flex flex-wrap gap-4 font-semibold brand-text">
            <a href="{{ route('drug-licence') }}" class="hover:underline">Drug Licences</a>
            <a href="{{ route('pharmacists') }}" class="hover:underline">Pharmacists</a>
            <a href="{{ route('contact') }}" class="hover:underline">Contact Us</a>
        </div>
    </div>
</section>
@endsection
