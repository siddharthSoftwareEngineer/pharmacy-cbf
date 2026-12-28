@extends('layouts.public')
@inject('media', 'App\Services\MediaStorageService')

@section('content')
<section class="accent-bg py-14 sm:py-16 text-white">
    <div class="public-container">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-teal-500/20 border border-teal-300/30 px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-teal-200">
                    <i data-lucide="stethoscope" class="h-4 w-4"></i>
                    Healthcare Support
                </span>
                <h1 class="mt-3 text-3xl sm:text-5xl font-extrabold">Pharmacy Services</h1>
                <p class="mt-3 max-w-3xl text-base sm:text-lg text-slate-200">
                    Authorized retail dispensing, generic medicine availability, cold-chain storage, and healthcare product support at {{ $profile?->pharmacy_name }}.
                </p>
            </div>
            <a href="{{ route('medicines.index') }}" class="inline-flex items-center gap-2 rounded-xl brand-bg px-5 py-3 text-sm font-semibold text-white shadow-sm hover:opacity-95 transition">
                <i data-lucide="pill" class="h-4 w-4"></i>
                Check Medicine Stock
            </a>
        </div>
    </div>
</section>

<section class="public-container py-12 space-y-12">
    <div class="grid gap-7 md:grid-cols-2 lg:grid-cols-3">
        @forelse($services as $service)
            <div class="group flex flex-col justify-between overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm hover:shadow-xl hover:border-teal-200 transition">
                <div>
                    @if($service->image_path)
                        <div class="h-48 overflow-hidden bg-slate-100">
                            <img src="{{ $media->publicUrl($service->image_path) }}" alt="{{ $service->name }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                        </div>
                    @endif
                    <div class="p-7">
                        @if(!$service->image_path)
                            <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-teal-50 brand-text group-hover:scale-105 transition">
                                <i data-lucide="{{ $service->icon ?: 'stethoscope' }}" class="h-7 w-7"></i>
                            </div>
                        @endif
                        <h2 class="text-xl font-bold text-slate-900">{{ $service->name }}</h2>
                        <p class="mt-2.5 text-base font-medium text-slate-700">{{ $service->short_description }}</p>
                        @if($service->detailed_description)
                            <p class="mt-2.5 text-sm leading-relaxed text-slate-500">{{ $service->detailed_description }}</p>
                        @endif
                    </div>
                </div>
                @if($service->enquiry_enabled)
                    <div class="px-7 pb-7">
                        <a href="{{ route('contact', ['service' => $service->id]) }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-teal-200 bg-teal-50 px-5 py-2.5 text-sm font-semibold brand-text hover:bg-teal-100 transition">
                            <i data-lucide="message-square" class="h-4 w-4"></i> Enquire About This Service
                        </a>
                    </div>
                @endif
            </div>
        @empty
            <div class="col-span-full">
                <x-empty-state title="No Services Listed" message="Pharmacy service offerings will appear here." icon="stethoscope" />
            </div>
        @endforelse
    </div>

    <div class="accent-bg rounded-3xl p-8 sm:p-10 text-white flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h2 class="text-2xl font-bold">Have a Healthcare Product or Stock Question?</h2>
            <p class="mt-1.5 text-base text-slate-200">Reach our counter directly or browse live availability online.</p>
        </div>
        <div class="flex flex-wrap gap-3 shrink-0">
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold accent-text hover:bg-slate-100 transition">
                <i data-lucide="message-square" class="h-4 w-4 brand-text"></i> Contact Pharmacy
            </a>
            <a href="{{ route('pharmacists') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-semibold text-white hover:bg-white/20 transition">
                <i data-lucide="user-check" class="h-4 w-4 text-teal-300"></i> View Pharmacists
            </a>
        </div>
    </div>
</section>
@endsection
