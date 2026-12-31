@extends('layouts.public')

@inject('media', 'App\Services\MediaStorageService')

@section('content')
@php
    $hero = $banners->first();
    $appearance = app(\App\Services\SiteDataService::class)->appearance();
    $desktopHeroImage = $hero?->desktop_image_path ?: (file_exists(public_path('uploads/samples/pharmacy-hero.jpg')) ? 'samples/pharmacy-hero.jpg' : null);
    $mobileHeroImage = $hero?->mobile_image_path ?: $desktopHeroImage;
    $cardShowcaseImage = ($galleryItems->first()?->image_path) ?: $desktopHeroImage;
@endphp

{{-- Full-Width Hero Banner + Instant Medicine Search --}}
@if($appearance['show_hero_section'])
<section class="relative overflow-hidden accent-bg text-white">
    <div class="absolute inset-0">
        @if($mobileHeroImage)
            <img src="{{ $media->publicUrl($mobileHeroImage) }}" alt="{{ $hero?->title ?: $profile?->pharmacy_name }}" class="h-full w-full object-cover object-center opacity-50 sm:hidden">
        @endif
        @if($desktopHeroImage)
            <img src="{{ $media->publicUrl($desktopHeroImage) }}" alt="{{ $hero?->title ?: $profile?->pharmacy_name }}" class="hidden h-full w-full object-cover object-center opacity-55 sm:block">
        @endif
        <div class="absolute inset-0 bg-gradient-to-b from-slate-950/90 via-slate-950/75 to-teal-950/75 lg:bg-gradient-to-r lg:from-slate-950/92 lg:via-slate-900/78 lg:to-teal-950/45"></div>
    </div>

    <div class="relative public-container py-8 sm:py-16 lg:py-22">
        <div class="grid gap-7 sm:gap-10 lg:gap-12 lg:grid-cols-12 lg:items-center">
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-2 rounded-full bg-teal-500/25 border border-teal-300/40 px-3 sm:px-4 py-1.5 text-[11px] sm:text-sm font-semibold leading-snug text-teal-100 backdrop-blur-xs">
                    <i data-lucide="shield-check" class="h-3.5 w-3.5 sm:h-4 sm:w-4 shrink-0 text-teal-300"></i>
                    <span>{{ $hero?->badge_text ?: 'Licensed Pharmacy • Registered Pharmacist Supervision' }}</span>
                </span>

                <h1 class="mt-4 sm:mt-5 text-[1.75rem] leading-[1.15] font-extrabold tracking-tight text-white sm:text-5xl lg:text-[3.35rem]">
                    {{ $hero?->title ?: 'Your Trusted Pharmacy for Quality Healthcare' }}
                </h1>
                <p class="mt-3 sm:mt-5 max-w-2xl text-[15px] leading-relaxed text-slate-200 sm:text-lg lg:text-xl">
                    {{ $hero?->subtitle ?: 'Explore medicine availability, registered pharmacist information and transparent pharmacy services.' }}
                </p>

                {{-- Medicine Search Bar --}}
                <form action="{{ route('medicines.index') }}" method="GET" class="mt-5 sm:mt-8 flex flex-col gap-2 rounded-2xl bg-white p-2 sm:p-2.5 shadow-2xl sm:flex-row">
                    <div class="relative flex-1">
                        <i data-lucide="search" class="pointer-events-none absolute left-3.5 sm:left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400"></i>
                        <input type="text" name="search" placeholder="Search medicine, generic salt, or brand..."
                               class="w-full rounded-xl border-0 bg-transparent py-3 sm:py-3.5 pl-11 sm:pl-12 pr-3 sm:pr-4 text-sm sm:text-base text-slate-900 placeholder:text-slate-400 focus:outline-none">
                    </div>
                    <button type="submit" class="inline-flex w-full sm:w-auto items-center justify-center gap-2 rounded-xl brand-bg px-6 py-3 sm:py-3.5 text-sm sm:text-base font-semibold text-white shadow-sm hover:opacity-95 transition">
                        <i data-lucide="search" class="h-4 w-4 sm:h-5 sm:w-5"></i>
                        <span>Search Availability</span>
                    </button>
                </form>

                {{-- Quick Status & Mobile Action Links --}}
                <div class="mt-4 sm:mt-7 flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-3 sm:gap-5 text-xs sm:text-sm text-teal-100">
                    @if($profile?->last_inventory_updated_at)
                        <span class="inline-flex items-center gap-2 self-start rounded-xl border border-white/15 bg-white/10 px-3.5 py-2 backdrop-blur-xs">
                            <i data-lucide="refresh-cw" class="h-3.5 w-3.5 sm:h-4 sm:w-4 shrink-0 text-teal-300"></i>
                            <span>Updated: <strong class="text-white">{{ $profile->last_inventory_updated_at->format('d M Y, h:i A') }}</strong></span>
                        </span>
                    @endif
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                        <a href="{{ route('drug-licence') }}" class="inline-flex items-center gap-1.5 font-semibold text-white hover:text-teal-200 transition">
                            <i data-lucide="file-badge" class="h-4 w-4 shrink-0 text-teal-300"></i>
                            <span>View Drug Licences &rarr;</span>
                        </a>
                        @if($appearance['show_price_transparency_link'])
                            <a href="{{ route('prices.index') }}" class="inline-flex items-center gap-1.5 font-semibold text-teal-200 hover:text-white transition">
                                <i data-lucide="indian-rupee" class="h-4 w-4 shrink-0 text-teal-300"></i>
                                <span>Price List</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Visual Pharmacy Showcase + Trust Highlights Card --}}
            <div class="lg:col-span-5">
                <div class="overflow-hidden rounded-3xl border border-white/20 bg-slate-950/60 backdrop-blur-md shadow-2xl">
                    {{-- Framed Pharmacy Interior Photo Header --}}
                    <div class="relative h-36 sm:h-44 w-full overflow-hidden bg-slate-900">
                        @if($cardShowcaseImage)
                            <img src="{{ $media->publicUrl($cardShowcaseImage) }}" alt="{{ $profile?->pharmacy_name }}" class="h-full w-full object-cover object-center">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/75 to-slate-950/15"></div>
                        <div class="absolute top-3.5 left-4 right-4 flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-600/95 px-3 py-1 text-[11px] font-bold text-white shadow-sm">
                                <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                Verified Disclosures
                            </span>
                            @if($profile?->establishment_year)
                                <span class="rounded-full bg-slate-950/75 border border-white/25 px-3 py-1 text-[11px] font-semibold text-teal-200 backdrop-blur-xs">
                                    Est. {{ $profile->establishment_year }}
                                </span>
                            @endif
                        </div>
                        <div class="absolute bottom-3 left-4 right-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-teal-300 drop-shadow-xs">Regulatory Transparency</p>
                            <h2 class="text-base sm:text-xl font-bold text-white leading-snug drop-shadow-xs">{{ $profile?->pharmacy_name }}</h2>
                        </div>
                    </div>

                    <div class="p-4 sm:p-6 space-y-3">
                        @if($licences->isNotEmpty())
                            <div class="rounded-2xl border border-white/10 bg-white/10 px-4 py-3">
                                <div class="text-[11px] font-bold uppercase tracking-wider text-teal-200">Primary Drug Licence</div>
                                <div class="mt-0.5 text-sm sm:text-base font-bold text-white break-words">{{ $licences->first()->licence_number }}</div>
                            </div>
                        @endif

                        @if($pharmacists->isNotEmpty())
                            @php $leadPharmacist = $pharmacists->first(); @endphp
                            <div class="flex items-center gap-3.5 rounded-2xl border border-white/10 bg-white/10 px-4 py-3">
                                @if($leadPharmacist->photo_path)
                                    <img src="{{ $media->publicUrl($leadPharmacist->photo_path) }}" alt="{{ $leadPharmacist->full_name }}"
                                         class="h-12 w-12 shrink-0 rounded-xl object-cover border border-white/25 bg-white">
                                @else
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-teal-500/25 text-teal-200">
                                        <i data-lucide="user-round-check" class="h-6 w-6"></i>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-teal-200">Lead Registered Pharmacist</div>
                                    <div class="text-sm sm:text-base font-bold text-white truncate">{{ $leadPharmacist->full_name }}</div>
                                    <div class="text-xs font-medium text-teal-200">Reg: {{ $leadPharmacist->registration_number }}</div>
                                </div>
                            </div>
                        @endif

                        @if($profile?->city)
                            <div class="flex items-center justify-between gap-3 rounded-2xl border border-white/10 bg-white/5 px-4 py-2.5 text-xs sm:text-sm">
                                <span class="inline-flex items-center gap-1.5 text-slate-300">
                                    <i data-lucide="map-pin" class="h-4 w-4 shrink-0 text-teal-300"></i>
                                    Location
                                </span>
                                <span class="font-semibold text-white text-right">{{ $profile->city }}, {{ $profile->state }}</span>
                            </div>
                        @endif

                        <div class="grid grid-cols-2 gap-2.5 pt-1">
                            <a href="{{ route('medicines.index') }}" class="flex items-center justify-center gap-1.5 sm:gap-2 rounded-xl bg-white px-3 sm:px-4 py-2.5 sm:py-3 text-xs sm:text-sm font-bold accent-text hover:bg-slate-100 transition shadow-sm">
                                <i data-lucide="pill" class="h-4 w-4 shrink-0 brand-text"></i>
                                <span>Medicine Stock</span>
                            </a>
                            <a href="{{ route('pharmacists') }}" class="flex items-center justify-center gap-1.5 sm:gap-2 rounded-xl border border-white/25 bg-white/10 px-3 sm:px-4 py-2.5 sm:py-3 text-xs sm:text-sm font-semibold text-white hover:bg-white/20 transition">
                                <i data-lucide="user-check" class="h-4 w-4 shrink-0 text-teal-300"></i>
                                <span>Pharmacists</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- Pharmacy Intro + Drug Licence & Opening Hours --}}
