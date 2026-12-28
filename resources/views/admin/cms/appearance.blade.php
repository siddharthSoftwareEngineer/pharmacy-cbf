@extends('layouts.admin')

@section('title', 'Website Appearance')
@section('heading', 'Website Appearance & Section Visibility')
@section('breadcrumb')
    <span>Website Management</span> / <span class="font-semibold">Website Appearance</span>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.cms.appearance.update') }}" enctype="multipart/form-data" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-6 dark:border-slate-800 dark:bg-slate-900">
    @csrf @method('PUT')

    <div class="grid gap-4 sm:grid-cols-4">
        <div>
            <label class="block text-xs font-semibold">Primary Color (Medical Green/Teal)</label>
            <input type="color" name="primary_color" value="{{ $appearance['primary_color'] }}" class="mt-1 h-10 w-full rounded-lg border">
        </div>
        <div>
            <label class="block text-xs font-semibold">Secondary Color</label>
            <input type="color" name="secondary_color" value="{{ $appearance['secondary_color'] }}" class="mt-1 h-10 w-full rounded-lg border">
        </div>
        <div>
            <label class="block text-xs font-semibold">Accent Color (Navy)</label>
            <input type="color" name="accent_color" value="{{ $appearance['accent_color'] }}" class="mt-1 h-10 w-full rounded-lg border">
        </div>
        <div>
            <label class="block text-xs font-semibold">Typography Font</label>
            <select name="font_family" class="mt-1 w-full rounded-xl border px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                @foreach(['Plus Jakarta Sans', 'Instrument Sans', 'Inter', 'Poppins'] as $font)
                    <option value="{{ $font }}" @selected($appearance['font_family'] === $font)>{{ $font }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div><label class="block text-xs font-semibold">Update Pharmacy Logo</label><input type="file" name="logo" class="mt-1 w-full text-xs"></div>
        <div><label class="block text-xs font-semibold">Update Favicon</label><input type="file" name="favicon" class="mt-1 w-full text-xs"></div>
    </div>

    <div>
        <h3 class="text-xs font-bold uppercase text-slate-500">Homepage Section Visibility</h3>
        <p class="mt-1 text-[11px] text-slate-400">Note: Verified mandatory drug licence and pharmacist disclosures remain protected and cannot be hidden here.</p>
        <div class="mt-3 grid gap-2 sm:grid-cols-3 text-xs font-semibold">
            <label class="flex items-center gap-2 rounded-xl border p-3 dark:border-slate-700"><input type="checkbox" name="show_hero_section" value="1" @checked($appearance['show_hero_section'])> Hero Banner Section</label>
            <label class="flex items-center gap-2 rounded-xl border p-3 dark:border-slate-700"><input type="checkbox" name="show_categories_section" value="1" @checked($appearance['show_categories_section'])> Featured Categories</label>
            <label class="flex items-center gap-2 rounded-xl border p-3 dark:border-slate-700"><input type="checkbox" name="show_services_section" value="1" @checked($appearance['show_services_section'])> Pharmacy Services</label>
            <label class="flex items-center gap-2 rounded-xl border p-3 dark:border-slate-700"><input type="checkbox" name="show_why_choose_us" value="1" @checked($appearance['show_why_choose_us'])> Why Choose Us</label>
            <label class="flex items-center gap-2 rounded-xl border p-3 dark:border-slate-700"><input type="checkbox" name="show_gallery_section" value="1" @checked($appearance['show_gallery_section'])> Gallery Section</label>
            <label class="flex items-center gap-2 rounded-xl border p-3 dark:border-slate-700"><input type="checkbox" name="show_faq_section" value="1" @checked($appearance['show_faq_section'])> FAQ Section</label>
        </div>
    </div>

    <button type="submit" class="rounded-xl bg-teal-700 px-6 py-2.5 text-xs font-semibold text-white">Save Appearance Settings</button>
</form>
@endsection
