@extends('layouts.public')

@section('content')
<section class="accent-bg py-14 text-white">
    <div class="public-container">
        <p class="text-sm font-bold uppercase tracking-wider text-teal-300">Get In Touch</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold">Contact {{ $profile?->pharmacy_name }}</h1>
        <p class="mt-2 text-base text-slate-200">Reach out for general medicine availability or service enquiries.</p>
    </div>
</section>

<section class="public-container py-12">
    <x-flash-messages />

    <div class="grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-5 space-y-6">
            <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm space-y-4">
                <h2 class="text-xl font-bold text-slate-900">Pharmacy Contact Details</h2>
                <div class="space-y-3.5 text-base text-slate-600">
                    <p class="flex items-start gap-3">
                        <i data-lucide="map-pin" class="mt-1 h-5 w-5 shrink-0 brand-text"></i>
                        <span>{{ $profile?->full_address }}</span>
                    </p>
                    <p class="flex items-center gap-3">
                        <i data-lucide="phone" class="h-5 w-5 shrink-0 brand-text"></i>
                        <span>{{ $profile?->contact_number }} @if($profile?->alternate_contact_number) / {{ $profile->alternate_contact_number }} @endif</span>
                    </p>
                    @if($profile?->email)
                        <p class="flex items-center gap-3">
                            <i data-lucide="mail" class="h-5 w-5 shrink-0 brand-text"></i>
                            <span>{{ $profile->email }}</span>
                        </p>
                    @endif
                    @if($profile?->whatsapp_number)
                        <p class="flex items-center gap-3">
                            <i data-lucide="message-circle" class="h-5 w-5 shrink-0 text-emerald-600"></i>
                            <span>WhatsApp: {{ $profile->whatsapp_number }}</span>
                        </p>
                    @endif
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    @if($profile?->contact_number)
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $profile->contact_number) }}" class="inline-flex items-center gap-2 rounded-xl brand-bg px-5 py-2.5 text-sm font-semibold text-white">
                            <i data-lucide="phone-call" class="h-4 w-4"></i> Call Now
                        </a>
                    @endif
                    @if($profile?->google_maps_link)
                        <a href="{{ $profile->google_maps_link }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            <i data-lucide="navigation" class="h-4 w-4"></i> Get Directions
                        </a>
                    @endif
                </div>
            </div>

            @if($profile?->openingHours->isNotEmpty())
                <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                    <h2 class="text-lg font-bold text-slate-900">Opening Hours</h2>
                    <div class="mt-4 space-y-2.5 text-sm">
                        @foreach($profile->openingHours as $hour)
                            <div class="flex justify-between border-b border-slate-100 pb-2">
                                <span class="font-semibold text-slate-800">{{ $hour->day_label }}</span>
                                <span class="text-slate-600">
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
            @endif
        </div>

        <div class="lg:col-span-7">
            <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                <h2 class="text-xl font-bold text-slate-900">Send a General Enquiry</h2>
                <p class="mt-1.5 text-sm text-slate-500">Note: Please do not submit personal medical records, Aadhaar/PAN, or prescription documents through this general contact form.</p>

                <form method="POST" action="{{ route('contact.store') }}" class="mt-6 space-y-4">
                    @csrf
                    <input type="hidden" name="service_id" value="{{ $prefillService?->id }}">
                    <input type="hidden" name="medicine_id" value="{{ $prefillMedicine?->id }}">

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700">Full Name *</label>
                            <input type="text" name="full_name" value="{{ old('full_name') }}" required class="mt-1.5 w-full rounded-xl border border-slate-200 px-4 py-2.5 text-base focus:border-teal-600 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700">Mobile Number *</label>
                            <input type="text" name="mobile_number" value="{{ old('mobile_number') }}" required placeholder="+91 98XXXXXXXX" class="mt-1.5 w-full rounded-xl border border-slate-200 px-4 py-2.5 text-base focus:border-teal-600 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="mt-1.5 w-full rounded-xl border border-slate-200 px-4 py-2.5 text-base focus:border-teal-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Subject *</label>
                        <input type="text" name="subject" required
                               value="{{ old('subject', $prefillMedicine ? 'Availability enquiry: '.$prefillMedicine->name : ($prefillService ? 'Service enquiry: '.$prefillService->name : '')) }}"
                               class="mt-1.5 w-full rounded-xl border border-slate-200 px-4 py-2.5 text-base focus:border-teal-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Message *</label>
                        <textarea name="message" rows="4" required class="mt-1.5 w-full rounded-xl border border-slate-200 px-4 py-2.5 text-base focus:border-teal-600 focus:outline-none">{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl brand-bg px-7 py-3 text-base font-semibold text-white hover:opacity-95">
                        <i data-lucide="send" class="h-4 w-4"></i> Submit Enquiry
                    </button>
                </form>
            </div>

            @if($profile?->google_maps_embed_url)
                <div class="mt-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <iframe src="{{ $profile->google_maps_embed_url }}" class="h-80 w-full border-0" loading="lazy" allowfullscreen></iframe>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
