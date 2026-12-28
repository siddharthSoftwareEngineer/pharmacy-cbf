@extends('layouts.admin')

@section('title', $licence->exists ? 'Edit Drug Licence' : 'Add Drug Licence')
@section('heading', $licence->exists ? 'Edit Drug Licence' : 'Add Drug Licence')
@section('breadcrumb')
    <a href="{{ route('admin.licences.index') }}" class="hover:text-teal-700">Drug Licences</a> / <span class="font-semibold">{{ $licence->exists ? 'Edit' : 'Create' }}</span>
@endsection

@section('content')
<form method="POST" action="{{ $licence->exists ? route('admin.licences.update', $licence) : route('admin.licences.store') }}" enctype="multipart/form-data"
      class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-5 dark:border-slate-800 dark:bg-slate-900">
    @csrf
    @if($licence->exists) @method('PUT') @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="block text-xs font-semibold">Licence Type *</label>
            <input type="text" name="licence_type" value="{{ old('licence_type', $licence->licence_type) }}" required placeholder="e.g. Retail Drug Licence (Form 20)" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Form Code</label>
            <input type="text" name="form_code" value="{{ old('form_code', $licence->form_code) }}" placeholder="e.g. Form 20, Form 21, Form 20B" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Drug Licence Number *</label>
            <input type="text" name="licence_number" value="{{ old('licence_number', $licence->licence_number) }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Licence Holder Name *</label>
            <input type="text" name="licence_holder_name" value="{{ old('licence_holder_name', $licence->licence_holder_name) }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs font-semibold">Issuing Authority *</label>
            <input type="text" name="issuing_authority" value="{{ old('issuing_authority', $licence->issuing_authority) }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs font-semibold">Licensed Premises Address *</label>
            <textarea name="licensed_premises_address" rows="2" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ old('licensed_premises_address', $licence->licensed_premises_address) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-semibold">Issue Date</label>
            <input type="date" name="issue_date" value="{{ old('issue_date', $licence->issue_date?->format('Y-m-d')) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Valid Until</label>
            <input type="date" name="valid_until" value="{{ old('valid_until', $licence->valid_until?->format('Y-m-d')) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Status *</label>
            <select name="status" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                @foreach(['active' => 'Active', 'expiring_soon' => 'Expiring Soon', 'expired' => 'Expired'] as $k => $v)
                    <option value="{{ $k }}" @selected(old('status', $licence->status) === $k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold">Renewal Reminder (Days Before Expiry) *</label>
            <input type="number" name="renewal_reminder_days" value="{{ old('renewal_reminder_days', $licence->renewal_reminder_days ?? 30) }}" required min="1" max="365" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Original Licence Document (Stored Privately Only)</label>
            <input type="file" name="original_document" class="mt-1 w-full text-xs">
            <p class="mt-1 text-[11px] text-slate-500">Never published publicly. Stored outside public web root.</p>
        </div>
        <div>
            <label class="block text-xs font-semibold">Approved Redacted Certificate (Public Preview)</label>
            <input type="file" name="redacted_certificate" class="mt-1 w-full text-xs">
            <p class="mt-1 text-[11px] text-slate-500">Ensure Aadhaar/PAN/private IDs are masked before approving for public view.</p>
        </div>
    </div>

    <div class="flex flex-wrap gap-6 pt-2 text-xs font-semibold">
        <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_redacted_approved" value="1" @checked(old('is_redacted_approved', $licence->is_redacted_approved))> Redacted Preview Approved for Public View</label>
        <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_mandatory_disclosure" value="1" @checked(old('is_mandatory_disclosure', $licence->is_mandatory_disclosure))> Mandatory Regulatory Disclosure</label>
        <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_publicly_visible" value="1" @checked(old('is_publicly_visible', $licence->is_publicly_visible))> Publicly Visible</label>
    </div>

    <div class="flex justify-end gap-3">
        <a href="{{ route('admin.licences.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold">Cancel</a>
        <button type="submit" class="rounded-xl bg-teal-700 px-6 py-2 text-xs font-semibold text-white hover:bg-teal-800">Save Drug Licence</button>
    </div>
</form>
@endsection
