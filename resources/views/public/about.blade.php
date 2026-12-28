@extends('layouts.public')
@inject('media', 'App\Services\MediaStorageService')

@section('content')
<section class="accent-bg py-14 text-white">
    <div class="public-container">
        <p class="text-sm font-bold uppercase tracking-wider text-teal-300">About Our Pharmacy</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold">{{ $profile?->pharmacy_name }}</h1>
        <p class="mt-3 max-w-3xl text-base sm:text-lg text-slate-200">{{ $profile?->short_intro }}</p>
    </div>
</section>

<section class="public-container py-12 space-y-10">
    <div class="grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-7 rounded-3xl border border-slate-200 bg-white p-8 shadow-sm space-y-5">
            <h2 class="text-2xl font-bold text-slate-900">Pharmacy Overview</h2>
            <div class="prose max-w-none text-base leading-relaxed text-slate-600 whitespace-pre-line">{{ $profile?->description }}</div>

            @if($profile?->mission || $profile?->vision)
                <div class="grid gap-5 pt-4 sm:grid-cols-2">
                    @if($profile->mission)
                        <div class="rounded-2xl bg-teal-50/70 p-5 border border-teal-100">
                            <h3 class="text-base font-bold text-teal-900">Our Mission</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-700">{{ $profile->mission }}</p>
                        </div>
                    @endif
                    @if($profile->vision)
                        <div class="rounded-2xl bg-slate-50 p-5 border border-slate-200">
                            <h3 class="text-base font-bold text-slate-900">Our Vision</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-700">{{ $profile->vision }}</p>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <div class="lg:col-span-5 space-y-6">
            <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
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
                        <dd class="text-slate-700">{{ $profile?->full_address }}</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Opening Hours</h2>
                <div class="mt-4 space-y-2.5 text-sm">
                    @foreach($profile?->openingHours ?? [] as $hour)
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
        </div>
    </div>

    @if(!empty($profile?->facilities))
        <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
            <h2 class="text-2xl font-bold text-slate-900">Pharmacy Facilities & Standards</h2>
            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($profile->facilities as $facility)
                    <div class="flex items-center gap-3 rounded-2xl bg-slate-50 px-5 py-3.5 text-base text-slate-800 border border-slate-100">
                        <i data-lucide="check-circle-2" class="h-5 w-5 shrink-0 brand-text"></i>
                        <span>{{ $facility }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
