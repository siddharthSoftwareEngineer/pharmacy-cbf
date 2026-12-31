@inject('siteData', 'App\Services\SiteDataService')
@inject('media', 'App\Services\MediaStorageService')
@php
    $profile = $profile ?? $siteData->profile();
    $appearance = $appearance ?? $siteData->appearance();
    $headerMenus = $siteData->headerMenus();
    $legalPages = $siteData->legalPages();
    $seo = $seo ?? $siteData->seoFor('home');
    $pharmacyName = $profile?->pharmacy_name ?? config('app.name');
    $logoUrl = $media->publicUrl($profile?->logo_path);
    $faviconUrl = $media->publicUrl($profile?->favicon_path) ?? $logoUrl;
    $whatsappDigits = preg_replace('/[^0-9]/', '', (string) ($profile?->whatsapp_number ?? ''));
    $telDigits = preg_replace('/[^0-9+]/', '', (string) ($profile?->contact_number ?? ''));
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $seo['title'] }}</title>
    @if(!empty($seo['description']))
        <meta name="description" content="{{ $seo['description'] }}">
    @endif
    @if(!empty($seo['keywords']))
        <meta name="keywords" content="{{ $seo['keywords'] }}">
    @endif
    <meta name="robots" content="{{ $seo['robots'] ?? 'index,follow' }}">
    <link rel="canonical" href="{{ $seo['canonical'] ?? url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $seo['og_title'] ?? $seo['title'] }}">
    @if(!empty($seo['og_description']))
        <meta property="og:description" content="{{ $seo['og_description'] }}">
    @endif
    @if(!empty($seo['og_image']))
        <meta property="og:image" content="{{ $seo['og_image'] }}">
    @endif
    @if(!empty($seo['gsc_meta']))
        <meta name="google-site-verification" content="{{ $seo['gsc_meta'] }}">
    @endif
    @if($faviconUrl)
        <link rel="icon" href="{{ $faviconUrl }}">
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --brand-primary: {{ $appearance['primary_color'] }};
            --brand-secondary: {{ $appearance['secondary_color'] }};
            --brand-accent: {{ $appearance['accent_color'] }};
        }
    </style>

    @if($profile)
        @php
            $schemaData = [
                '@context' => 'https://schema.org',
                '@type' => ['Pharmacy', 'LocalBusiness'],
                'name' => $profile->pharmacy_name,
                'legalName' => $profile->registered_business_name,
                'url' => url('/'),
                'telephone' => $profile->contact_number,
                'email' => $profile->email,
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => trim($profile->address_line_1.' '.$profile->address_line_2),
                    'addressLocality' => $profile->city,
                    'addressRegion' => $profile->state,
                    'postalCode' => $profile->pin_code,
                    'addressCountry' => 'IN',
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif

    @if(!empty($seo['ga_id']))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $seo['ga_id'] }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $seo['ga_id'] }}');
        </script>
    @endif
