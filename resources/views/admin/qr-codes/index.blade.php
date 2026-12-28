@extends('layouts.admin')
@inject('media', 'App\Services\MediaStorageService')

@section('title', 'QR Code Management')
@section('heading', 'Pharmacy QR Code Management')
@section('breadcrumb')
    <span class="font-semibold">QR Code Management</span>
@endsection

@section('content')
<div class="space-y-6">
    <form method="POST" action="{{ route('admin.qr-codes.regenerate') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs flex flex-wrap items-end gap-3 dark:border-slate-800 dark:bg-slate-900">
        @csrf
        <div class="flex-1 min-w-[260px]">
            <label class="block text-xs font-semibold">Website Base URL (Used for QR Destination Links)</label>
            <input type="url" name="base_url" value="{{ config('app.url') }}" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        @can('qr_codes.create')
            <button type="submit" class="rounded-xl bg-teal-700 px-5 py-2.5 text-xs font-semibold text-white hover:bg-teal-800">Regenerate All QR Codes</button>
        @endcan
    </form>

    <div class="grid gap-6 lg:grid-cols-3">
        @foreach($qrCodes as $qr)
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs text-center flex flex-col justify-between dark:border-slate-800 dark:bg-slate-900">
                <div>
                    <h2 class="text-base font-bold">{{ $qr->title }}</h2>
                    <p class="mt-1 text-xs text-slate-500 break-all">{{ $qr->target_url }}</p>
                    <div class="my-5 flex justify-center">
                        @if($qr->svg_path)
                            <img src="{{ $media->publicUrl($qr->svg_path) }}" alt="{{ $qr->title }}" class="h-48 w-48 rounded-xl border border-slate-200 bg-white p-2">
                        @endif
                    </div>
                    <p class="text-xs text-slate-600 dark:text-slate-400">{{ $qr->description_en }}</p>
                    <p class="mt-1 text-xs font-medium text-teal-700 dark:text-teal-400">{{ $qr->description_hi }}</p>
                </div>

                <div class="mt-5 grid grid-cols-3 gap-2 border-t border-slate-100 pt-4 text-xs dark:border-slate-800">
                    <a href="{{ route('admin.qr-codes.download', [$qr, 'png']) }}" class="rounded-lg border border-slate-200 py-2 font-semibold hover:bg-slate-50 dark:border-slate-700">PNG</a>
                    <a href="{{ route('admin.qr-codes.download', [$qr, 'svg']) }}" class="rounded-lg border border-slate-200 py-2 font-semibold hover:bg-slate-50 dark:border-slate-700">SVG</a>
                    <a href="{{ route('admin.qr-codes.poster', $qr) }}" target="_blank" class="rounded-lg bg-teal-700 py-2 font-semibold text-white hover:bg-teal-800">A4 Poster</a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