<section class="public-container py-10 sm:py-14">
    <div class="grid gap-6 sm:gap-8 lg:grid-cols-3">
        <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm hover:shadow-md transition">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-50 brand-text">
                <i data-lucide="building-2" class="h-6 w-6"></i>
            </div>
            <h2 class="mt-5 text-xl font-bold text-slate-900">About Our Pharmacy</h2>
            <p class="mt-2.5 text-base leading-relaxed text-slate-600">{{ $profile?->short_intro }}</p>
            <a href="{{ route('about') }}" class="mt-5 inline-flex items-center gap-1.5 text-base font-semibold brand-text hover:underline">
                Read More <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm hover:shadow-md transition">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-50 brand-text">
                <i data-lucide="file-badge" class="h-6 w-6"></i>
            </div>
            <h2 class="mt-5 text-xl font-bold text-slate-900">Drug Licence Disclosures</h2>
            <div class="mt-3.5 space-y-2.5">
                @forelse($licences as $licence)
                    <div class="rounded-xl bg-slate-50 px-4 py-2.5 text-sm border border-slate-100">
                        <div class="font-bold text-slate-900">{{ $licence->licence_type }}</div>
                        <div class="text-slate-600">No: {{ $licence->licence_number }}</div>
                    </div>
                @empty
                    <p class="text-base text-slate-500">Drug licence information available on disclosure page.</p>
                @endforelse
            </div>
            <a href="{{ route('drug-licence') }}" class="mt-5 inline-flex items-center gap-1.5 text-base font-semibold brand-text hover:underline">
                View All Licences <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm hover:shadow-md transition">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-50 brand-text">
                <i data-lucide="clock" class="h-6 w-6"></i>
            </div>
            <h2 class="mt-5 text-xl font-bold text-slate-900">Pharmacy Opening Hours</h2>
            <div class="mt-3.5 space-y-2 text-sm">
                @if($profile && $profile->openingHours->isNotEmpty())
                    @foreach($profile->openingHours->take(5) as $hour)
                        <div class="flex justify-between border-b border-slate-100 pb-1.5 text-slate-600">
                            <span class="font-semibold text-slate-800">{{ $hour->day_label }}</span>
                            <span>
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
                @endif
            </div>
            <a href="{{ route('contact') }}" class="mt-5 inline-flex items-center gap-1.5 text-base font-semibold brand-text hover:underline">
                Full Schedule & Directions <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
        </div>
    </div>
