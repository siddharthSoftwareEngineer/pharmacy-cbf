@extends('layouts.public')
@inject('media', 'App\Services\MediaStorageService')

@section('content')
<section class="accent-bg py-14 sm:py-16 text-white">
    <div class="public-container">
        <div class="grid gap-8 lg:grid-cols-12 lg:items-center">
            <div class="lg:col-span-8">
                <p class="text-sm font-bold uppercase tracking-wider text-teal-300">About Our Pharmacy</p>
                <h1 class="mt-2 text-3xl sm:text-5xl font-extrabold leading-tight">{{ $profile?->pharmacy_name }}</h1>
                <p class="mt-4 max-w-3xl text-base sm:text-lg leading-relaxed text-slate-200">{{ $profile?->short_intro }}</p>

                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('medicines.index') }}" class="inline-flex items-center gap-2 rounded-xl brand-bg px-5 py-3 text-sm font-semibold text-white shadow-sm hover:opacity-95 transition">
                        <i data-lucide="pill" class="h-4 w-4"></i>
                        Check Medicine Stock
                    </a>
                    <a href="{{ route('drug-licence') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-semibold text-white hover:bg-white/20 transition">
                        <i data-lucide="file-badge" class="h-4 w-4 text-teal-300"></i>
                        Drug Licence Disclosures
                    </a>
                </div>
            </div>

            <div class="lg:col-span-4 grid grid-cols-2 gap-3.5">
                @if($profile?->establishment_year)
                    <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-xs">
                        <p class="text-xs font-semibold uppercase tracking-wider text-teal-300">Established</p>
                        <p class="mt-1 text-2xl font-extrabold text-white">{{ $profile->establishment_year }}</p>
                    </div>
                @endif
                <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-xs">
                    <p class="text-xs font-semibold uppercase tracking-wider text-teal-300">Pharmacists</p>
                    <p class="mt-1 text-2xl font-extrabold text-white">{{ $pharmacists->count() }}</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-xs">
                    <p class="text-xs font-semibold uppercase tracking-wider text-teal-300">Drug Licences</p>
                    <p class="mt-1 text-2xl font-extrabold text-white">{{ $licences->count() }}</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-xs">
                    <p class="text-xs font-semibold uppercase tracking-wider text-teal-300">Pharmacy Type</p>
                    <p class="mt-1 text-lg font-bold capitalize text-white">{{ str_replace('_', ' ', (string) $profile?->pharmacy_type) }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="public-container py-10 sm:py-12 space-y-10 sm:space-y-12">
    {{-- Row 1: Balanced Overview + Business & Drug Licence Summary (equal-height columns) --}}
    <div class="grid gap-8 lg:grid-cols-12 items-stretch">
        <div class="lg:col-span-7 flex">
            <div class="flex w-full flex-col justify-between rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm space-y-6">
                <div class="space-y-5">
                    <h2 class="text-2xl font-bold text-slate-900">Pharmacy Overview</h2>
                    <div class="prose max-w-none text-base leading-relaxed text-slate-600 whitespace-pre-line">{{ $profile?->description }}</div>

                    @if($profile?->mission || $profile?->vision)
                        <div class="grid gap-5 pt-2 sm:grid-cols-2">
                            @if($profile->mission)
                                <div class="rounded-2xl bg-teal-50/70 p-5 border border-teal-100">
                                    <h3 class="flex items-center gap-2 text-base font-bold text-teal-900">
                                        <i data-lucide="target" class="h-5 w-5 brand-text"></i>
                                        Our Mission
                                    </h3>
                                    <p class="mt-2 text-sm leading-relaxed text-slate-700">{{ $profile->mission }}</p>
                                </div>
                            @endif
                            @if($profile->vision)
                                <div class="rounded-2xl bg-slate-50 p-5 border border-slate-200">
                                    <h3 class="flex items-center gap-2 text-base font-bold text-slate-900">
                                        <i data-lucide="compass" class="h-5 w-5 brand-text"></i>
                                        Our Vision
                                    </h3>
                                    <p class="mt-2 text-sm leading-relaxed text-slate-700">{{ $profile->vision }}</p>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                @if(!empty($profile?->achievements))
                    <div class="border-t border-slate-100 pt-6">
                        <h3 class="text-lg font-bold text-slate-900">Quality Standards & Key Highlights</h3>
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            @foreach($profile->achievements as $achievement)
                                <div class="flex items-start gap-3 rounded-2xl bg-teal-50/50 px-4 py-3 text-sm font-medium text-slate-800 border border-teal-100">
                                    <i data-lucide="award" class="mt-0.5 h-5 w-5 shrink-0 brand-text"></i>
                                    <span>{{ $achievement }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="lg:col-span-5 flex flex-col gap-6">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 sm:p-7 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Registered Business Information</h2>
                <dl class="mt-4 space-y-3.5 text-base">
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Registered Business Name</dt>
                        <dd class="font-semibold text-slate-900">{{ $profile?->registered_business_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Licence Holder Name</dt>
                        <dd class="font-semibold text-slate-900">{{ $profile?->licence_holder_name }}</dd>
                    </div>
                    @if($profile?->establishment_year)
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Established</dt>
                            <dd class="font-semibold text-slate-900">{{ $profile->establishment_year }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Pharmacy Type</dt>
                        <dd class="font-semibold text-slate-900 capitalize">{{ str_replace('_', ' ', (string) $profile?->pharmacy_type) }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Complete Address</dt>
                        <dd class="text-sm leading-relaxed text-slate-700">{{ $profile?->full_address }}</dd>
                    </div>
                </dl>
            </div>

            @if($licences->isNotEmpty())
                <div class="flex-1 rounded-3xl border border-teal-200 bg-teal-50/40 p-6 sm:p-7 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-lg font-bold text-slate-900">Drug Licence Summary</h2>
                            <a href="{{ route('drug-licence') }}" class="text-sm font-semibold brand-text hover:underline">View All &rarr;</a>
                        </div>
                        <div class="mt-4 space-y-3">
                            @foreach($licences->take(3) as $licence)
                                <div class="rounded-2xl border border-teal-100 bg-white p-4">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-xs font-bold uppercase tracking-wider brand-text">{{ $licence->form_code ?: 'Licensed' }}</span>
                                        @if($licence->valid_until)
                                            <span class="text-xs text-slate-500">Valid till {{ $licence->valid_until->format('d M Y') }}</span>
                                        @endif
                                    </div>
                                    <div class="mt-1 font-bold text-slate-900 break-words">{{ $licence->licence_number }}</div>
                                    <div class="mt-0.5 text-xs text-slate-600">{{ $licence->licence_type }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Row 2: Balanced Opening Hours + Facilities & Infrastructure --}}
    @if(($profile?->openingHours?->isNotEmpty() ?? false) || !empty($profile?->facilities))
        <div class="grid gap-8 lg:grid-cols-12 items-stretch">
            @if($profile?->openingHours?->isNotEmpty())
                @php $todayName = now()->format('l'); @endphp
                <div class="lg:col-span-5 flex">
                    <div class="w-full rounded-3xl border border-slate-200 bg-white p-6 sm:p-7 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <h2 class="text-xl font-bold text-slate-900">Opening Hours</h2>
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
                </div>
            @endif

            @if(!empty($profile?->facilities))
                <div class="{{ ($profile?->openingHours?->isNotEmpty() ?? false) ? 'lg:col-span-7' : 'lg:col-span-12' }} flex">
                    <div class="w-full rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm flex flex-col justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider brand-text">Store Environment</p>
                            <h2 class="mt-1 text-2xl font-bold text-slate-900">Pharmacy Facilities & Infrastructure</h2>
                            <p class="mt-1.5 text-sm text-slate-600">Equipped for safe medicine storage, cold-chain integrity, and accessible patient support.</p>
                            <div class="mt-5 grid gap-3.5 sm:grid-cols-2">
                                @foreach($profile->facilities as $facility)
                                    <div class="flex items-center gap-3 rounded-2xl bg-slate-50 px-4 py-3.5 text-sm sm:text-base font-medium text-slate-800 border border-slate-100">
                                        <i data-lucide="check-circle-2" class="h-5 w-5 shrink-0 brand-text"></i>
                                        <span>{{ $facility }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-teal-50/60 border border-teal-100 px-5 py-3.5 text-sm">
                            <span class="font-medium text-slate-700">Looking for a specific medication or healthcare product?</span>
                            <a href="{{ route('medicines.index') }}" class="font-bold brand-text hover:underline">Browse Live Stock &rarr;</a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    @endif

    {{-- Registered Pharmacists & Clinical Supervision Profiles --}}
    @if($pharmacists->isNotEmpty())
        <div class="rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-sm font-bold uppercase tracking-wider brand-text">Qualified Healthcare Supervision</p>
                    <h2 class="mt-1 text-2xl sm:text-3xl font-bold text-slate-900">Our Registered Pharmacists & Team</h2>
                    <p class="mt-1.5 text-base text-slate-600">
                        Verified State Pharmacy Council professionals overseeing dispensing accuracy and patient medicine guidance.
                    </p>
                </div>
                <a href="{{ route('pharmacists') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-teal-50 px-4 py-2.5 text-sm font-semibold brand-text hover:bg-teal-100 transition">
                    Full Pharmacist Directory &rarr;
                </a>
            </div>

            <div @class([
                'mt-7 grid gap-6',
                'grid-cols-1 max-w-2xl' => $pharmacists->count() === 1,
                'grid-cols-1 md:grid-cols-2' => $pharmacists->count() === 2,
                'grid-cols-1 md:grid-cols-2 xl:grid-cols-3' => $pharmacists->count() >= 3,
            ])>
                @foreach($pharmacists as $pharmacist)
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-6 hover:border-teal-200 hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                                @if($pharmacist->photo_path)
                                    <img src="{{ $media->publicUrl($pharmacist->photo_path) }}" alt="{{ $pharmacist->full_name }}"
                                         class="h-20 w-20 shrink-0 rounded-2xl object-cover border border-slate-200 bg-white">
                                @else
                                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-teal-100 brand-text">
                                        <i data-lucide="user-round-check" class="h-9 w-9"></i>
                                    </div>
                                @endif
                                <div>
                                    <h3 class="text-lg font-bold text-slate-900">{{ $pharmacist->full_name }}</h3>
                                    <p class="text-sm font-semibold brand-text">{{ $pharmacist->designation }}</p>
                                    <p class="mt-0.5 text-sm text-slate-600">{{ $pharmacist->qualification }}</p>
                                </div>
                            </div>

                            <dl class="mt-5 space-y-2.5 border-t border-slate-200/80 pt-4 text-sm">
                                <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-2">
                                    <dt class="text-slate-500">Registration No.</dt>
                                    <dd class="font-bold text-slate-900">{{ $pharmacist->registration_number }}</dd>
                                </div>
                                <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-2">
                                    <dt class="text-slate-500 shrink-0">Council</dt>
                                    <dd class="sm:text-right text-slate-800">{{ $pharmacist->pharmacy_council_name }}</dd>
                                </div>
                                <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-2">
                                    <dt class="text-slate-500">Experience</dt>
                                    <dd class="font-semibold text-slate-800">{{ $pharmacist->experience_years }} Years</dd>
                                </div>
                                @if($pharmacist->availability_schedule)
                                    <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-2">
                                        <dt class="text-slate-500 shrink-0">Availability</dt>
                                        <dd class="sm:text-right text-slate-800">{{ $pharmacist->availability_schedule }}</dd>
                                    </div>
                                @endif
                            </dl>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Pharmacy Services --}}
    @if($services->isNotEmpty())
        <div>
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-sm font-bold uppercase tracking-wider brand-text">What We Offer</p>
                    <h2 class="mt-1 text-2xl sm:text-3xl font-bold text-slate-900">Our Pharmacy Services</h2>
                </div>
                <a href="{{ route('services') }}" class="text-sm font-semibold brand-text hover:underline">Explore All Services &rarr;</a>
            </div>

            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($services->take(6) as $service)
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm hover:shadow-md transition">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-50 brand-text">
                            <i data-lucide="{{ $service->icon ?: 'stethoscope' }}" class="h-6 w-6"></i>
                        </div>
                        <h3 class="mt-4 text-lg font-bold text-slate-900">{{ $service->name }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $service->short_description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Pharmacy Photographs --}}
    @if($galleryItems->isNotEmpty())
        <div>
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-sm font-bold uppercase tracking-wider brand-text">Inside Our Pharmacy</p>
                    <h2 class="mt-1 text-2xl sm:text-3xl font-bold text-slate-900">Pharmacy Photographs</h2>
                </div>
                <a href="{{ route('gallery') }}" class="text-sm font-semibold brand-text hover:underline">View Full Gallery &rarr;</a>
            </div>

            <div @class([
                'mt-6 grid gap-5',
                'grid-cols-1 md:grid-cols-2' => $galleryItems->count() <= 2,
                'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3' => $galleryItems->count() >= 3,
            ])>
                @foreach($galleryItems as $item)
                    <div class="group overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm hover:shadow-md transition">
                        <div class="h-52 overflow-hidden bg-slate-100">
                            <img src="{{ $media->publicUrl($item->image_path) ?? '' }}" alt="{{ $item->title }}"
                                 class="h-full w-full object-cover group-hover:scale-105 transition duration-300" loading="lazy">
                        </div>
                        <div class="p-4">
                            @if($item->category)
                                <span class="text-xs font-bold uppercase tracking-wider brand-text">{{ $item->category->name }}</span>
                            @endif
                            <h3 class="mt-0.5 text-base font-bold text-slate-900">{{ $item->title }}</h3>
                            @if($item->caption)
                                <p class="mt-1 text-sm text-slate-600">{{ $item->caption }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Visit or Contact Us CTA --}}
    <div class="accent-bg rounded-3xl p-7 sm:p-10 text-white shadow-lg">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-2xl font-bold">Need Medicine Availability or Pharmacy Information?</h2>
                <p class="mt-2 max-w-2xl text-base text-slate-200">
                    Visit us at {{ $profile?->full_address }} or reach our pharmacy counter directly.
                </p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                @if($profile?->contact_number)
                    <a href="tel:{{ preg_replace('/[^+\d]/', '', $profile->contact_number) }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold accent-text hover:bg-slate-100 transition">
                        <i data-lucide="phone-call" class="h-4 w-4 brand-text"></i>
                        Call Now
                    </a>
                @endif
                @if($profile?->google_maps_link)
                    <a href="{{ $profile->google_maps_link }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-semibold text-white hover:bg-white/20 transition">
                        <i data-lucide="map-pin" class="h-4 w-4 text-teal-300"></i>
                        Get Directions
                    </a>
                @endif
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-xl brand-bg px-5 py-3 text-sm font-semibold text-white hover:opacity-95 transition">
                    <i data-lucide="message-square" class="h-4 w-4"></i>
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
