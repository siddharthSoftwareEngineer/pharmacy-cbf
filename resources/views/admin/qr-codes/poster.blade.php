@inject('media', 'App\Services\MediaStorageService')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Printable A4 QR Poster | {{ $profile?->pharmacy_name }}</title>
    @vite(['resources/css/app.css'])
    <style>
        @page { size: A4 portrait; margin: 15mm; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="bg-slate-100 py-8 print:bg-white print:py-0">
    <div class="no-print mx-auto mb-4 flex max-w-[210mm] justify-end gap-2">
        <button onclick="window.print()" class="rounded-xl bg-teal-700 px-5 py-2 text-xs font-semibold text-white shadow">Print A4 Counter Poster</button>
    </div>

    <div class="mx-auto w-[210mm] min-h-[275mm] rounded-2xl border-4 border-teal-700 bg-white p-10 text-center shadow-xl flex flex-col justify-between print:shadow-none">
        <div>
            @if($profile?->logo_path)
                <img src="{{ $media->publicUrl($profile->logo_path) }}" alt="{{ $profile->pharmacy_name }}" class="mx-auto h-16 object-contain">
            @endif
            <h1 class="mt-4 text-3xl font-extrabold text-slate-900">{{ $profile?->pharmacy_name }}</h1>
            <p class="mt-1 text-sm font-medium text-slate-500">{{ $profile?->full_address }}</p>

            <div class="mt-8 rounded-2xl bg-teal-700 px-6 py-4 text-white">
                <h2 class="text-xl font-bold">{{ $qrCode->title }}</h2>
                <p class="mt-1 text-sm text-teal-100">Scan QR Code with Your Mobile Camera</p>
            </div>

            <div class="my-8 flex justify-center">
                <img src="{{ $media->publicUrl($qrCode->png_path ?: $qrCode->svg_path) }}" alt="{{ $qrCode->title }}" class="h-72 w-72 rounded-2xl border-4 border-slate-200 p-4">
            </div>

            <div class="mx-auto max-w-lg space-y-3 rounded-2xl bg-slate-50 p-6 border border-slate-200">
                <p class="text-base font-semibold text-slate-800">{{ $qrCode->description_en }}</p>
                <p class="text-base font-semibold text-teal-800">{{ $qrCode->description_hi }}</p>
                <p class="pt-2 font-mono text-sm font-bold text-slate-700">{{ $qrCode->target_url }}</p>
            </div>
        </div>

        <div class="border-t border-slate-200 pt-4 text-xs text-slate-500 flex justify-between">
            <span>{{ $profile?->registered_business_name }}</span>
            <span>Contact: {{ $profile?->contact_number }}</span>
        </div>
    </div>
</body>
</html>
