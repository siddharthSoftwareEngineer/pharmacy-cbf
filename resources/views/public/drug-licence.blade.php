@extends('layouts.public')
@inject('media', 'App\Services\MediaStorageService')

@section('content')
<section class="accent-bg py-14 text-white">
    <div class="public-container">
        <p class="text-sm font-bold uppercase tracking-wider text-teal-300">Regulatory Transparency</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold">Drug Licence & Regulatory Disclosures</h1>
        <p class="mt-3 max-w-3xl text-base text-slate-200">
            Statutory drug licence information for {{ $profile?->pharmacy_name }}. Only approved, appropriately redacted licence previews are published here; private personal identification documents are never exposed publicly.
        </p>
    </div>
</section>

<section class="public-container py-12 space-y-6" x-data="{ previewUrl: null, previewTitle: '' }">
    @forelse($licences as $licence)
        <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm grid gap-6 lg:grid-cols-12">
            <div class="lg:col-span-8 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <span class="inline-flex items-center rounded-xl bg-teal-50 px-3 py-1 text-sm font-bold brand-text">
                            {{ $licence->form_code ?: $licence->licence_type }}
                        </span>
                        <h2 class="mt-2.5 text-2xl font-bold text-slate-900">{{ $licence->licence_type }}</h2>
                    </div>
                    <x-status-badge :status="$licence->status" />
                </div>

                <dl class="grid gap-5 sm:grid-cols-2 text-base border-t border-slate-100 pt-5">
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Drug Licence Number</dt>
                        <dd class="mt-0.5 font-bold text-slate-900">{{ $licence->licence_number }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Licence Holder Name</dt>
                        <dd class="mt-0.5 font-semibold text-slate-900">{{ $licence->licence_holder_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Issuing Authority</dt>
                        <dd class="mt-0.5 text-slate-700">{{ $licence->issuing_authority }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Issue & Validity Information</dt>
                        <dd class="mt-0.5 text-slate-700">
                            @if($licence->issue_date) Issued: {{ $licence->issue_date->format('d M Y') }} <br> @endif
                            @if($licence->valid_until) Valid Until: <strong>{{ $licence->valid_until->format('d M Y') }}</strong> @endif
                            @if($licence->validity_notes) <div class="text-sm text-slate-500 mt-0.5">{{ $licence->validity_notes }}</div> @endif
                        </dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Licensed Premises Address</dt>
                        <dd class="mt-0.5 text-slate-700">{{ $licence->licensed_premises_address }}</dd>
                    </div>
                </dl>

                <div class="text-sm text-slate-500">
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
                            class="mt-4 w-full rounded-xl brand-bg px-4 py-2.5 text-sm font-semibold text-white hover:opacity-95">
                        Preview Redacted Certificate
                    </button>
                @endif
            </div>
        </div>
    @empty
        <x-empty-state title="No Drug Licences Published" message="Drug licence disclosures have not been published yet." icon="file-badge" />
    @endforelse

    {{-- Modal Lightbox --}}
    <div x-show="previewUrl" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/75 p-4" @click.self="previewUrl = null">
        <div class="max-w-4xl w-full rounded-2xl bg-white p-5 shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                <h3 class="text-base font-bold text-slate-900" x-text="previewTitle"></h3>
                <button type="button" @click="previewUrl = null" class="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>
            <div class="mt-4 max-h-[75vh] overflow-auto">
                <img :src="previewUrl" alt="Redacted Licence Preview" class="mx-auto max-w-full">
            </div>
        </div>
    </div>
</section>
@endsection
