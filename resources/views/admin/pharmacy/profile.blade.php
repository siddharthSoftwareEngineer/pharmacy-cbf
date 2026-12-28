@extends('layouts.admin')
@inject('media', 'App\Services\MediaStorageService')

@section('title', 'Pharmacy Profile')
@section('heading', 'Pharmacy Profile Management')
@section('breadcrumb')
    <span>Pharmacy Management</span> / <span class="font-semibold">Pharmacy Profile</span>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.pharmacy.profile.update') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <h2 class="text-sm font-bold uppercase tracking-wider text-teal-700">Identity & Registration</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold">Pharmacy Display Name *</label>
                <input type="text" name="pharmacy_name" value="{{ old('pharmacy_name', $profile->pharmacy_name) }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Registered Business Name *</label>
                <input type="text" name="registered_business_name" value="{{ old('registered_business_name', $profile->registered_business_name) }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Pharmacy Type *</label>
                <select name="pharmacy_type" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    @foreach(['retail' => 'Retail Medical Store / Chemist', 'hospital' => 'Hospital Pharmacy', 'wholesale_retail' => 'Retail & Wholesale Pharmacy', 'clinic_pharmacy' => 'Clinic Pharmacy'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('pharmacy_type', $profile->pharmacy_type) === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold">Licence Holder Name *</label>
                <input type="text" name="licence_holder_name" value="{{ old('licence_holder_name', $profile->licence_holder_name) }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Establishment Year</label>
                <input type="number" name="establishment_year" value="{{ old('establishment_year', $profile->establishment_year) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Inventory Review Frequency (Days) *</label>
                <input type="number" name="review_frequency_days" value="{{ old('review_frequency_days', $profile->review_frequency_days) }}" required min="1" max="90" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Pharmacy Logo</label>
                <input type="file" name="logo" class="mt-1 w-full text-xs">
                @if($profile->logo_path)
                    <img src="{{ $media->publicUrl($profile->logo_path) }}" alt="Logo" class="mt-2 h-10 object-contain">
                @endif
            </div>
            <div>
                <label class="block text-xs font-semibold">Favicon</label>
                <input type="file" name="favicon" class="mt-1 w-full text-xs">
            </div>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <h2 class="text-sm font-bold uppercase tracking-wider text-teal-700">Address & Contact</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold">Address Line 1 *</label>
                <input type="text" name="address_line_1" value="{{ old('address_line_1', $profile->address_line_1) }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Address Line 2</label>
                <input type="text" name="address_line_2" value="{{ old('address_line_2', $profile->address_line_2) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">City *</label>
                <input type="text" name="city" value="{{ old('city', $profile->city) }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">District *</label>
                <input type="text" name="district" value="{{ old('district', $profile->district) }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">State *</label>
                <input type="text" name="state" value="{{ old('state', $profile->state) }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">PIN Code *</label>
                <input type="text" name="pin_code" value="{{ old('pin_code', $profile->pin_code) }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Contact Number *</label>
                <input type="text" name="contact_number" value="{{ old('contact_number', $profile->contact_number) }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Alternate Contact Number</label>
                <input type="text" name="alternate_contact_number" value="{{ old('alternate_contact_number', $profile->alternate_contact_number) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Email Address</label>
                <input type="email" name="email" value="{{ old('email', $profile->email) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">WhatsApp Number</label>
                <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $profile->whatsapp_number) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Google Maps Embed URL</label>
                <input type="text" name="google_maps_embed_url" value="{{ old('google_maps_embed_url', $profile->google_maps_embed_url) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Google Maps Directions Link</label>
                <input type="url" name="google_maps_link" value="{{ old('google_maps_link', $profile->google_maps_link) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900 space-y-4">
        <h2 class="text-sm font-bold uppercase tracking-wider text-teal-700">Introduction, Mission & Facilities</h2>
        <div>
            <label class="block text-xs font-semibold">Short Introduction</label>
            <textarea name="short_intro" rows="2" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ old('short_intro', $profile->short_intro) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-semibold">Detailed Description</label>
            <textarea name="description" rows="4" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ old('description', $profile->description) }}</textarea>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold">Mission</label>
                <textarea name="mission" rows="3" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ old('mission', $profile->mission) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold">Vision</label>
                <textarea name="vision" rows="3" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ old('vision', $profile->vision) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold">Facilities (one per line)</label>
                <textarea name="facilities_text" rows="4" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ old('facilities_text', implode("\n", $profile->facilities ?? [])) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold">Achievements / Highlights (one per line)</label>
                <textarea name="achievements_text" rows="4" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ old('achievements_text', implode("\n", $profile->achievements ?? [])) }}</textarea>
            </div>
        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="rounded-xl bg-teal-700 px-6 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">Save Pharmacy Profile</button>
    </div>
</form>
@endsection
