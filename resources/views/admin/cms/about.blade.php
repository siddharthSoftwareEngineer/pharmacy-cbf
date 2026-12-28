@extends('layouts.admin')

@section('title', 'About Us CMS')
@section('heading', 'About Us Content Management')
@section('breadcrumb')
    <span>Website Management</span> / <span class="font-semibold">About Us</span>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.cms.about.update') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4 dark:border-slate-800 dark:bg-slate-900">
    @csrf @method('PUT')
    <div>
        <label class="block text-xs font-semibold">Short Introduction *</label>
        <textarea name="short_intro" rows="2" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ old('short_intro', $profile->short_intro) }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-semibold">Full Pharmacy Description *</label>
        <textarea name="description" rows="5" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ old('description', $profile->description) }}</textarea>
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
            <label class="block text-xs font-semibold">Achievements (one per line)</label>
            <textarea name="achievements_text" rows="4" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ old('achievements_text', implode("\n", $profile->achievements ?? [])) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-semibold">Facilities (one per line)</label>
            <textarea name="facilities_text" rows="4" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ old('facilities_text', implode("\n", $profile->facilities ?? [])) }}</textarea>
        </div>
    </div>
    <button type="submit" class="rounded-xl bg-teal-700 px-6 py-2.5 text-xs font-semibold text-white">Save About Us</button>
</form>
@endsection
