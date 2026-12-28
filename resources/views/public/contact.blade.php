@extends('layouts.public')

@section('content')
<section class="accent-bg py-14 sm:py-16 text-white">
    <div class="public-container">
        <div class="grid gap-8 lg:grid-cols-12 lg:items-center">
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-2 rounded-full bg-teal-500/20 border border-teal-300/30 px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-teal-200">
                    <i data-lucide="headphones" class="h-4 w-4"></i>
                    Get In Touch
                </span>
                <h1 class="mt-3 text-3xl sm:text-5xl font-extrabold leading-tight">Contact {{ $profile?->pharmacy_name }}</h1>
                <p class="mt-3 max-w-2xl text-base sm:text-lg leading-relaxed text-slate-200">
                    Reach out to confirm medicine availability, store opening hours, or general pharmacy service enquiries.
                </p>
            </div>

            <div class="lg:col-span-5 flex flex-wrap lg:justify-end gap-3">
                @if($profile?->contact_number)
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $profile->contact_number) }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold accent-text shadow-sm hover:bg-slate-100 transition">
                        <i data-lucide="phone-call" class="h-4 w-4 brand-text"></i>
                        Call Counter
                    </a>
                @endif
                @if($profile?->whatsapp_number)
                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $profile->whatsapp_number) }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 transition">
                        <i data-lucide="message-circle" class="h-4 w-4"></i>
                        WhatsApp
                    </a>
                @endif
                @if($profile?->google_maps_link)
                    <a href="{{ $profile->google_maps_link }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-semibold text-white hover:bg-white/20 transition">
                        <i data-lucide="navigation" class="h-4 w-4 text-teal-300"></i>
                        Directions
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="public-container py-10 sm:py-12 space-y-8 sm:space-y-10">
    <x-flash-messages />

    {{-- Quick Contact Channel Cards --}}
    <div class="grid gap-4 grid-cols-1 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs hover:shadow-md transition">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 brand-text">
                <i data-lucide="map-pin" class="h-5 w-5"></i>
            </div>
            <h2 class="mt-3.5 text-xs font-bold uppercase tracking-wider text-slate-400">Visit Store</h2>
            <p class="mt-1 text-sm font-semibold text-slate-800">{{ $profile?->city }}, {{ $profile?->state }} - {{ $profile?->pin_code }}</p>
        </div>

        @if($profile?->contact_number)
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $profile->contact_number) }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs hover:border-teal-300 hover:shadow-md transition">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 brand-text">
                    <i data-lucide="phone" class="h-5 w-5"></i>
                </div>
                <h2 class="mt-3.5 text-xs font-bold uppercase tracking-wider text-slate-400">Call Helpline</h2>
                <p class="mt-1 text-sm font-bold text-slate-900">{{ $profile->contact_number }}</p>
            </a>
        @endif

        @if($profile?->whatsapp_number)
            <a href="https://wa.me/{{ preg_replace('/\D/', '', $profile->whatsapp_number) }}" target="_blank" rel="noopener noreferrer" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs hover:border-emerald-300 hover:shadow-md transition">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <i data-lucide="message-circle" class="h-5 w-5"></i>
                </div>
                <h2 class="mt-3.5 text-xs font-bold uppercase tracking-wider text-slate-400">WhatsApp Desk</h2>
                <p class="mt-1 text-sm font-bold text-slate-900">+{{ preg_replace('/\D/', '', $profile->whatsapp_number) }}</p>
            </a>
        @endif

        @if($profile?->email)
            <a href="mailto:{{ $profile->email }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs hover:border-teal-300 hover:shadow-md transition">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 brand-text">
                    <i data-lucide="mail" class="h-5 w-5"></i>
                </div>
                <h2 class="mt-3.5 text-xs font-bold uppercase tracking-wider text-slate-400">Email Support</h2>
                <p class="mt-1 text-sm font-bold text-slate-900 break-all">{{ $profile->email }}</p>
            </a>
        @endif
    </div>

    {{-- Balanced Equal-Height Main Grid --}}
    <div class="grid gap-8 lg:grid-cols-12 items-stretch">
        {{-- Left Column: Details + Opening Hours --}}
        <div class="lg:col-span-5 flex flex-col gap-6">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 sm:p-7 shadow-sm space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-4">
                    <h2 class="text-xl font-bold text-slate-900">Pharmacy Contact Details</h2>
                    <span class="rounded-xl bg-teal-50 px-3 py-1 text-xs font-bold brand-text capitalize">{{ str_replace('_', ' ', (string) $profile?->pharmacy_type) }}</span>
                </div>

                <div class="space-y-4 text-base text-slate-600">
                    <div class="flex items-start gap-3.5">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 brand-text">
                            <i data-lucide="map-pin" class="h-4 w-4"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Address</div>
                            <p class="mt-0.5 text-sm leading-relaxed text-slate-700">{{ $profile?->full_address }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 brand-text">
                            <i data-lucide="phone" class="h-4 w-4"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Phone Numbers</div>
                            <p class="mt-0.5 text-sm font-semibold text-slate-800">
                                {{ $profile?->contact_number }}
                                @if($profile?->alternate_contact_number)
                                    <span class="text-slate-400">/</span> {{ $profile->alternate_contact_number }}
                                @endif
                            </p>
                        </div>
                    </div>

                    @if($profile?->email)
                        <div class="flex items-start gap-3.5">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 brand-text">
                                <i data-lucide="mail" class="h-4 w-4"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Email</div>
                                <a href="mailto:{{ $profile->email }}" class="mt-0.5 block text-sm font-semibold text-slate-800 hover:brand-text break-all">{{ $profile->email }}</a>
                            </div>
                        </div>
                    @endif

                    @if($profile?->whatsapp_number)
                        <div class="flex items-start gap-3.5">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                <i data-lucide="message-circle" class="h-4 w-4"></i>
                            </div>
                            <div>
                                <div class="text-xs font-bold uppercase tracking-wider text-slate-400">WhatsApp</div>
                                <p class="mt-0.5 text-sm font-semibold text-slate-800">{{ $profile->whatsapp_number }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-2 border-t border-slate-100">
                    @if($profile?->contact_number)
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $profile->contact_number) }}" class="flex-1 inline-flex items-center justify-center gap-2 rounded-xl brand-bg px-5 py-3 text-sm font-semibold text-white hover:opacity-95 transition">
                            <i data-lucide="phone-call" class="h-4 w-4"></i> Call Now
                        </a>
                    @endif
                    @if($profile?->google_maps_link)
                        <a href="{{ $profile->google_maps_link }}" target="_blank" rel="noopener noreferrer" class="flex-1 inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                            <i data-lucide="navigation" class="h-4 w-4"></i> Get Directions
                        </a>
                    @endif
                </div>
            </div>

            @if($profile?->openingHours->isNotEmpty())
                @php $todayName = now()->format('l'); @endphp
                <div class="flex-1 rounded-3xl border border-slate-200 bg-white p-6 sm:p-7 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-lg font-bold text-slate-900">Opening Hours</h2>
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold brand-text">
                                <i data-lucide="clock" class="h-4 w-4"></i> Store Schedule
                            </span>
                        </div>
                        <div class="mt-4 space-y-2 text-sm">
                            @foreach($profile->openingHours as $hour)
                                @php $isToday = strcasecmp($hour->day_label, $todayName) === 0; @endphp
                                <div class="flex items-center justify-between rounded-xl px-3 py-2 {{ $isToday ? 'bg-teal-50/80 border border-teal-100' : 'border-b border-slate-100 last:border-b-0' }}">
                                    <span class="font-semibold {{ $isToday ? 'brand-text' : 'text-slate-800' }}">
                                        {{ $hour->day_label }}
                                        @if($isToday)
                                            <span class="ml-1.5 rounded-md brand-bg px-1.5 py-0.5 text-[10px] font-bold uppercase text-white">Today</span>
                                        @endif
                                    </span>
                                    <span class="{{ $isToday ? 'font-semibold text-slate-900' : 'text-slate-600' }}">
                                        @if($hour->is_closed)
                                            Closed
                                        @elseif($hour->is_24_hours)
                                            Open 24 Hours
                                        @else
                                            {{ \Carbon\Carbon::parse($hour->open_time)->format('h:i A') }} – {{ \Carbon\Carbon::parse($hour->close_time)->format('h:i A') }}
                                        @endif
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- Right Column: Enquiry Form (matches left column height cleanly) --}}
        <div class="lg:col-span-7 flex">
            <div class="w-full rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm flex flex-col justify-between space-y-6">
                <div>
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider brand-text">Quick Desk Response</span>
                            <h2 class="mt-1 text-2xl font-bold text-slate-900">Send a General Enquiry</h2>
                        </div>
                        <a href="{{ route('medicines.index') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-slate-100 px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-teal-50 hover:brand-text transition">
                            <i data-lucide="pill" class="h-3.5 w-3.5"></i> Search Stock First
                        </a>
                    </div>

                    @if($prefillMedicine || $prefillService)
                        <div class="mt-4 flex items-center gap-2.5 rounded-2xl border border-teal-200 bg-teal-50/70 px-4 py-3 text-sm font-medium text-teal-900">
                            <i data-lucide="sparkles" class="h-4 w-4 shrink-0 brand-text"></i>
                            <span>
                                @if($prefillMedicine)
                                    Enquiring about medicine: <strong>{{ $prefillMedicine->name }}</strong>
                                @elseif($prefillService)
                                    Enquiring about service: <strong>{{ $prefillService->name }}</strong>
                                @endif
                            </span>
                        </div>
                    @endif

                    <div class="mt-4 rounded-2xl border border-amber-200 bg-amber-50/70 px-4 py-3 text-xs leading-relaxed text-amber-900 flex items-start gap-2.5">
                        <i data-lucide="shield-alert" class="mt-0.5 h-4 w-4 shrink-0 text-amber-700"></i>
                        <span>Note: Please do not submit personal medical records, Aadhaar/PAN, or prescription documents through this general contact form.</span>
                    </div>

                    <form method="POST" action="{{ route('contact.store') }}" class="mt-6 space-y-5">
                        @csrf
                        <input type="hidden" name="service_id" value="{{ $prefillService?->id }}">
                        <input type="hidden" name="medicine_id" value="{{ $prefillMedicine?->id }}">

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700">Full Name *</label>
                                <div class="relative mt-1.5">
                                    <i data-lucide="user" class="pointer-events-none absolute left-3.5 top-3.5 h-4 w-4 text-slate-400"></i>
                                    <input type="text" name="full_name" value="{{ old('full_name') }}" required placeholder="Enter your full name"
                                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pl-10 pr-4 text-base focus:bg-white focus:border-teal-600 focus:outline-none">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700">Mobile Number *</label>
                                <div class="relative mt-1.5">
                                    <i data-lucide="phone" class="pointer-events-none absolute left-3.5 top-3.5 h-4 w-4 text-slate-400"></i>
                                    <input type="text" name="mobile_number" value="{{ old('mobile_number') }}" required placeholder="+91 98XXXXXXXX"
                                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pl-10 pr-4 text-base focus:bg-white focus:border-teal-600 focus:outline-none">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700">Email Address</label>
                            <div class="relative mt-1.5">
                                <i data-lucide="mail" class="pointer-events-none absolute left-3.5 top-3.5 h-4 w-4 text-slate-400"></i>
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="name@example.com (optional)"
                                       class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pl-10 pr-4 text-base focus:bg-white focus:border-teal-600 focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700">Subject *</label>
                            <div class="relative mt-1.5">
                                <i data-lucide="tag" class="pointer-events-none absolute left-3.5 top-3.5 h-4 w-4 text-slate-400"></i>
                                <input type="text" name="subject" required placeholder="e.g. Medicine stock confirmation or store timing"
                                       value="{{ old('subject', $prefillMedicine ? 'Availability enquiry: '.$prefillMedicine->name : ($prefillService ? 'Service enquiry: '.$prefillService->name : '')) }}"
                                       class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pl-10 pr-4 text-base focus:bg-white focus:border-teal-600 focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700">Message *</label>
                            <textarea name="message" rows="5" required placeholder="Write your general medicine availability or pharmacy service question..."
                                      class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-base focus:bg-white focus:border-teal-600 focus:outline-none">{{ old('message') }}</textarea>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
                            <span class="text-xs text-slate-500">Enquiries are logged directly for our pharmacy team.</span>
                            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl brand-bg px-7 py-3 text-base font-semibold text-white shadow-sm hover:opacity-95 transition">
                                <i data-lucide="send" class="h-4 w-4"></i> Submit Enquiry
                            </button>
                        </div>
                    </form>
                </div>

                <div class="grid gap-3 sm:grid-cols-3 border-t border-slate-100 pt-5 text-xs text-slate-600">
                    <div class="flex items-center gap-2.5 rounded-xl bg-slate-50 px-3.5 py-2.5">
                        <i data-lucide="check-circle-2" class="h-4 w-4 shrink-0 brand-text"></i>
                        <span class="font-medium">No Login Required</span>
                    </div>
                    <div class="flex items-center gap-2.5 rounded-xl bg-slate-50 px-3.5 py-2.5">
                        <i data-lucide="user-check" class="h-4 w-4 shrink-0 brand-text"></i>
                        <span class="font-medium">Pharmacist Desk Review</span>
                    </div>
                    <div class="flex items-center gap-2.5 rounded-xl bg-slate-50 px-3.5 py-2.5">
                        <i data-lucide="shield-check" class="h-4 w-4 shrink-0 brand-text"></i>
                        <span class="font-medium">Privacy Compliant</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Google Maps Card --}}
    @if($profile?->google_maps_embed_url)
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 sm:px-7 py-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-50 brand-text">
                        <i data-lucide="map-pinned" class="h-5 w-5"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Find Us on Google Maps</h2>
                        <p class="text-xs text-slate-500">{{ $profile->full_address }}</p>
                    </div>
                </div>
                @if($profile->google_maps_link)
                    <a href="{{ $profile->google_maps_link }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                        <i data-lucide="external-link" class="h-3.5 w-3.5"></i> Open in Maps
                    </a>
                @endif
            </div>
            <iframe src="{{ $profile->google_maps_embed_url }}" class="h-80 sm:h-96 w-full border-0" loading="lazy" allowfullscreen></iframe>
        </div>
    @endif
</section>
@endsection