</section>

{{-- Featured Medicine Categories --}}
@if($appearance['show_categories_section'] && $featuredCategories->isNotEmpty())
<section class="bg-white border-y border-slate-200/80 py-16">
    <div class="public-container">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-bold uppercase tracking-wider brand-text">Browse by Category</p>
                <h2 class="mt-1 text-3xl font-extrabold text-slate-900">Featured Medicine Categories</h2>
            </div>
            <a href="{{ route('medicines.index') }}" class="text-base font-semibold brand-text hover:underline">View All Medicines &rarr;</a>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-6">
            @foreach($featuredCategories as $cat)
                <a href="{{ route('medicines.index', ['category' => $cat->id]) }}"
                   class="group rounded-2xl border border-slate-200 bg-slate-50/70 p-6 text-center transition hover:border-teal-300 hover:bg-teal-50/50 hover:shadow-lg">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-white shadow-sm brand-text overflow-hidden group-hover:scale-105 transition">
                        @if($cat->image_path)
                            <img src="{{ $media->publicUrl($cat->image_path) }}" alt="{{ $cat->name }}" class="h-full w-full object-cover">
                        @else
                            <i data-lucide="{{ $cat->icon ?: 'pill' }}" class="h-7 w-7"></i>
                        @endif
                    </div>
                    <h3 class="mt-4 text-base font-bold text-slate-900">{{ $cat->name }}</h3>
                    <p class="mt-1 text-sm text-slate-500">{{ $cat->medicines_count }} Items</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Medicine Availability Highlights with Medication Photos --}}
