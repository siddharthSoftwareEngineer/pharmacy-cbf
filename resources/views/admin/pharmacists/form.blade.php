@extends('layouts.admin')

@section('title', $pharmacist->exists ? 'Edit Pharmacist' : 'Add Pharmacist')
@section('heading', $pharmacist->exists ? 'Edit Pharmacist Profile' : 'Add Registered Pharmacist')
@section('breadcrumb')
    <a href="{{ route('admin.pharmacists.index') }}" class="hover:text-teal-700">Pharmacists</a> / <span class="font-semibold">{{ $pharmacist->exists ? 'Edit' : 'Create' }}</span>
@endsection

@section('content')
<form method="POST" action="{{ $pharmacist->exists ? route('admin.pharmacists.update', $pharmacist) : route('admin.pharmacists.store') }}" enctype="multipart/form-data"
      class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4 dark:border-slate-800 dark:bg-slate-900">
    @csrf
    @if($pharmacist->exists) @method('PUT') @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="block text-xs font-semibold">Full Name *</label>
            <input type="text" name="full_name" value="{{ old('full_name', $pharmacist->full_name) }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Registration Number *</label>
            <input type="text" name="registration_number" value="{{ old('registration_number', $pharmacist->registration_number) }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Pharmacy Council Name *</label>
            <input type="text" name="pharmacy_council_name" value="{{ old('pharmacy_council_name', $pharmacist->pharmacy_council_name) }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Qualification *</label>
            <input type="text" name="qualification" value="{{ old('qualification', $pharmacist->qualification) }}" required placeholder="B.Pharm / D.Pharm / M.Pharm" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Professional Designation *</label>
            <input type="text" name="designation" value="{{ old('designation', $pharmacist->designation ?? 'Registered Pharmacist') }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Experience (Years) *</label>
            <input type="number" name="experience_years" value="{{ old('experience_years', $pharmacist->experience_years ?? 0) }}" required min="0" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Availability Schedule</label>
            <input type="text" name="availability_schedule" value="{{ old('availability_schedule', $pharmacist->availability_schedule) }}" placeholder="Mon - Sat | 9:00 AM - 9:00 PM" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Registration Valid Until</label>
            <input type="date" name="registration_valid_until" value="{{ old('registration_valid_until', $pharmacist->registration_valid_until?->format('Y-m-d')) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Display Order *</label>
            <input type="number" name="display_order" value="{{ old('display_order', $pharmacist->display_order ?? 1) }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Pharmacist Photograph</label>
            <input type="file" name="photo" class="mt-1 w-full text-xs">
        </div>
    </div>

    <div class="flex gap-6 pt-2 text-xs font-semibold">
        <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $pharmacist->is_active))> Active Profile</label>
        <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_publicly_visible" value="1" @checked(old('is_publicly_visible', $pharmacist->is_publicly_visible))> Publicly Visible</label>
    </div>

    <div class="flex justify-end gap-3">
        <a href="{{ route('admin.pharmacists.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold">Cancel</a>
        <button type="submit" class="rounded-xl bg-teal-700 px-6 py-2 text-xs font-semibold text-white hover:bg-teal-800">Save Pharmacist</button>
    </div>
</form>
@endsection
