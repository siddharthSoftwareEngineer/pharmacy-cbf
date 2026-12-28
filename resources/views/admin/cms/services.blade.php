@extends('layouts.admin')

@section('title', 'Services Management')
@section('heading', 'Pharmacy Services Management')
@section('breadcrumb')
    <span>Website Management</span> / <span class="font-semibold">Services</span>
@endsection

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <h2 class="text-sm font-bold">Add Pharmacy Service</h2>
        <form method="POST" action="{{ route('admin.cms.services.store') }}" enctype="multipart/form-data" class="mt-4 space-y-3">
            @csrf
            <input type="text" name="name" required placeholder="Service Name *" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <input type="text" name="icon" value="stethoscope" placeholder="Lucide Icon Name" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-800">
            <textarea name="short_description" rows="2" required placeholder="Short Description *" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-800"></textarea>
            <textarea name="detailed_description" rows="3" placeholder="Detailed Description" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-800"></textarea>
            <input type="file" name="image" class="w-full text-xs">
            <div class="flex gap-4 text-xs">
                <label><input type="checkbox" name="is_published" value="1" checked> Published</label>
                <label><input type="checkbox" name="enquiry_enabled" value="1" checked> Enquiry Button</label>
            </div>
            <button type="submit" class="w-full rounded-xl bg-teal-700 py-2 text-xs font-semibold text-white">Add Service</button>
        </form>
    </div>

    <div class="lg:col-span-8 space-y-3">
        @foreach($services as $svc)
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                <form method="POST" action="{{ route('admin.cms.services.update', $svc) }}" class="space-y-3">
                    @csrf @method('PUT')
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <input type="text" name="name" value="{{ $svc->name }}" required class="flex-1 rounded-lg border px-3 py-1.5 text-sm font-semibold dark:border-slate-700 dark:bg-slate-800">
                        <input type="number" name="display_order" value="{{ $svc->display_order }}" class="w-20 rounded-lg border px-2 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-800">
                    </div>
                    <textarea name="short_description" rows="2" required class="w-full rounded-lg border px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-800">{{ $svc->short_description }}</textarea>
                    <div class="flex flex-wrap items-center justify-between gap-3 text-xs">
                        <div class="flex gap-4">
                            <label><input type="checkbox" name="is_published" value="1" @checked($svc->is_published)> Published</label>
                            <label><input type="checkbox" name="enquiry_enabled" value="1" @checked($svc->enquiry_enabled)> Enquiry Enabled</label>
                        </div>
                        <div class="space-x-2">
                            <button class="rounded-lg bg-teal-700 px-3 py-1.5 font-semibold text-white">Update</button>
                            <button type="submit" form="del-svc-{{ $svc->id }}" class="text-rose-600 font-semibold">Delete</button>
                        </div>
                    </div>
                </form>
                <form id="del-svc-{{ $svc->id }}" method="POST" action="{{ route('admin.cms.services.delete', $svc) }}" onsubmit="return confirm('Delete service?')">@csrf @method('DELETE')</form>
            </div>
        @endforeach
    </div>
</div>
@endsection
