@extends('layouts.public')
@inject('media', 'App\Services\MediaStorageService')

@section('content')
<section class="accent-bg py-14 sm:py-16 text-white">
    <div class="public-container">
        <div class="grid gap-8 lg:grid-cols-12 lg:items-center">
            <div class="lg:col-span-8">
                <span class="inline-flex items-center gap-2 rounded-full bg-teal-500/20 border border-teal-300/30 px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-teal-200">
                    <i data-lucide="shield-check" class="h-4 w-4"></i>
                    Regulatory Transparency
                </span>
                <h1 class="mt-3 text-3xl sm:text-5xl font-extrabold leading-tight">Drug Licence & Regulatory Disclosures</h1>
                <p class="mt-3 max-w-3xl text-base sm:text-lg leading-relaxed text-slate-200">
                    Statutory drug licence details for {{ $profile?->pharmacy_name }}. Only approved, appropriately redacted certificate previews are published; personal identity documents are never exposed publicly.
                </p>
            </div>
            <div class="lg:col-span-4 grid grid-cols-2 gap-3.5">
                <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-xs">
                    <p class="text-xs font-semibold uppercase tracking-wider text-teal-300">Active Disclosures</p>
                    <p class="mt-1 text-2xl font-extrabold text-white">{{ $licences->count() }}</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-xs">
                    <p class="text-xs font-semibold uppercase tracking-wider text-teal-300">Privacy Guard</p>
                    <p class="mt-1 text-sm font-bold text-white">Redacted Copies Only</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="public-container py-12 space-y-7" x-data="{ previewUrl: null, previewTitle: '' }" @keydown.escape.window="previewUrl = null">
    @forelse($licences as $licence)
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm hover:shadow-md transition">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-7 py-4">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-teal-50 border border-teal-100 px-3 py-1 text-xs font-bold brand-text">
                        <i data-lucide="file-badge" class="h-3.5 w-3.5"></i>
                        {{ $licence->form_code ?: $licence->licence_type }}
                    </span>
                    <h2 class="text-lg sm:text-xl font-bold text-slate-900">{{ $licence->licence_type }}</h2>
                </div>
                <x-status-badge :status="$licence->status" />
            </div>

            <div class="p-7 grid gap-7 lg:grid-cols-12">
                <div class="lg:col-span-8 flex flex-col justify-between space-y-5">
                    <dl class="grid gap-5 sm:grid-cols-2 text-base">
                        <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100">
                            <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Drug Licence Number</dt>
                            <dd class="mt-1 text-lg font-extrabold text-slate-900">{{ $licence->licence_number }}</dd>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100">
                            <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Licence Holder Name</dt>
                            <dd class="mt-1 font-semibold text-slate-900">{{ $licence->licence_holder_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Issuing Authority</dt>
                            <dd class="mt-1 text-sm leading-relaxed text-slate-700">{{ $licence->issuing_authority }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Issue & Validity Information</dt>
                            <dd class="mt-1 text-sm text-slate-700">
                                @if($licence->issue_date) Issued: <span class="font-semibold">{{ $licence->issue_date->format('d M Y') }}</span><br> @endif
                                @if($licence->valid_until) Valid Until: <strong class="text-emerald-700">{{ $licence->valid_until->format('d M Y') }}</strong> @endif
                                @if($licence->validity_notes) <div class="text-xs text-slate-500 mt-1">{{ $licence->validity_notes }}</div> @endif
                            </dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Licensed Premises Address</dt>
                            <dd class="mt-1 text-sm text-slate-700">{{ $licence->licensed_premises_address }}</dd>
                        </div>
                    </dl>

                    <div class="flex items-center gap-2 text-xs text-slate-500 border-t border-slate-100 pt-4">
                        <i data-lucide="clock" class="h-3.5 w-3.5"></i>
                        Last information update: {{ $licence->updated_at?->format('d M Y, h:i A') }}
                    </div>
                </div>

                <div class="lg:col-span-4 flex flex-col justify-between rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-600">Approved Redacted Preview</p>
                        @if($licence->is_redacted_approved && $licence->redacted_certificate_path)
                            <div class="mt-3 overflow-hidden rounded-xl border border-slate-200 bg-white">
                                <img src="{{ $media->publicUrl($licence->redacted_certificate_path) }}" alt="Redacted Licence {{ $licence->licence_number }}" class="h-48 w-full object-contain p-2">
                            </div>
                        @else
                            <div class="mt-3 flex h-48 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-white text-sm text-slate-400">
                                Redacted certificate preview pending upload
                            </div>
                        @endif
                    </div>
                    @if($licence->is_redacted_approved && $licence->redacted_certificate_path)
                        <button type="button"
                                @click="previewUrl = '{{ $media->publicUrl($licence->redacted_certificate_path) }}'; previewTitle = '{{ addslashes($licence->licence_type.' - '.$licence->licence_number) }}'"
                                class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl brand-bg px-4 py-2.5 text-sm font-semibold text-white hover:opacity-95 transition">
                            <i data-lucide="zoom-in" class="h-4 w-4"></i>
                            Preview Redacted Certificate
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <x-empty-state title="No Drug Licences Published" message="Drug licence disclosures have not been published yet." icon="file-badge" />
    @endforelse

    {{-- Modal Lightbox --}}
    <div x-show="previewUrl" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/75 p-4" @click.self="previewUrl = null">
        <div class="max-w-4xl w-full rounded-3xl bg-white p-5 shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                <h3 class="text-base font-bold text-slate-900" x-text="previewTitle"></h3>
                <button type="button" @click="previewUrl = null" class="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>
            <div class="mt-4 max-h-[75vh] overflow-auto">
                <img :src="previewUrl" alt="Redacted Licence Preview" class="mx-auto max-w-full rounded-xl">
            </div>
        </div>
    </div>
</section>
@endsection
