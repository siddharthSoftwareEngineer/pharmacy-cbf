@extends('layouts.public')
@inject('media', 'App\Services\MediaStorageService')

@section('content')
<section class="accent-bg py-14 sm:py-16 text-white">
    <div class="public-container">
        <div class="grid gap-8 lg:grid-cols-12 lg:items-center">
            <div class="lg:col-span-8">
                <span class="inline-flex items-center gap-2 rounded-full bg-teal-500/20 border border-teal-300/30 px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-teal-200">
                    <i data-lucide="shield-check" class="h-4 w-4"></i>
                    Qualified Supervision
                </span>
                <h1 class="mt-3 text-3xl sm:text-5xl font-extrabold leading-tight">Registered Pharmacists & Clinical Team</h1>
                <p class="mt-3 max-w-3xl text-base sm:text-lg leading-relaxed text-slate-200">
                    Meet our State Pharmacy Council registered pharmacists responsible for supervised dispensing, cold-chain quality, and verified medicine guidance at {{ $profile?->pharmacy_name }}.
                </p>
            </div>
            <div class="lg:col-span-4 flex flex-wrap lg:justify-end gap-3">
                <a href="{{ route('drug-licence') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-semibold text-white hover:bg-white/20 transition">
                    <i data-lucide="file-badge" class="h-4 w-4 text-teal-300"></i>
                    Drug Licences
                </a>
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-xl brand-bg px-5 py-3 text-sm font-semibold text-white shadow-sm hover:opacity-95 transition">
                    <i data-lucide="message-square" class="h-4 w-4"></i>
                    Contact Pharmacy
                </a>
            </div>
        </div>
    </div>
</section>

