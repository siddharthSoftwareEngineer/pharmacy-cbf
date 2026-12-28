@extends('layouts.public')
@inject('media', 'App\Services\MediaStorageService')

@section('content')
<section class="accent-bg py-14 text-white">
    <div class="public-container">
        <p class="text-sm font-bold uppercase tracking-wider text-teal-300">Qualified Professionals</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold">Registered Pharmacists</h1>
        <p class="mt-2 max-w-3xl text-base text-slate-200">
            Verify our State Pharmacy Council registered pharmacists responsible for dispensing supervision and medicine guidance.
        </p>
    </div>
</section>

<section class="public-container py-12">
    @if($pharmacists->isEmpty())
        <x-empty-state title="No Pharmacist Profiles Available" message="Registered pharmacist profiles will be displayed here once published." icon="user-check" />
    @else
        <div class="grid gap-7 md:grid-cols-2 lg:grid-cols-3">
            @foreach($pharmacists as $pharmacist)
                <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <img src="{{ $media->publicUrl($pharmacist->photo_path) ?? '' }}" alt="{{ $pharmacist->full_name }}"
                             class="h-24 w-24 rounded-2xl object-cover border border-slate-200 bg-slate-50">
                        <div>
                            <h2 class="text-xl font-bold text-slate-900">{{ $pharmacist->full_name }}</h2>
                            <p class="text-sm font-semibold brand-text">{{ $pharmacist->designation }}</p>
                            <p class="mt-1 text-sm text-slate-600">{{ $pharmacist->qualification }}</p>
                        </div>
                    </div>

                    <dl class="mt-6 space-y-3 border-t border-slate-100 pt-5 text-base">
                        <div class="flex justify-between gap-2">
                            <dt class="text-slate-500">Registration Number</dt>
                            <dd class="font-bold text-slate-900">{{ $pharmacist->registration_number }}</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-slate-500">Pharmacy Council</dt>
                            <dd class="text-right text-slate-800">{{ $pharmacist->pharmacy_council_name }}</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-slate-500">Experience</dt>
                            <dd class="text-slate-800">{{ $pharmacist->experience_years }} Years</dd>
                        </div>
                        @if($pharmacist->availability_schedule)
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-500">Availability</dt>
                                <dd class="text-right text-slate-800">{{ $pharmacist->availability_schedule }}</dd>
                            </div>
                        @endif
                        @if($pharmacist->registration_valid_until)
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-500">Registration Validity</dt>
                                <dd class="text-slate-800">{{ $pharmacist->registration_valid_until->format('d M Y') }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
