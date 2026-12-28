@extends('layouts.public')

@section('content')
<section class="accent-bg py-14 text-white">
    <div class="public-container">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-teal-500/20 border border-teal-300/30 px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-teal-200">
                    <i data-lucide="indian-rupee" class="h-4 w-4"></i>
                    Pricing Disclosure
                </span>
                <h1 class="mt-3 text-3xl sm:text-5xl font-extrabold">Medicine Price Transparency</h1>
                <p class="mt-2 max-w-3xl text-base text-slate-200">
                    Transparent display of MRP, Price to Consumer (PTC){{ $appearance['show_ptr_in_price_page'] ? ', and Price to Retailer (PTR)' : '' }} for medicines stocked at {{ $profile?->pharmacy_name }}.
                </p>
            </div>
            <a href="{{ route('medicines.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white hover:bg-white/20 transition">
                <i data-lucide="pill" class="h-4 w-4 text-teal-300"></i>
                Full Stock Directory
            </a>
        </div>
    </div>
</section>

<section class="public-container py-10 space-y-8">
    <form method="GET" action="{{ route('prices.index') }}" class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Search</label>
            <input type="text" name="search" value="{{ $search }}" placeholder="Medicine, generic, code..." class="mt-1.5 w-full rounded-xl border border-slate-200 px-4 py-2.5 text-base focus:border-teal-600 focus:outline-none">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Category</label>
            <select name="category" class="mt-1.5 w-full rounded-xl border border-slate-200 px-4 py-2.5 text-base focus:border-teal-600 focus:outline-none">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected((string) $categoryId === (string) $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Manufacturer</label>
            <select name="manufacturer" class="mt-1.5 w-full rounded-xl border border-slate-200 px-4 py-2.5 text-base focus:border-teal-600 focus:outline-none">
                <option value="">All Manufacturers</option>
                @foreach($manufacturers as $mfg)
                    <option value="{{ $mfg->id }}" @selected((string) $manufacturerId === (string) $mfg->id)>{{ $mfg->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end gap-2.5">
            <button type="submit" class="flex-1 inline-flex items-center justify-center gap-2 rounded-xl brand-bg px-5 py-2.5 text-sm font-semibold text-white hover:opacity-95 transition">
                <i data-lucide="filter" class="h-4 w-4"></i> Filter
            </button>
            <a href="{{ route('prices.index') }}" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">Reset</a>
        </div>
    </form>

    <div class="overflow-x-auto rounded-3xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-base">
            <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-4">Medicine & Generic</th>
                    <th class="px-5 py-4">Brand / Manufacturer</th>
                    <th class="px-5 py-4">Strength & Pack</th>
                    <th class="px-5 py-4">MRP</th>
                    @if($appearance['show_ptr_in_price_page'])
                        <th class="px-5 py-4">PTR</th>
                    @endif
                    <th class="px-5 py-4">PTC</th>
                    <th class="px-5 py-4">Updated</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($medicines as $med)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-5 py-4">
                            <a href="{{ route('medicines.show', $med->slug) }}" class="font-bold text-slate-900 hover:brand-text">{{ $med->name }}</a>
                            <div class="text-sm text-slate-500">{{ $med->generic_name }}</div>
                        </td>
                        <td class="px-5 py-4 text-sm text-slate-600">
                            <div class="font-medium text-slate-800">{{ $med->brand?->name ?: '—' }}</div>
                            <div>{{ $med->manufacturer?->name }}</div>
                        </td>
                        <td class="px-5 py-4 text-sm text-slate-600">{{ $med->strength }} • {{ $med->packaging_unit }}</td>
                        <td class="px-5 py-4 font-bold text-slate-900">
                            {{ $med->show_mrp_publicly ? '₹'.number_format((float) $med->price?->mrp, 2) : '—' }}
                        </td>
                        @if($appearance['show_ptr_in_price_page'])
                            <td class="px-5 py-4 text-slate-700">
                                {{ ($med->show_ptr_publicly && $med->price?->ptr !== null) ? '₹'.number_format((float) $med->price->ptr, 2) : '—' }}
                            </td>
                        @endif
                        <td class="px-5 py-4 font-extrabold brand-text">
                            {{ ($med->show_ptc_publicly && $med->price?->ptc !== null) ? '₹'.number_format((float) $med->price->ptc, 2) : '—' }}
                        </td>
                        <td class="px-5 py-4 text-sm text-slate-500">
                            {{ ($med->price?->last_price_updated_at ?? $med->updated_at)->format('d M Y') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-base text-slate-500">No medicine price records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $medicines->links() }}</div>
</section>
@endsection