</head>
<body class="min-h-screen bg-slate-50 text-base text-slate-800 antialiased" x-data="{ mobileMenuOpen: false }">

    {{-- Top Regulatory & Contact Strip --}}
    <div class="accent-bg text-white text-xs sm:text-sm">
        <div class="public-container flex items-center justify-between gap-3 py-2 sm:py-2.5">
            <div class="hidden md:flex items-center gap-2 min-w-0">
                <i data-lucide="shield-check" class="h-4 w-4 text-teal-300 shrink-0"></i>
                <span class="font-medium">{{ $appearance['header_announcement'] ?: $pharmacyName.' • Transparent Medicine Availability & Pharmacy Disclosures' }}</span>
            </div>
            <div class="flex w-full md:w-auto items-center justify-between md:justify-end gap-3 sm:gap-5 text-slate-200">
                @if($profile?->contact_number)
                    <a href="tel:{{ $telDigits }}" class="inline-flex items-center gap-1.5 font-medium hover:text-white transition shrink-0">
                        <i data-lucide="phone" class="h-3.5 w-3.5 sm:h-4 sm:w-4 text-teal-300 shrink-0"></i>
                        <span>{{ $profile->contact_number }}</span>
                    </a>
                @endif
                @if($profile?->email)
                    <a href="mailto:{{ $profile->email }}" class="inline-flex items-center gap-1.5 font-medium hover:text-white transition min-w-0">
                        <i data-lucide="mail" class="h-3.5 w-3.5 sm:h-4 sm:w-4 text-teal-300 shrink-0"></i>
                        <span class="truncate max-w-[185px] sm:max-w-none">{{ $profile->email }}</span>
                    </a>
                @endif
                @if($profile?->last_inventory_updated_at)
                    <span class="hidden lg:inline-flex items-center gap-1.5 text-teal-200 shrink-0">
                        <i data-lucide="refresh-cw" class="h-3.5 w-3.5"></i>
                        Stock Updated: <strong class="text-white">{{ $profile->last_inventory_updated_at->format('d M Y, h:i A') }}</strong>
                    </span>
                @endif
            </div>
        </div>
    </div>

    {{-- Sticky Navigation Header --}}
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur-md shadow-sm">
        <div class="public-container flex items-center justify-between gap-4 py-3 sm:py-3.5">
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $pharmacyName }}" class="h-10 sm:h-12 w-auto max-w-[180px] sm:max-w-[210px] object-contain">
                @else
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl brand-bg text-white shadow-sm">
                        <i data-lucide="cross" class="h-6 w-6"></i>
                    </div>
                    <div>
                        <div class="text-lg font-bold leading-tight accent-text">{{ $pharmacyName }}</div>
                        <div class="text-xs font-medium text-slate-500">{{ $profile?->city }}, {{ $profile?->state }}</div>
                    </div>
                @endif
            </a>

            <nav class="hidden xl:flex items-center gap-1.5">
                @foreach($headerMenus as $menu)
                    @if($menu->children->isNotEmpty())
                        <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                            <a href="{{ $menu->resolvedUrl() }}" class="inline-flex items-center gap-1 rounded-xl px-3.5 py-2 text-[15px] font-medium text-slate-700 hover:bg-teal-50 hover:text-teal-800 transition">
                                {{ $menu->label }}
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </a>
                            <div x-show="open" x-cloak class="absolute left-0 mt-1 w-56 rounded-xl border border-slate-200 bg-white p-2 shadow-xl">
                                @foreach($menu->children as $child)
                                    <a href="{{ $child->resolvedUrl() }}" target="{{ $child->target }}" class="block rounded-lg px-3.5 py-2.5 text-sm font-medium text-slate-700 hover:bg-teal-50 hover:text-teal-800">
                                        {{ $child->label }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <a href="{{ $menu->resolvedUrl() }}" target="{{ $menu->target }}"
                           class="rounded-xl px-3.5 py-2 text-[15px] font-medium transition {{ url()->current() === $menu->resolvedUrl() ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900' }}">
                            {{ $menu->label }}
                        </a>
                    @endif
                @endforeach
            </nav>

            <div class="flex items-center gap-3">
                @if(!empty($appearance['header_cta_text']))
                    <a href="{{ $appearance['header_cta_url'] ?: route('medicines.index') }}"
                       class="hidden sm:inline-flex items-center gap-2 rounded-xl brand-bg px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:opacity-95 transition">
                        <i data-lucide="pill" class="h-4 w-4"></i>
                        <span>{{ $appearance['header_cta_text'] }}</span>
                    </a>
                @endif

                <button type="button" @click="mobileMenuOpen = !mobileMenuOpen"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 p-2.5 text-slate-700 xl:hidden hover:bg-slate-100"
                        aria-label="Toggle Menu">
                    <i data-lucide="menu" class="h-5 w-5"></i>
                </button>
            </div>
        </div>

        {{-- Mobile / Tablet Menu --}}
        <div x-show="mobileMenuOpen" x-cloak class="border-t border-slate-200 bg-white px-4 py-4 xl:hidden">
            <div class="grid gap-1.5 sm:grid-cols-2">
                @foreach($headerMenus as $menu)
                    <a href="{{ $menu->resolvedUrl() }}" class="rounded-xl px-4 py-2.5 text-base font-medium text-slate-700 hover:bg-teal-50 hover:text-teal-800">
                        {{ $menu->label }}
                    </a>
                @endforeach
            </div>
            <a href="{{ route('medicines.index') }}" class="mt-3 flex items-center justify-center gap-2 rounded-xl brand-bg px-5 py-3 text-base font-semibold text-white">
                <i data-lucide="search" class="h-5 w-5"></i>
                Search Medicine Availability
            </a>
        </div>
    </header>

    {{-- Main Page Content --}}
    <main>
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    {{-- Professional Healthcare Footer --}}
    <footer class="mt-20 border-t border-slate-200 accent-bg text-slate-200">
        <div class="public-container py-14">
            <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
                <div>
                    <h3 class="text-xl font-bold text-white">{{ $pharmacyName }}</h3>
                    @if($profile?->registered_business_name)
                        <p class="mt-1 text-sm font-medium text-teal-300">{{ $profile->registered_business_name }}</p>
                    @endif
                    <p class="mt-4 text-base leading-relaxed text-slate-300">
                        {{ \Illuminate\Support\Str::limit($profile?->short_intro ?? 'Trusted healthcare pharmacy offering transparent medicine availability and regulatory disclosures.', 180) }}
                    </p>
                    @if($profile?->last_inventory_updated_at)
                        <div class="mt-5 inline-flex items-center gap-2 rounded-xl bg-white/10 px-4 py-2 text-sm text-teal-200">
                            <i data-lucide="clock" class="h-4 w-4"></i>
                            Inventory Updated: {{ $profile->last_inventory_updated_at->format('d M Y') }}
                        </div>
                    @endif
                </div>

                <div>
                    <h4 class="text-base font-semibold uppercase tracking-wider text-white">Quick Links</h4>
                    <ul class="mt-4 space-y-3 text-base">
                        <li><a href="{{ route('about') }}" class="hover:text-teal-300 transition">About Us</a></li>
                        <li><a href="{{ route('medicines.index') }}" class="hover:text-teal-300 transition">Medicine Availability</a></li>
                        @if($appearance['show_price_transparency_link'])
                            <li><a href="{{ route('prices.index') }}" class="hover:text-teal-300 transition">Medicine Price Transparency</a></li>
                        @endif
                        <li><a href="{{ route('services') }}" class="hover:text-teal-300 transition">Pharmacy Services</a></li>
                        <li><a href="{{ route('gallery') }}" class="hover:text-teal-300 transition">Pharmacy Gallery</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-teal-300 transition">Contact & Directions</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-base font-semibold uppercase tracking-wider text-white">Compliance & Legal</h4>
                    <ul class="mt-4 space-y-3 text-base">
                        <li><a href="{{ route('drug-licence') }}" class="hover:text-teal-300 transition">Drug Licence Disclosures</a></li>
                        <li><a href="{{ route('pharmacists') }}" class="hover:text-teal-300 transition">Registered Pharmacists</a></li>
                        @foreach($legalPages as $legalPage)
                            <li><a href="{{ route('page.show', $legalPage->slug) }}" class="hover:text-teal-300 transition">{{ $legalPage->title }}</a></li>
                        @endforeach
                        <li><a href="{{ route('faqs') }}" class="hover:text-teal-300 transition">FAQs</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-base font-semibold uppercase tracking-wider text-white">Contact & Hours</h4>
                    @if($profile)
                        <div class="mt-4 space-y-3 text-base text-slate-300">
                            <p class="flex items-start gap-2.5">
                                <i data-lucide="map-pin" class="mt-1 h-5 w-5 shrink-0 text-teal-300"></i>
                                <span>{{ $profile->full_address }}</span>
                            </p>
                            <p class="flex items-center gap-2.5">
                                <i data-lucide="phone" class="h-5 w-5 shrink-0 text-teal-300"></i>
                                <a href="tel:{{ $telDigits }}" class="hover:text-white">{{ $profile->contact_number }}</a>
                            </p>
                            @if($profile->email)
                                <p class="flex items-center gap-2.5">
                                    <i data-lucide="mail" class="h-5 w-5 shrink-0 text-teal-300"></i>
                                    <a href="mailto:{{ $profile->email }}" class="hover:text-white">{{ $profile->email }}</a>
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-12 border-t border-white/15 pt-7 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between text-sm text-slate-300">
                <div>
                    <p>&copy; {{ date('Y') }} {{ $pharmacyName }}. All rights reserved.</p>
                    <p class="mt-1 text-slate-400">Medical information shown is for stock availability & regulatory disclosure only, not medical advice.</p>
                </div>

                @if($appearance['show_codebitsflow_branding'])
                    <div class="flex items-center gap-3">
                        <a href="https://www.codebitsflow.com" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2.5 rounded-xl bg-white/10 px-4 py-2 hover:bg-white/15 transition">
                            <img src="https://www.codebitsflow.com/assets/logo.svg" alt="CodeBitsFlow" class="h-5 w-auto" onerror="this.style.display='none'">
                            <span>{{ $appearance['footer_text'] }}</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </footer>

    {{-- Floating Call & WhatsApp Buttons --}}
    <div class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-40 flex flex-col gap-2.5 sm:gap-3 no-print">
        @if($whatsappDigits)
            <a href="https://wa.me/{{ $whatsappDigits }}?text={{ urlencode('Hello, I would like to enquire about medicine availability at '.$pharmacyName) }}"
               target="_blank" rel="noopener noreferrer"
               class="flex h-11 w-11 sm:h-14 sm:w-14 items-center justify-center rounded-full bg-emerald-600 text-white shadow-xl hover:bg-emerald-700 hover:scale-105 transition"
               title="WhatsApp Pharmacy">
                <i data-lucide="message-circle" class="h-5 w-5 sm:h-7 sm:w-7"></i>
            </a>
        @endif
        @if($telDigits)
            <a href="tel:{{ $telDigits }}"
               class="flex h-11 w-11 sm:h-14 sm:w-14 items-center justify-center rounded-full brand-bg text-white shadow-xl hover:opacity-95 hover:scale-105 transition"
               title="Call Pharmacy">
                <i data-lucide="phone-call" class="h-5 w-5 sm:h-6 sm:w-6"></i>
            </a>
        @endif
    </div>

    @stack('scripts')
</body>
</html>