<section class="public-container py-10 sm:py-12 space-y-10">
    {{-- Supervision Trust Strip --}}
    <div class="grid gap-4 grid-cols-1 sm:grid-cols-3">
        <div class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-teal-50 brand-text">
                <i data-lucide="badge-check" class="h-6 w-6"></i>
            </div>
            <div>
                <div class="text-sm font-bold text-slate-900">Council Registered</div>
                <p class="text-xs text-slate-500 mt-0.5">Active State Pharmacy Council credentials verified on file</p>
            </div>
        </div>
        <div class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-teal-50 brand-text">
                <i data-lucide="clipboard-check" class="h-6 w-6"></i>
            </div>
            <div>
                <div class="text-sm font-bold text-slate-900">Supervised Dispensing</div>
                <p class="text-xs text-slate-500 mt-0.5">Batch, expiry, and prescription verification checks</p>
            </div>
        </div>
        <div class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-teal-50 brand-text">
                <i data-lucide="clock" class="h-6 w-6"></i>
            </div>
            <div>
                <div class="text-sm font-bold text-slate-900">Scheduled Shift Coverage</div>
                <p class="text-xs text-slate-500 mt-0.5">Dedicated pharmacist availability during operating hours</p>
            </div>
        </div>
    </div>

    @if($pharmacists->isEmpty())
        <x-empty-state title="No Pharmacist Profiles Available" message="Registered pharmacist profiles will be displayed here once published." icon="user-check" />
    @else
        <div @class([
            'grid gap-7',
            'grid-cols-1 max-w-3xl mx-auto' => $pharmacists->count() === 1,
            'grid-cols-1 md:grid-cols-2' => $pharmacists->count() === 2,
            'grid-cols-1 md:grid-cols-2 xl:grid-cols-3' => $pharmacists->count() >= 3,
        ])>
            @foreach($pharmacists as $pharmacist)
                <article class="group flex flex-col justify-between overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm hover:shadow-xl hover:border-teal-200 transition">
                    <div>
                        {{-- Card Top Accent Banner --}}
                        <div class="relative h-24 accent-bg px-5 sm:px-6 pt-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 border border-emerald-300/30 px-3 py-1 text-xs font-semibold text-emerald-100">
                                    <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                                    Verified Registration
                                </span>
                                <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-bold text-white">
                                    {{ $pharmacist->experience_years }}+ Years Exp.
                                </span>
                            </div>
                        </div>

                        <div class="px-5 sm:px-7 pb-7">
                            <div class="relative z-10 -mt-12 flex flex-wrap items-end justify-between gap-3">
                                @if($pharmacist->photo_path)
                                    <img src="{{ $media->publicUrl($pharmacist->photo_path) }}" alt="{{ $pharmacist->full_name }}"
                                         class="h-24 w-24 shrink-0 rounded-2xl object-cover border-4 border-white bg-slate-50 shadow-md">
                                @else
                                    <div class="flex h-24 w-24 shrink-0 items-center justify-center rounded-2xl border-4 border-white bg-teal-50 brand-text shadow-md">
                                        <i data-lucide="user-round-check" class="h-10 w-10"></i>
                                    </div>
                                @endif
                                <div class="pb-1">
                                    <span class="inline-block rounded-lg bg-teal-50 border border-teal-100 px-3 py-1 text-xs font-bold brand-text">
                                        Reg: {{ $pharmacist->registration_number }}
                                    </span>
                                </div>
                            </div>

                            <div class="mt-4">
                                <h2 class="text-xl font-extrabold text-slate-900">{{ $pharmacist->full_name }}</h2>
                                <p class="mt-0.5 text-sm font-bold brand-text">{{ $pharmacist->designation }}</p>
                                <p class="mt-1.5 inline-flex items-start gap-1.5 text-sm font-medium text-slate-600">
                                    <i data-lucide="graduation-cap" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400"></i>
                                    <span>{{ $pharmacist->qualification }}</span>
                                </p>
                            </div>

                            <dl class="mt-5 space-y-3 border-t border-slate-100 pt-5 text-sm">
                                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-1 sm:gap-3">
                                    <dt class="flex items-center gap-2 text-slate-500 shrink-0">
                                        <i data-lucide="building" class="h-4 w-4 text-slate-400"></i>
                                        Council
                                    </dt>
                                    <dd class="sm:text-right font-medium text-slate-800">{{ $pharmacist->pharmacy_council_name }}</dd>
                                </div>
                                @if($pharmacist->availability_schedule)
                                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-1 sm:gap-3">
                                        <dt class="flex items-center gap-2 text-slate-500 shrink-0">
                                            <i data-lucide="calendar-clock" class="h-4 w-4 text-slate-400"></i>
                                            Availability
                                        </dt>
                                        <dd class="sm:text-right font-medium text-slate-800">{{ $pharmacist->availability_schedule }}</dd>
                                    </div>
                                @endif
                                @if($pharmacist->registration_valid_until)
                                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-1 sm:gap-3">
                                        <dt class="flex items-center gap-2 text-slate-500 shrink-0">
                                            <i data-lucide="shield" class="h-4 w-4 text-slate-400"></i>
                                            Valid Until
                                        </dt>
                                        <dd class="font-semibold text-emerald-700">{{ $pharmacist->registration_valid_until->format('d M Y') }}</dd>
                                    </div>
                                @endif
                            </dl>

                            @if($pharmacist->validity_notes)
                                <div class="mt-4 rounded-xl bg-slate-50 border border-slate-100 px-3.5 py-2.5 text-xs text-slate-600">
                                    {{ $pharmacist->validity_notes }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="border-t border-slate-100 bg-slate-50/70 px-5 sm:px-7 py-4 flex flex-wrap items-center justify-between gap-3">
                        <a href="{{ route('medicines.index') }}" class="text-xs font-semibold text-slate-600 hover:brand-text transition">Check Medicine Stock</a>
                        <a href="{{ route('contact') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-teal-50 px-3.5 py-2 text-xs font-bold brand-text hover:bg-teal-100 transition">
                            <i data-lucide="message-square" class="h-3.5 w-3.5"></i>
                            General Enquiry
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    {{-- Compliance Disclaimer --}}
    <div class="rounded-3xl border border-amber-200 bg-amber-50/70 p-6 text-sm text-amber-950 flex items-start gap-3.5">
        <i data-lucide="info" class="mt-0.5 h-5 w-5 shrink-0 text-amber-700"></i>
        <div>
            <p class="font-bold">Prescription & Pharmacist Guidance Notice</p>
            <p class="mt-1 leading-relaxed text-amber-900">
                Schedule H, H1, and X medicines are dispensed strictly against a valid registered medical practitioner's prescription under the supervision of our registered pharmacists. Information displayed here is for statutory transparency only.
            </p>
        </div>
    </div>
</section>
@endsection
