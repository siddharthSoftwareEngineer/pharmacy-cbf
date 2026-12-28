@extends('layouts.public')
@inject('media', 'App\Services\MediaStorageService')

@section('content')
<section class="accent-bg py-14 text-white">
    <div class="public-container">
        <p class="text-sm font-bold uppercase tracking-wider text-teal-300">Healthcare Support</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold">Pharmacy Services</h1>
        <p class="mt-2 max-w-3xl text-base text-slate-200">Authorized retail dispensing, generic medicine availability, cold-chain care, and healthcare device enquiries.</p>
    </div>
</section>

<section class="public-container py-12">
    <div class="grid gap-7 md:grid-cols-2 lg:grid-cols-3">
        @forelse($services as $service)
            <div class="flex flex-col justify-between rounded-3xl border border-slate-200 bg-white p-7 shadow-sm hover:shadow-md transition">
                <div>
                    @if($service->image_path)
                        <img src="{{ $media->publicUrl($service->image_path) }}" alt="{{ $service->name }}" class="mb-5 h-44 w-full rounded-2xl object-cover">
                    @else
                        <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-teal-50 brand-text">
                            <i data-lucide="{{ $service->icon ?: 'stethoscope' }}" class="h-7 w-7"></i>
                        </div>
                    @endif
                    <h2 class="text-xl font-bold text-slate-900">{{ $service->name }}</h2>
                    <p class="mt-2.5 text-base font-medium text-slate-700">{{ $service->short_description }}</p>
                    @if($service->detailed_description)
                        <p class="mt-2.5 text-sm leading-relaxed text-slate-500">{{ $service->detailed_description }}</p>
                    @endif
                </div>
                @if($service->enquiry_enabled)
                    <a href="{{ route('contact', ['service' => $service->id]) }}" class="mt-6 inline-flex items-center justify-center gap-2 rounded-xl border border-teal-200 bg-teal-50 px-5 py-2.5 text-sm font-semibold brand-text hover:bg-teal-100">
                        <i data-lucide="message-square" class="h-4 w-4"></i> Enquire About This Service
                    </a>
                @endif
            </div>
        @empty
            <div class="col-span-full">
                <x-empty-state title="No Services Listed" message="Pharmacy service offerings will appear here." icon="stethoscope" />
            </div>
        @endforelse
    </div>
</section>
@endsection
