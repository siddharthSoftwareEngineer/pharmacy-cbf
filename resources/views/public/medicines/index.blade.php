@extends('layouts.public')
@inject('media', 'App\Services\MediaStorageService')

@section('content')
<section class="accent-bg py-12 text-white">
    <div class="public-container">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-bold uppercase tracking-wider text-teal-300">Public Medicine Directory</p>
                <h1 class="mt-1.5 text-3xl sm:text-4xl font-extrabold">Medicine Stock & Availability</h1>
                <p class="mt-2 text-base text-slate-200">Search medicines by name, generic salt, brand, or manufacturer without login.</p>
            </div>
            @if($profile?->last_inventory_updated_at)
                <div class="rounded-xl bg-white/10 border border-white/15 px-5 py-2.5 text-sm text-teal-100">
                    Last Inventory Update: <strong class="text-white">{{ $profile->last_inventory_updated_at->format('d M Y, h:i A') }}</strong>
                </div>
            @endif
        </div>
    </div>
</section>

<section class="public-container py-10">
    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('medicines.index') }}" class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-6">
            <div class="lg:col-span-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Search Medicine / Generic / Brand</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="e.g. Paracetamol, Dolo, Cipla..."
                       class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-base focus:border-teal-600 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Category</label>
                <select name="category" class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-base focus:border-teal-600 focus:outline-none">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) $categoryId === (string) $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Manufacturer</label>
                <select name="manufacturer" class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-base focus:border-teal-600 focus:outline-none">
                    <option value="">All Manufacturers</option>
                    @foreach($manufacturers as $mfg)
                        <option value="{{ $mfg->id }}" @selected((string) $manufacturerId === (string) $mfg->id)>{{ $mfg->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Availability</label>
                <select name="availability" class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-base focus:border-teal-600 focus:outline-none">
                    <option value="">All Statuses</option>
                    <option value="available" @selected($availability === 'available')>Available</option>
                    <option value="low_stock" @selected($availability === 'low_stock')>Low Stock</option>
                    <option value="out_of_stock" @selected($availability === 'out_of_stock')>Out of Stock</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Sort By</label>
                <select name="sort" class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-base focus:border-teal-600 focus:outline-none">
                    <option value="name_asc" @selected($sort === 'name_asc')>Name (A - Z)</option>
                    <option value="name_desc" @selected($sort === 'name_desc')>Name (Z - A)</option>
                    <option value="latest" @selected($sort === 'latest')>Recently Updated</option>
                </select>
            </div>
        </div>

        <input type="hidden" name="view" value="{{ $viewMode }}">

        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
            <div class="flex items-center gap-2.5">
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl brand-bg px-5 py-2.5 text-sm font-semibold text-white hover:opacity-95">
                    <i data-lucide="filter" class="h-4 w-4"></i> Apply Filters
                </button>
                <a href="{{ route('medicines.index') }}" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
            </div>

            <div class="flex items-center gap-2 text-sm">
                <span class="text-slate-500 font-medium">View:</span>
                <a href="{{ request()->fullUrlWithQuery(['view' => 'cards']) }}" class="rounded-xl px-4 py-2 font-semibold {{ $viewMode === 'cards' ? 'brand-bg text-white' : 'border border-slate-200 text-slate-700' }}">Cards</a>
                <a href="{{ request()->fullUrlWithQuery(['view' => 'table']) }}" class="rounded-xl px-4 py-2 font-semibold {{ $viewMode === 'table' ? 'brand-bg text-white' : 'border border-slate-200 text-slate-700' }}">Table</a>
            </div>
        </div>
    </form>

    @if($medicines->isEmpty())
        <div class="mt-8">
            <x-empty-state title="No Matching Medicines Found" message="Try clearing filters or searching by generic composition name." icon="pill" actionUrl="{{ route('medicines.index') }}" actionText="Show All Medicines" />
        </div>
    @elseif($viewMode === 'table')
        <div class="mt-8 overflow-x-auto rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-base">
                <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Medicine / Generic</th>
                        <th class="px-5 py-4">Brand / Manufacturer</th>
                        <th class="px-5 py-4">Strength & Form</th>
                        <th class="px-5 py-4">Pack Unit</th>
                        <th class="px-5 py-4">Availability</th>
                        @if($appearance['show_mrp_in_public_directory'])
                            <th class="px-5 py-4">MRP</th>
                        @endif
                        @if($appearance['show_selling_price_in_public_directory'])
                            <th class="px-5 py-4">Selling Price</th>
                        @endif
                        <th class="px-5 py-4">Updated</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($medicines as $med)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-5 py-4 flex items-center gap-3">
                                @if($med->image_path)
                                    <img src="{{ $media->publicUrl($med->image_path) }}" alt="{{ $med->name }}" class="h-12 w-12 rounded-xl object-cover border border-slate-200 shrink-0">
                                @endif
                                <div>
                                    <a href="{{ route('medicines.show', $med->slug) }}" class="font-bold text-slate-900 hover:brand-text">{{ $med->name }}</a>
                                    <div class="text-sm text-slate-500">{{ $med->generic_name }}</div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-600">
                                <div class="font-semibold text-slate-800">{{ $med->brand?->name ?: '—' }}</div>
                                <div>{{ $med->manufacturer?->name }}</div>
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-600">{{ $med->strength }} • {{ $med->dosage_form }}</td>
                            <td class="px-5 py-4 text-sm text-slate-600">{{ $med->packaging_unit }}</td>
                            <td class="px-5 py-4">
                                <x-status-badge :status="$med->stock?->stock_status ?? 'out_of_stock'" />
                                @if($appearance['show_quantity_in_public_directory'] && $med->show_quantity_publicly && ($med->stock?->available_quantity ?? 0) > 0)
                                    <div class="mt-1 text-xs font-medium text-slate-500">Qty: {{ $med->stock->available_quantity }}</div>
                                @endif
                            </td>
                            @if($appearance['show_mrp_in_public_directory'])
                                <td class="px-5 py-4 font-bold text-slate-900">
                                    {{ ($med->show_mrp_publicly && $med->price) ? '₹'.number_format((float) $med->price->mrp, 2) : '—' }}
                                </td>
                            @endif
                            @if($appearance['show_selling_price_in_public_directory'])
                                <td class="px-5 py-4 font-bold text-teal-700">
                                    {{ ($med->show_selling_price_publicly && $med->price?->selling_price) ? '₹'.number_format((float) $med->price->selling_price, 2) : '—' }}
                                </td>
                            @endif
                            <td class="px-5 py-4 text-sm text-slate-500">{{ $med->stock?->last_stock_updated_at?->format('d M Y') ?? $med->updated_at->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach($medicines as $med)
                <div class="group flex flex-col justify-between overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm hover:shadow-xl transition">
                    <div>
                        <a href="{{ route('medicines.show', $med->slug) }}" class="relative block h-48 w-full overflow-hidden bg-slate-100">
                            @if($med->image_path)
                                <img src="{{ $media->publicUrl($med->image_path) }}" alt="{{ $med->name }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-300" loading="lazy">
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-teal-50 brand-text">
                                    <i data-lucide="pill" class="h-12 w-12"></i>
                                </div>
                            @endif
                            <div class="absolute top-3 left-3">
                                <span class="rounded-lg bg-white/95 px-2.5 py-1 text-xs font-bold text-slate-700 shadow-xs">{{ $med->category?->name }}</span>
                            </div>
                            <div class="absolute top-3 right-3">
                                <x-status-badge :status="$med->stock?->stock_status ?? 'out_of_stock'" />
                            </div>
                        </a>

                        <div class="p-5">
                            <h2 class="text-xl font-bold text-slate-900">
                                <a href="{{ route('medicines.show', $med->slug) }}" class="hover:brand-text">{{ $med->name }}</a>
                            </h2>
                            <p class="mt-1 text-sm font-semibold text-teal-700">{{ $med->generic_name }}</p>

                            <dl class="mt-3.5 space-y-1.5 text-sm text-slate-600">
                                @if($med->brand)<div><strong>Brand:</strong> {{ $med->brand->name }}</div>@endif
                                <div><strong>Manufacturer:</strong> {{ $med->manufacturer?->name }}</div>
                                <div><strong>Strength / Form:</strong> {{ $med->strength ?: '—' }} ({{ $med->dosage_form ?: 'Standard' }})</div>
                                <div><strong>Pack:</strong> {{ $med->packaging_unit }}</div>
                                @if($appearance['show_quantity_in_public_directory'] && $med->show_quantity_publicly)
                                    <div><strong>Available Qty:</strong> {{ $med->stock?->available_quantity ?? 0 }}</div>
                                @endif
                            </dl>
                        </div>
                    </div>

                    <div class="mx-5 mb-5 flex items-end justify-between border-t border-slate-100 pt-4">
                        <div class="flex gap-5">
                            @if($appearance['show_mrp_in_public_directory'] && $med->show_mrp_publicly && $med->price)
                                <div>
                                    <span class="block text-xs uppercase text-slate-400 font-semibold">MRP</span>
                                    <span class="text-base font-bold text-slate-900">₹{{ number_format((float) $med->price->mrp, 2) }}</span>
                                </div>
                            @endif
                            @if($appearance['show_selling_price_in_public_directory'] && $med->show_selling_price_publicly && $med->price?->selling_price)
                                <div>
                                    <span class="block text-xs uppercase text-slate-400 font-semibold">Price</span>
                                    <span class="text-base font-bold brand-text">₹{{ number_format((float) $med->price->selling_price, 2) }}</span>
                                </div>
                            @endif
                        </div>
                        <a href="{{ route('medicines.show', $med->slug) }}" class="rounded-xl bg-teal-50 px-3.5 py-2 text-sm font-semibold brand-text hover:bg-teal-100 transition">
                            Details &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="mt-10">{{ $medicines->links() }}</div>
</section>
@endsection
