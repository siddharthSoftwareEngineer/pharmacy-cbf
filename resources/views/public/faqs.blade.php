@extends('layouts.public')

@section('content')
<section class="accent-bg py-14 text-white">
    <div class="public-container">
        <p class="text-sm font-bold uppercase tracking-wider text-teal-300">Help Centre</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold">Frequently Asked Questions</h1>
        <p class="mt-2 text-base text-slate-200">Answers regarding stock updates, drug licences, pharmacist supervision, and dispensing rules.</p>
    </div>
</section>

<section class="public-container max-w-5xl py-12 space-y-8">
    @forelse($faqs as $category => $items)
        <div>
            <h2 class="mb-4 text-lg font-bold uppercase tracking-wider brand-text">{{ $category }}</h2>
            <div class="space-y-3.5">
                @foreach($items as $faq)
                    <div x-data="{ open: false }" class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <button type="button" @click="open = !open" class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left text-base font-semibold text-slate-900">
                            <span>{{ $faq->question }}</span>
                            <i data-lucide="chevron-down" class="h-5 w-5 shrink-0 transition" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-cloak class="border-t border-slate-100 px-6 py-5 text-base leading-relaxed text-slate-600">
                            {{ $faq->answer }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <x-empty-state title="No FAQs Published" message="Frequently asked questions will appear here soon." icon="help-circle" />
    @endforelse
</section>
@endsection
