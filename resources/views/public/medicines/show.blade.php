@extends('layouts.public')
@inject('media', 'App\Services\MediaStorageService')

@section('content')
<section class="public-container py-10">
    <nav class="mb-6 flex items-center gap-2 text-sm text-slate-500">
        <a href="{{ route('home') }}" class="hover:text-teal-700">Home</a>
        <span>/</span>
        <a href="{{ route('medicines.index') }}" class="hover:text-teal-700">Medicines</a>
        <span>/</span>
        <span class="font-semibold text-slate-800">{{ $medicine->name }}</span>
    </nav>

    <div class="grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <div class="flex h-[420px] items-center justify-center overflow-hidden rounded-3xl border border-slate-200 bg-white p-4 shadow-sm">
                @if($medicine->image_path)
                    <img src="{{ $media->publicUrl($medicine->image_path) }}" alt="{{ $medicine->name }}" class="h-full w-full rounded-2xl object-cover">
                @else
                    <div class="text-center">
                        <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-3xl bg-teal-50 brand-text">
                            <i data-lucide="pill" class="h-12 w-12"></i>
                        </div>
                        <p class="mt-4 text-sm font-semibold text-slate-400">{{ $medicine->dosage_form ?: $medicine->category?->name }}</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="lg:col-span-7 space-y-6">
            <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="rounded-xl bg-slate-100 px-3 py-1 text-sm font-semibold text-slate-700">{{ $medicine->category?->name }}</span>
                    <x-status-badge :status="$medicine->stock?->stock_status ?? 'out_of_stock'" />
                    @if($medicine->prescription_required)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 border border-amber-200 px-3 py-1 text-xs font-semibold text-amber-800">
                            <i data-lucide="file-warning" class="h-4 w-4"></i> Rx Prescription Required
                        </span>
                    @endif
                </div>

                <h1 class="mt-4 text-3xl font-extrabold text-slate-900 sm:text-4xl">{{ $medicine->name }}</h1>
                <p class="mt-1.5 text-base font-semibold brand-text">Generic Composition: {{ $medicine->generic_name }}</p>

                <dl class="mt-6 grid gap-5 border-t border-slate-100 pt-6 sm:grid-cols-2 text-base">
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Brand</dt>
                        <dd class="mt-0.5 font-semibold text-slate-900">{{ $medicine->brand?->name ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Manufacturer</dt>
                        <dd class="mt-0.5 font-semibold text-slate-900">{{ $medicine->manufacturer?->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Strength</dt>
                        <dd class="mt-0.5 font-semibold text-slate-900">{{ $medicine->strength ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Dosage Form</dt>
                        <dd class="mt-0.5 font-semibold text-slate-900">{{ $medicine->dosage_form ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Packaging Unit</dt>
                        <dd class="mt-0.5 font-semibold text-slate-900">{{ $medicine->packaging_unit }}</dd>
                    </div>
                    @if($appearance['show_quantity_in_public_directory'] && $medicine->show_quantity_publicly)
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Available Quantity</dt>
                            <dd class="mt-0.5 font-semibold text-slate-900">{{ $medicine->stock?->available_quantity ?? 0 }} units</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Product Code</dt>
                        <dd class="mt-0.5 font-mono text-sm text-slate-700">{{ $medicine->product_code }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Last Updated</dt>
                        <dd class="mt-0.5 text-slate-700">{{ ($medicine->stock?->last_stock_updated_at ?? $medicine->updated_at)->format('d M Y, h:i A') }}</dd>
                    </div>
                </dl>

                @if($medicine->price)
                    <div class="mt-6 grid gap-4 rounded-2xl bg-slate-50 p-5 sm:grid-cols-3 border border-slate-200">
                        @if($appearance['show_mrp_in_public_directory'] && $medicine->show_mrp_publicly)
                            <div>
                                <span class="text-sm text-slate-500">Maximum Retail Price (MRP)</span>
                                <div class="text-2xl font-extrabold text-slate-900">₹{{ number_format((float) $medicine->price->mrp, 2) }}</div>
                            </div>
                        @endif
                        @if($medicine->show_ptc_publicly && $medicine->price->ptc)
                            <div>
                                <span class="text-sm text-slate-500">Price to Consumer (PTC)</span>
                                <div class="text-2xl font-extrabold brand-text">₹{{ number_format((float) $medicine->price->ptc, 2) }}</div>
                            </div>
                        @endif
                        @if($appearance['show_selling_price_in_public_directory'] && $medicine->show_selling_price_publicly && $medicine->price->selling_price)
                            <div>
                                <span class="text-sm text-slate-500">Selling Price</span>
                                <div class="text-2xl font-extrabold brand-text">₹{{ number_format((float) $medicine->price->selling_price, 2) }}</div>
                            </div>
                        @endif
                    </div>
                @endif

                @if($medicine->description || $medicine->storage_instructions)
                    <div class="mt-6 space-y-2 text-base text-slate-600">
                        @if($medicine->description)<p>{{ $medicine->description }}</p>@endif
                        @if($medicine->storage_instructions)<p class="text-sm text-slate-500"><strong>Storage:</strong> {{ $medicine->storage_instructions }}</p>@endif
                    </div>
                @endif

                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('contact', ['medicine' => $medicine->id]) }}" class="inline-flex items-center gap-2 rounded-xl brand-bg px-6 py-3 text-sm font-semibold text-white hover:opacity-95">
                        <i data-lucide="message-square" class="h-4 w-4"></i> Enquire About Availability
                    </a>
                    @if($profile?->contact_number)
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $profile->contact_number) }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-6 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            <i data-lucide="phone" class="h-4 w-4"></i> Call {{ $profile->contact_number }}
                        </a>
                    @endif
                </div>
            </div>

            {{-- Medical Disclaimer --}}
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm leading-relaxed text-amber-900">
                <div class="flex items-center gap-2 font-bold">
                    <i data-lucide="alert-triangle" class="h-5 w-5 text-amber-600"></i>
                    Medical Information Disclaimer
                </div>
                <p class="mt-1.5">
                    Product details shown above are strictly for pharmacy inventory and price disclosure. This page does not provide medical advice, dosage recommendations, or treatment instructions. Always consult a registered medical practitioner before using any medication.
                </p>
            </div>
        </div>
    </div>

    @if($relatedMedicines->isNotEmpty())
        <div class="mt-14">
            <h2 class="text-2xl font-bold text-slate-900">More in {{ $medicine->category?->name }}</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($relatedMedicines as $rel)
                    <a href="{{ route('medicines.show', $rel->slug) }}" class="rounded-2xl border border-slate-200 bg-white p-5 hover:shadow-lg transition">
                        <div class="flex justify-between items-start gap-2">
                            <h3 class="text-base font-bold text-slate-900">{{ $rel->name }}</h3>
                            <x-status-badge :status="$rel->stock?->stock_status ?? 'out_of_stock'" />
                        </div>
                        <p class="mt-1.5 text-sm text-slate-500">{{ $rel->generic_name }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
