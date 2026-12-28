@extends('layouts.public')

@section('content')
<section class="accent-bg py-14 sm:py-16 text-white">
    <div class="public-container">
        <span class="inline-flex items-center gap-2 rounded-full bg-teal-500/20 border border-teal-300/30 px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-teal-200">
            <i data-lucide="help-circle" class="h-4 w-4"></i>
            Help Centre
        </span>
        <h1 class="mt-3 text-3xl sm:text-5xl font-extrabold">Frequently Asked Questions</h1>
        <p class="mt-3 max-w-2xl text-base sm:text-lg text-slate-200">Answers regarding live medicine stock updates, drug licences, registered pharmacist supervision, and dispensing policies.</p>
    </div>
</section>

<section class="public-container max-w-5xl py-12 space-y-10">
    @forelse($faqs as $category => $items)
        <div>
            <div class="mb-4 flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-teal-50 brand-text">
                    <i data-lucide="folder-open" class="h-4 w-4"></i>
                </span>
                <h2 class="text-lg font-bold uppercase tracking-wider brand-text">{{ $category }}</h2>
            </div>
            <div class="space-y-3.5">
                @foreach($items as $faq)
                    <div x-data="{ open: {{ $loop->parent->first && $loop->first ? 'true' : 'false' }} }"
                         class="rounded-2xl border bg-white shadow-sm transition"
                         :class="open ? 'border-teal-300 ring-1 ring-teal-100' : 'border-slate-200'">
                        <button type="button" @click="open = !open" class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left text-base font-semibold text-slate-900">
                            <span>{{ $faq->question }}</span>
                            <i data-lucide="chevron-down" class="h-5 w-5 shrink-0 text-slate-400 transition" :class="{ 'rotate-180 text-teal-700': open }"></i>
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

    <div class="accent-bg rounded-3xl p-8 text-white flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold">Still Have a Question?</h2>
            <p class="mt-1 text-sm text-slate-200">Reach out to our pharmacy team for stock availability or general information.</p>
        </div>
        <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold accent-text hover:bg-slate-100 transition shrink-0">
            <i data-lucide="message-square" class="h-4 w-4 brand-text"></i> Contact Us
        </a>
    </div>
</section>
@endsection