<section class="public-container py-16">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-bold uppercase tracking-wider brand-text">Live Inventory Directory</p>
            <h2 class="mt-1 text-3xl font-extrabold text-slate-900">Medicine Availability Highlights</h2>
        </div>
        <div class="flex items-center gap-3">
            @if($appearance['show_price_transparency_link'])
                <a href="{{ route('prices.index') }}" class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Price Transparency List</a>
            @endif
            <a href="{{ route('medicines.index') }}" class="rounded-xl brand-bg px-5 py-2.5 text-sm font-semibold text-white hover:opacity-95 shadow-sm">Browse Full Stock</a>
        </div>
    </div>

    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($featuredMedicines as $med)
            <div class="group flex flex-col justify-between overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm hover:shadow-xl transition">
                <div>
                    <a href="{{ route('medicines.show', $med->slug) }}" class="relative block h-48 w-full overflow-hidden bg-slate-100">
                        @if($med->image_path)
                            <img src="{{ $media->publicUrl($med->image_path) }}" alt="{{ $med->name }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-300" loading="lazy">
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-teal-50/70 brand-text">
                                <i data-lucide="pill" class="h-12 w-12"></i>
                            </div>
                        @endif
                        <div class="absolute top-3 left-3">
                            <span class="rounded-lg bg-white/95 backdrop-blur-xs px-2.5 py-1 text-xs font-semibold text-slate-700 shadow-xs">{{ $med->category?->name }}</span>
                        </div>
                        <div class="absolute top-3 right-3">
                            <x-status-badge :status="$med->stock?->stock_status ?? 'out_of_stock'" />
                        </div>
                    </a>

                    <div class="p-5">
                        <h3 class="text-lg font-bold text-slate-900">
                            <a href="{{ route('medicines.show', $med->slug) }}" class="hover:brand-text transition">{{ $med->name }}</a>
                        </h3>
                        <p class="mt-1 text-sm font-semibold text-teal-700">{{ $med->generic_name }} • {{ $med->strength }}</p>
                        <p class="mt-2 text-sm text-slate-600">{{ $med->manufacturer?->name }}</p>
                        <p class="mt-1 text-sm text-slate-500">Pack: {{ $med->packaging_unit }}</p>
                    </div>
                </div>

                <div class="mx-5 mb-5 flex items-center justify-between border-t border-slate-100 pt-4">
                    @if($med->show_mrp_publicly && $med->price)
                        <div>
                            <span class="block text-xs uppercase text-slate-400 font-semibold">MRP</span>
                            <div class="text-lg font-extrabold text-slate-900">₹{{ number_format((float) $med->price->mrp, 2) }}</div>
                        </div>
                    @endif
                    <a href="{{ route('medicines.show', $med->slug) }}" class="inline-flex items-center gap-1 rounded-xl bg-teal-50 px-3.5 py-2 text-sm font-semibold brand-text hover:bg-teal-100 transition">
                        Details &rarr;
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- Registered Pharmacists --}}
@if($pharmacists->isNotEmpty())
<section class="bg-white border-y border-slate-200/80 py-16">
    <div class="public-container">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-bold uppercase tracking-wider brand-text">Qualified Supervision</p>
                <h2 class="mt-1 text-3xl font-extrabold text-slate-900">Registered Pharmacists</h2>
            </div>
            <a href="{{ route('pharmacists') }}" class="text-base font-semibold brand-text hover:underline">All Pharmacist Profiles &rarr;</a>
        </div>

        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($pharmacists as $pharmacist)
                <div class="rounded-3xl border border-slate-200 bg-slate-50/70 p-6 text-center shadow-xs hover:shadow-md transition">
                    <img src="{{ $media->publicUrl($pharmacist->photo_path) ?? '' }}" alt="{{ $pharmacist->full_name }}"
                         class="mx-auto h-28 w-28 rounded-2xl object-cover border border-slate-200 bg-white shadow-xs">
                    <h3 class="mt-4 text-lg font-bold text-slate-900">{{ $pharmacist->full_name }}</h3>
                    <p class="text-sm font-semibold brand-text">{{ $pharmacist->designation }}</p>
                    <p class="mt-1 text-sm text-slate-600">{{ $pharmacist->qualification }}</p>
                    <div class="mt-4 rounded-xl bg-white px-4 py-3 text-sm border border-slate-200">
                        <div class="font-bold text-slate-800">Reg: {{ $pharmacist->registration_number }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">{{ $pharmacist->pharmacy_council_name }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Pharmacy Services & Why Choose Us --}}
@if($appearance['show_services_section'] && $services->isNotEmpty())
<section class="public-container py-16">
    <div class="text-center max-w-3xl mx-auto">
        <p class="text-sm font-bold uppercase tracking-wider brand-text">Care & Support</p>
        <h2 class="mt-1 text-3xl font-extrabold text-slate-900">Pharmacy Services</h2>
    </div>
    <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($services as $service)
            <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm hover:shadow-md transition">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-50 brand-text">
                    <i data-lucide="{{ $service->icon ?: 'stethoscope' }}" class="h-6 w-6"></i>
                </div>
                <h3 class="mt-5 text-lg font-bold text-slate-900">{{ $service->name }}</h3>
                <p class="mt-2 text-base leading-relaxed text-slate-600">{{ $service->short_description }}</p>
            </div>
        @endforeach
    </div>
</section>
@endif

@if($appearance['show_why_choose_us'])
<section class="accent-bg py-16 text-white">
    <div class="public-container">
        <div class="text-center max-w-3xl mx-auto">
            <p class="text-sm font-bold uppercase tracking-wider text-teal-300">Our Commitment</p>
            <h2 class="mt-1 text-3xl font-extrabold">Why Choose {{ $profile?->pharmacy_name }}</h2>
        </div>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-3xl border border-white/15 bg-white/10 p-6">
                <i data-lucide="shield-check" class="h-8 w-8 text-teal-300"></i>
                <h3 class="mt-4 text-lg font-bold">Licensed & Transparent</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-200">Publicly verifiable Form 20 / Form 21 drug licence details and premises disclosures.</p>
            </div>
            <div class="rounded-3xl border border-white/15 bg-white/10 p-6">
                <i data-lucide="user-round-check" class="h-8 w-8 text-teal-300"></i>
                <h3 class="mt-4 text-lg font-bold">Registered Pharmacists</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-200">Qualified State Pharmacy Council registered pharmacists oversee every dispensing step.</p>
            </div>
            <div class="rounded-3xl border border-white/15 bg-white/10 p-6">
                <i data-lucide="thermometer-snowflake" class="h-8 w-8 text-teal-300"></i>
                <h3 class="mt-4 text-lg font-bold">Proper Storage</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-200">Monitored ambient and 2°C–8°C cold-chain storage for sensitive medications.</p>
            </div>
            <div class="rounded-3xl border border-white/15 bg-white/10 p-6">
                <i data-lucide="indian-rupee" class="h-8 w-8 text-teal-300"></i>
                <h3 class="mt-4 text-lg font-bold">Clear Pricing & Stock</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-200">Searchable stock directory with regularly verified inventory and transparent MRP/PTC.</p>
            </div>
        </div>
    </div>
</section>
@endif

{{-- Gallery Preview & FAQs & Maps --}}
@if($appearance['show_gallery_section'] && $galleryItems->isNotEmpty())
<section class="public-container py-16">
    <div class="flex items-end justify-between gap-4">
        <div>
            <p class="text-sm font-bold uppercase tracking-wider brand-text">Inside Our Pharmacy</p>
            <h2 class="mt-1 text-3xl font-extrabold text-slate-900">Pharmacy Gallery</h2>
        </div>
        <a href="{{ route('gallery') }}" class="text-base font-semibold brand-text hover:underline">View Full Gallery &rarr;</a>
    </div>
    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($galleryItems->take(3) as $item)
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm hover:shadow-lg transition">
                <img src="{{ $media->publicUrl($item->image_path) }}" alt="{{ $item->alt_text ?: $item->title }}" class="h-64 w-full object-cover" loading="lazy">
                <div class="p-5">
                    <span class="text-xs font-bold uppercase tracking-wider brand-text">{{ $item->category?->name }}</span>
                    <h3 class="mt-1 text-lg font-bold text-slate-900">{{ $item->title }}</h3>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

@if($appearance['show_faq_section'] && $faqs->isNotEmpty())
<section class="bg-white border-t border-slate-200 py-16">
    <div class="public-container max-w-5xl">
        <div class="text-center">
            <p class="text-sm font-bold uppercase tracking-wider brand-text">Helpful Answers</p>
            <h2 class="mt-1 text-3xl font-extrabold text-slate-900">Frequently Asked Questions</h2>
        </div>
        <div class="mt-8 space-y-3.5">
            @foreach($faqs as $faq)
                <div x-data="{ open: false }" class="rounded-2xl border border-slate-200 bg-slate-50/70">
                    <button type="button" @click="open = !open" class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left text-base font-semibold text-slate-900">
                        <span>{{ $faq->question }}</span>
                        <i data-lucide="chevron-down" class="h-5 w-5 shrink-0 transition" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-cloak class="border-t border-slate-200 px-6 py-5 text-base leading-relaxed text-slate-600">
                        {{ $faq->answer }}
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-7 text-center">
            <a href="{{ route('faqs') }}" class="text-base font-semibold brand-text hover:underline">View All FAQs &rarr;</a>
        </div>
    </div>
</section>
@endif

@if($profile?->google_maps_embed_url)
<section class="public-container pt-12">
    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-md grid lg:grid-cols-12">
        <div class="p-8 sm:p-10 lg:col-span-5 flex flex-col justify-between">
            <div>
                <p class="text-sm font-bold uppercase tracking-wider brand-text">Visit Us</p>
                <h2 class="mt-1 text-3xl font-extrabold text-slate-900">Location & Contact</h2>
                <p class="mt-4 text-base text-slate-600 leading-relaxed">{{ $profile->full_address }}</p>
                <div class="mt-5 space-y-2.5 text-base">
                    <p><strong>Phone:</strong> {{ $profile->contact_number }}</p>
                    @if($profile->email)<p><strong>Email:</strong> {{ $profile->email }}</p>@endif
                </div>
            </div>
            <div class="mt-7 flex flex-wrap gap-3">
                @if($profile->google_maps_link)
                    <a href="{{ $profile->google_maps_link }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl brand-bg px-5 py-3 text-sm font-semibold text-white hover:opacity-95">
                        <i data-lucide="navigation" class="h-4 w-4"></i> Get Directions
                    </a>
                @endif
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Contact Form
                </a>
            </div>
        </div>
        <div class="lg:col-span-7 min-h-[340px] bg-slate-100">
            <iframe src="{{ $profile->google_maps_embed_url }}" class="h-full w-full min-h-[340px] border-0" loading="lazy" allowfullscreen></iframe>
        </div>
    </div>
</section>
@endif
@endsection
