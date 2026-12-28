@inject('siteData', 'App\Services\SiteDataService')
@inject('notificationService', 'App\Services\NotificationService')
@php
    $profile = $siteData->profile();
    $user = auth()->user();
    $unreadCount = $user?->unreadNotifications()->count() ?? 0;
    $liveAlerts = $notificationService->collectLiveAlerts();
    $alertBadgeCount = $unreadCount + count($liveAlerts);

    $activeGroup = match (true) {
        request()->routeIs('admin.pharmacy.*', 'admin.licences.*', 'admin.pharmacists.*') => 'pharmacy',
        request()->routeIs('admin.medicines.*', 'admin.categories.*', 'admin.manufacturers.*') => 'medicine',
        request()->routeIs('admin.inventory.*') => 'inventory',
        request()->routeIs('admin.prices.*') => 'prices',
        request()->routeIs('admin.imports.*') => 'imports',
        request()->routeIs('admin.regulatory.*') => 'regulatory',
        request()->routeIs('admin.cms.*') => 'cms',
        request()->routeIs('admin.users.*') => 'users',
        request()->routeIs('admin.settings.*') => 'settings',
        default => '',
    };
@endphp
<!DOCTYPE html>
<html lang="en" x-data="{
    darkMode: localStorage.getItem('pharmacy_admin_dark') === 'true',
    sidebarOpen: true,
    mobileSidebar: false,
    openGroup: '{{ $activeGroup }}',
    toggleDark() {
        this.darkMode = !this.darkMode;
        localStorage.setItem('pharmacy_admin_dark', this.darkMode);
    },
    toggleGroup(name) {
        if (!this.sidebarOpen) {
            this.sidebarOpen = true;
            this.openGroup = name;
            return;
        }
        this.openGroup = (this.openGroup === name) ? '' : name;
    }
}" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') | {{ $profile?->pharmacy_name ?? config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-screen overflow-hidden print:h-auto print:overflow-visible bg-slate-100 text-slate-800 dark:bg-slate-950 dark:text-slate-100">

<div class="flex h-screen overflow-hidden print:h-auto print:overflow-visible">
    {{-- Mobile Backdrop --}}
    <div x-show="mobileSidebar" x-cloak @click="mobileSidebar = false" class="fixed inset-0 z-40 bg-slate-900/60 lg:hidden"></div>

    {{-- Left Admin Sidebar (Scrolls Independently) --}}
    <aside :class="[
                sidebarOpen ? 'lg:w-72' : 'lg:w-20',
                mobileSidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
           ]"
           class="fixed inset-y-0 left-0 z-50 flex h-screen w-72 shrink-0 flex-col border-r border-slate-800 bg-slate-900 text-slate-100 transition-all duration-200 lg:static no-print">

        <div class="flex h-16 shrink-0 items-center justify-between border-b border-slate-800 px-4">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 overflow-hidden">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-teal-600 text-white font-bold shadow-sm">
                    <i data-lucide="shield-plus" class="h-5 w-5"></i>
                </div>
                <div x-show="sidebarOpen" class="truncate">
                    <div class="truncate text-sm font-bold text-white">{{ $profile?->pharmacy_name ?? 'Pharmacy Admin' }}</div>
                    <div class="text-[11px] text-teal-400">Compliance & Inventory</div>
                </div>
            </a>
            <button type="button" @click="mobileSidebar = false" class="lg:hidden text-slate-400 hover:text-white">
                <i data-lucide="x" class="h-5 w-5"></i>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto overscroll-contain px-3 py-4 space-y-1.5 text-sm">
            {{-- Dashboard --}}
            @can('dashboard.view')
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="layout-dashboard" class="h-4 w-4 shrink-0"></i>
                    <span x-show="sidebarOpen">Dashboard</span>
                </a>
            @endcan

            {{-- Pharmacy Management Menu & Submenu --}}
            @if($user?->can('pharmacy_profile.view') || $user?->can('drug_licences.view') || $user?->can('pharmacists.view'))
                <div>
                    <button type="button" @click="toggleGroup('pharmacy')"
                            class="flex w-full items-center justify-between gap-2 rounded-xl px-3 py-2.5 font-medium transition {{ $activeGroup === 'pharmacy' ? 'bg-slate-800 text-teal-300' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span class="flex items-center gap-3 truncate">
                            <i data-lucide="building-2" class="h-4 w-4 shrink-0"></i>
                            <span x-show="sidebarOpen" class="truncate">Pharmacy Management</span>
                        </span>
                        <i x-show="sidebarOpen" data-lucide="chevron-down" class="h-4 w-4 shrink-0 transition-transform duration-200" :class="{ 'rotate-180': openGroup === 'pharmacy' }"></i>
                    </button>
                    <div x-show="sidebarOpen && openGroup === 'pharmacy'" x-cloak class="mt-1 ml-4 space-y-1 border-l border-slate-700/80 pl-3 text-[13px]">
                        @can('pharmacy_profile.view')
                            <a href="{{ route('admin.pharmacy.profile') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.pharmacy.profile*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="store" class="h-3.5 w-3.5 shrink-0"></i>
                                <span>Pharmacy Profile</span>
                            </a>
                        @endcan
                        @can('drug_licences.view')
                            <a href="{{ route('admin.licences.index') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.licences.*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="file-badge" class="h-3.5 w-3.5 shrink-0"></i>
                                <span>Drug Licences</span>
                            </a>
                        @endcan
                        @can('pharmacists.view')
                            <a href="{{ route('admin.pharmacists.index') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.pharmacists.*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="user-round-check" class="h-3.5 w-3.5 shrink-0"></i>
                                <span>Registered Pharmacists</span>
                            </a>
                        @endcan
                        @can('pharmacy_profile.view')
                            <a href="{{ route('admin.pharmacy.opening-hours') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.pharmacy.opening-hours*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="clock" class="h-3.5 w-3.5 shrink-0"></i>
                                <span>Opening Hours</span>
                            </a>
                        @endcan
                    </div>
                </div>
            @endif

            {{-- Medicine Management Menu & Submenu --}}
            @if($user?->can('medicines.view') || $user?->can('categories.view') || $user?->can('manufacturers.view'))
                <div>
                    <button type="button" @click="toggleGroup('medicine')"
                            class="flex w-full items-center justify-between gap-2 rounded-xl px-3 py-2.5 font-medium transition {{ $activeGroup === 'medicine' ? 'bg-slate-800 text-teal-300' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span class="flex items-center gap-3 truncate">
                            <i data-lucide="pill" class="h-4 w-4 shrink-0"></i>
                            <span x-show="sidebarOpen" class="truncate">Medicine Management</span>
                        </span>
                        <i x-show="sidebarOpen" data-lucide="chevron-down" class="h-4 w-4 shrink-0 transition-transform duration-200" :class="{ 'rotate-180': openGroup === 'medicine' }"></i>
                    </button>
                    <div x-show="sidebarOpen && openGroup === 'medicine'" x-cloak class="mt-1 ml-4 space-y-1 border-l border-slate-700/80 pl-3 text-[13px]">
                        @can('medicines.view')
                            <a href="{{ route('admin.medicines.index') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.medicines.index', 'admin.medicines.edit') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="list" class="h-3.5 w-3.5 shrink-0"></i>
                                <span>All Medicines</span>
                            </a>
                        @endcan
                        @can('medicines.create')
                            <a href="{{ route('admin.medicines.create') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.medicines.create') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="plus-circle" class="h-3.5 w-3.5 shrink-0"></i>
                                <span>Add Medicine</span>
                            </a>
                        @endcan
                        @can('categories.view')
                            <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.categories.index') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="folder-tree" class="h-3.5 w-3.5 shrink-0"></i>
                                <span>Categories</span>
                            </a>
                            <a href="{{ route('admin.categories.subcategories') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.categories.subcategories*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="git-branch" class="h-3.5 w-3.5 shrink-0"></i>
                                <span>Subcategories</span>
                            </a>
                        @endcan
                        @can('manufacturers.view')
                            <a href="{{ route('admin.manufacturers.index') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.manufacturers.index') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="factory" class="h-3.5 w-3.5 shrink-0"></i>
                                <span>Manufacturers</span>
                            </a>
                            <a href="{{ route('admin.manufacturers.brands') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.manufacturers.brands*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="tags" class="h-3.5 w-3.5 shrink-0"></i>
                                <span>Brands</span>
                            </a>
                        @endcan
                    </div>
                </div>
            @endif

            {{-- Inventory Management Menu & Submenu --}}
            @can('inventory.view')
                <div>
                    <button type="button" @click="toggleGroup('inventory')"
                            class="flex w-full items-center justify-between gap-2 rounded-xl px-3 py-2.5 font-medium transition {{ $activeGroup === 'inventory' ? 'bg-slate-800 text-teal-300' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span class="flex items-center gap-3 truncate">
                            <i data-lucide="boxes" class="h-4 w-4 shrink-0"></i>
                            <span x-show="sidebarOpen" class="truncate">Inventory Management</span>
                        </span>
                        <i x-show="sidebarOpen" data-lucide="chevron-down" class="h-4 w-4 shrink-0 transition-transform duration-200" :class="{ 'rotate-180': openGroup === 'inventory' }"></i>
                    </button>
                    <div x-show="sidebarOpen && openGroup === 'inventory'" x-cloak class="mt-1 ml-4 space-y-1 border-l border-slate-700/80 pl-3 text-[13px]">
                        <a href="{{ route('admin.inventory.index') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.inventory.index') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="package-check" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Current Inventory</span>
                        </a>
                        @can('inventory.edit')
                            <a href="{{ route('admin.inventory.bulk-update') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.inventory.bulk-update*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="list-checks" class="h-3.5 w-3.5 shrink-0"></i>
                                <span>Bulk Stock Update</span>
                            </a>
                        @endcan
                        <a href="{{ route('admin.inventory.low-stock') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.inventory.low-stock') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="alert-triangle" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Low Stock</span>
                        </a>
                        <a href="{{ route('admin.inventory.out-of-stock') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.inventory.out-of-stock') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="package-x" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Out of Stock</span>
                        </a>
                        @can('inventory.edit')
                            <a href="{{ route('admin.inventory.adjustment') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.inventory.adjustment*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="sliders-horizontal" class="h-3.5 w-3.5 shrink-0"></i>
                                <span>Stock Adjustment</span>
                            </a>
                        @endcan
                        <a href="{{ route('admin.inventory.history') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.inventory.history') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="history" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Inventory History</span>
                        </a>
                        <a href="{{ route('admin.inventory.weekly-review') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.inventory.weekly-review*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="calendar-check-2" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Weekly Stock Review</span>
                        </a>
                    </div>
                </div>
            @endcan

            {{-- Price Management Menu & Submenu --}}
            @can('prices.view')
                <div>
                    <button type="button" @click="toggleGroup('prices')"
                            class="flex w-full items-center justify-between gap-2 rounded-xl px-3 py-2.5 font-medium transition {{ $activeGroup === 'prices' ? 'bg-slate-800 text-teal-300' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span class="flex items-center gap-3 truncate">
                            <i data-lucide="indian-rupee" class="h-4 w-4 shrink-0"></i>
                            <span x-show="sidebarOpen" class="truncate">Price Management</span>
                        </span>
                        <i x-show="sidebarOpen" data-lucide="chevron-down" class="h-4 w-4 shrink-0 transition-transform duration-200" :class="{ 'rotate-180': openGroup === 'prices' }"></i>
                    </button>
                    <div x-show="sidebarOpen && openGroup === 'prices'" x-cloak class="mt-1 ml-4 space-y-1 border-l border-slate-700/80 pl-3 text-[13px]">
                        <a href="{{ route('admin.prices.index') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.prices.index') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="tag" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Medicine Prices</span>
                        </a>
                        @can('prices.edit')
                            <a href="{{ route('admin.prices.bulk-update') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.prices.bulk-update*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="table-properties" class="h-3.5 w-3.5 shrink-0"></i>
                                <span>Bulk Price Update</span>
                            </a>
                        @endcan
                        <a href="{{ route('admin.prices.history') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.prices.history') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="receipt" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Price Update History</span>
                        </a>
                    </div>
                </div>
            @endcan

            {{-- Import & Export Menu & Submenu --}}
            @if($user?->can('medicines.import') || $user?->can('medicines.export'))
                <div>
                    <button type="button" @click="toggleGroup('imports')"
                            class="flex w-full items-center justify-between gap-2 rounded-xl px-3 py-2.5 font-medium transition {{ $activeGroup === 'imports' ? 'bg-slate-800 text-teal-300' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span class="flex items-center gap-3 truncate">
                            <i data-lucide="file-spreadsheet" class="h-4 w-4 shrink-0"></i>
                            <span x-show="sidebarOpen" class="truncate">Import & Export</span>
                        </span>
                        <i x-show="sidebarOpen" data-lucide="chevron-down" class="h-4 w-4 shrink-0 transition-transform duration-200" :class="{ 'rotate-180': openGroup === 'imports' }"></i>
                    </button>
                    <div x-show="sidebarOpen && openGroup === 'imports'" x-cloak class="mt-1 ml-4 space-y-1 border-l border-slate-700/80 pl-3 text-[13px]">
                        @can('medicines.import')
                            <a href="{{ route('admin.imports.upload', 'medicines') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->fullUrlIs(route('admin.imports.upload', 'medicines')) ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="file-up" class="h-3.5 w-3.5 shrink-0"></i>
                                <span>Import Medicines</span>
                            </a>
                            <a href="{{ route('admin.imports.upload', 'inventory') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->fullUrlIs(route('admin.imports.upload', 'inventory')) ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="package-plus" class="h-3.5 w-3.5 shrink-0"></i>
                                <span>Import Inventory</span>
                            </a>
                            <a href="{{ route('admin.imports.upload', 'prices') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->fullUrlIs(route('admin.imports.upload', 'prices')) ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="badge-indian-rupee" class="h-3.5 w-3.5 shrink-0"></i>
                                <span>Import Prices</span>
                            </a>
                        @endcan
                        @can('medicines.export')
                            <a href="{{ route('admin.imports.export') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.imports.export') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="file-down" class="h-3.5 w-3.5 shrink-0"></i>
                                <span>Export Records</span>
                            </a>
                        @endcan
                        <a href="{{ route('admin.imports.history') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.imports.history', 'admin.imports.show') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="clipboard-list" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Import History</span>
                        </a>
                    </div>
                </div>
            @endif

            {{-- Regulatory Information Menu & Submenu --}}
            @can('regulatory.view')
                <div>
                    <button type="button" @click="toggleGroup('regulatory')"
                            class="flex w-full items-center justify-between gap-2 rounded-xl px-3 py-2.5 font-medium transition {{ $activeGroup === 'regulatory' ? 'bg-slate-800 text-teal-300' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span class="flex items-center gap-3 truncate">
                            <i data-lucide="clipboard-check" class="h-4 w-4 shrink-0"></i>
                            <span x-show="sidebarOpen" class="truncate">Regulatory Information</span>
                        </span>
                        <i x-show="sidebarOpen" data-lucide="chevron-down" class="h-4 w-4 shrink-0 transition-transform duration-200" :class="{ 'rotate-180': openGroup === 'regulatory' }"></i>
                    </button>
                    <div x-show="sidebarOpen && openGroup === 'regulatory'" x-cloak class="mt-1 ml-4 space-y-1 border-l border-slate-700/80 pl-3 text-[13px]">
                        <a href="{{ route('admin.regulatory.checklist') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.regulatory.checklist') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="check-square" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Information Checklist</span>
                        </a>
                        <a href="{{ route('admin.regulatory.history') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.regulatory.history') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="scroll-text" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Update History</span>
                        </a>
                        <a href="{{ route('admin.regulatory.settings') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.regulatory.settings') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="sliders" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Regulatory Settings</span>
                        </a>
                    </div>
                </div>
            @endcan

            {{-- Website Management Menu & Submenu --}}
            @can('website_cms.view')
                <div>
                    <button type="button" @click="toggleGroup('cms')"
                            class="flex w-full items-center justify-between gap-2 rounded-xl px-3 py-2.5 font-medium transition {{ $activeGroup === 'cms' ? 'bg-slate-800 text-teal-300' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span class="flex items-center gap-3 truncate">
                            <i data-lucide="globe" class="h-4 w-4 shrink-0"></i>
                            <span x-show="sidebarOpen" class="truncate">Website Management</span>
                        </span>
                        <i x-show="sidebarOpen" data-lucide="chevron-down" class="h-4 w-4 shrink-0 transition-transform duration-200" :class="{ 'rotate-180': openGroup === 'cms' }"></i>
                    </button>
                    <div x-show="sidebarOpen && openGroup === 'cms'" x-cloak class="mt-1 ml-4 space-y-1 border-l border-slate-700/80 pl-3 text-[13px]">
                        <a href="{{ route('admin.cms.banners') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.cms.banners*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="image" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Homepage Banners</span>
                        </a>
                        <a href="{{ route('admin.cms.about') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.cms.about*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="info" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>About Us</span>
                        </a>
                        <a href="{{ route('admin.cms.services') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.cms.services*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="stethoscope" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Services</span>
                        </a>
                        <a href="{{ route('admin.cms.gallery') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.cms.gallery*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="images" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Gallery</span>
                        </a>
                        <a href="{{ route('admin.cms.faqs') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.cms.faqs*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="help-circle" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>FAQs</span>
                        </a>
                        <a href="{{ route('admin.cms.pages') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.cms.pages*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="file-text" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Pages</span>
                        </a>
                        <a href="{{ route('admin.cms.navigation') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.cms.navigation*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="menu" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Navigation Menu</span>
                        </a>
                        <a href="{{ route('admin.cms.header') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.cms.header*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="panel-top" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Header Settings</span>
                        </a>
                        <a href="{{ route('admin.cms.footer') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.cms.footer*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="panel-bottom" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Footer Settings</span>
                        </a>
                        <a href="{{ route('admin.cms.appearance') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.cms.appearance*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="palette" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Website Appearance</span>
                        </a>
                        <a href="{{ route('admin.cms.seo') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.cms.seo*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="search-check" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>SEO Settings</span>
                        </a>
                    </div>
                </div>
            @endcan

            {{-- Single-level Operational Links --}}
            @can('qr_codes.view')
                <a href="{{ route('admin.qr-codes.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.qr-codes.*') ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="qr-code" class="h-4 w-4 shrink-0"></i>
                    <span x-show="sidebarOpen">QR Code Management</span>
                </a>
            @endcan

            @can('enquiries.view')
                <a href="{{ route('admin.enquiries.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.enquiries.*') ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="message-square-text" class="h-4 w-4 shrink-0"></i>
                    <span x-show="sidebarOpen">Customer Enquiries</span>
                </a>
            @endcan

            @can('reports.view')
                <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.reports.*') ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="bar-chart-3" class="h-4 w-4 shrink-0"></i>
                    <span x-show="sidebarOpen">Reports</span>
                </a>
            @endcan

            {{-- User Management Menu & Submenu --}}
            @can('users.view')
                <div>
                    <button type="button" @click="toggleGroup('users')"
                            class="flex w-full items-center justify-between gap-2 rounded-xl px-3 py-2.5 font-medium transition {{ $activeGroup === 'users' ? 'bg-slate-800 text-teal-300' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span class="flex items-center gap-3 truncate">
                            <i data-lucide="users" class="h-4 w-4 shrink-0"></i>
                            <span x-show="sidebarOpen" class="truncate">User Management</span>
                        </span>
                        <i x-show="sidebarOpen" data-lucide="chevron-down" class="h-4 w-4 shrink-0 transition-transform duration-200" :class="{ 'rotate-180': openGroup === 'users' }"></i>
                    </button>
                    <div x-show="sidebarOpen && openGroup === 'users'" x-cloak class="mt-1 ml-4 space-y-1 border-l border-slate-700/80 pl-3 text-[13px]">
                        <a href="{{ route('admin.users.index', ['filter' => 'admins']) }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.users.index') && request('filter') === 'admins' ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="shield-check" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Admin Users</span>
                        </a>
                        <a href="{{ route('admin.users.index', ['filter' => 'staff']) }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.users.index') && request('filter') === 'staff' ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="user-plus" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Staff Users</span>
                        </a>
                        <a href="{{ route('admin.users.roles') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.users.roles*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="user-cog" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Roles</span>
                        </a>
                        <a href="{{ route('admin.users.permissions') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.users.permissions') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="key-round" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Permissions</span>
                        </a>
                    </div>
                </div>
            @endcan

            @can('notifications.view')
                <a href="{{ route('admin.notifications.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.notifications.*') ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="bell" class="h-4 w-4 shrink-0"></i>
                    <span x-show="sidebarOpen">Notifications</span>
                </a>
            @endcan

            @can('activity_logs.view')
                <a href="{{ route('admin.activity-logs.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.activity-logs.*') ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="activity" class="h-4 w-4 shrink-0"></i>
                    <span x-show="sidebarOpen">Activity Logs</span>
                </a>
            @endcan

            {{-- System Settings Menu & Submenu --}}
            <div>
                <button type="button" @click="toggleGroup('settings')"
                        class="flex w-full items-center justify-between gap-2 rounded-xl px-3 py-2.5 font-medium transition {{ $activeGroup === 'settings' ? 'bg-slate-800 text-teal-300' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span class="flex items-center gap-3 truncate">
                        <i data-lucide="settings" class="h-4 w-4 shrink-0"></i>
                        <span x-show="sidebarOpen" class="truncate">System Settings</span>
                    </span>
                    <i x-show="sidebarOpen" data-lucide="chevron-down" class="h-4 w-4 shrink-0 transition-transform duration-200" :class="{ 'rotate-180': openGroup === 'settings' }"></i>
                </button>
                <div x-show="sidebarOpen && openGroup === 'settings'" x-cloak class="mt-1 ml-4 space-y-1 border-l border-slate-700/80 pl-3 text-[13px]">
                    @can('system_settings.view')
                        <a href="{{ route('admin.settings.general') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.settings.general*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="sliders-vertical" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>General Settings</span>
                        </a>
                        <a href="{{ route('admin.settings.email') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.settings.email') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="mail" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Email Settings</span>
                        </a>
                        <a href="{{ route('admin.settings.backups') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.settings.backups*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="database-backup" class="h-3.5 w-3.5 shrink-0"></i>
                            <span>Backup Settings</span>
                        </a>
                    @endcan
                    <a href="{{ route('admin.settings.profile') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 {{ request()->routeIs('admin.settings.profile*') ? 'bg-teal-600/20 text-teal-300 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="user-circle" class="h-3.5 w-3.5 shrink-0"></i>
                        <span>Profile Settings</span>
                    </a>
                </div>
            </div>
        </nav>
    </aside>

    {{-- Right Panel (Scrolls Independently from Left Sidebar) --}}
    <div class="flex flex-1 flex-col min-w-0 h-screen overflow-hidden print:h-auto print:overflow-visible">
        {{-- Top Header Bar (Pinned inside right panel) --}}
        <header class="z-30 flex h-16 shrink-0 items-center justify-between gap-4 border-b border-slate-200 bg-white px-4 sm:px-6 dark:border-slate-800 dark:bg-slate-900 no-print">
            <div class="flex items-center gap-3">
                <button type="button" @click="mobileSidebar = true" class="rounded-lg border border-slate-200 p-2 text-slate-600 lg:hidden dark:border-slate-700 dark:text-slate-300">
                    <i data-lucide="menu" class="h-5 w-5"></i>
                </button>
                <button type="button" @click="sidebarOpen = !sidebarOpen" class="hidden lg:inline-flex rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800" title="Toggle Sidebar">
                    <i data-lucide="panel-left" class="h-4 w-4"></i>
                </button>

                <form action="{{ route('admin.medicines.index') }}" method="GET" class="hidden md:flex items-center">
                    <div class="relative">
                        <i data-lucide="search" class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-slate-400"></i>
                        <input type="text" name="search" placeholder="Search medicine, code, generic..."
                               class="w-72 rounded-xl border border-slate-200 bg-slate-50 py-1.5 pl-9 pr-3 text-sm focus:border-teal-600 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>
                </form>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <a href="{{ route('home') }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-xl border border-teal-200 bg-teal-50 px-3 py-1.5 text-xs font-semibold text-teal-800 hover:bg-teal-100 dark:border-teal-800 dark:bg-teal-950/60 dark:text-teal-300">
                    <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                    <span class="hidden sm:inline">Website Preview</span>
                </a>

                {{-- Light/Dark Toggle --}}
                <button type="button" @click="toggleDark()" class="rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800" title="Toggle Light/Dark Mode">
                    <i x-show="!darkMode" data-lucide="moon" class="h-4 w-4"></i>
                    <i x-show="darkMode" x-cloak data-lucide="sun" class="h-4 w-4"></i>
                </button>

                {{-- Notification Centre --}}
                @can('notifications.view')
                    <div class="relative" x-data="{ open: false }">
                        <button type="button" @click="open = !open" class="relative rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                            <i data-lucide="bell" class="h-4 w-4"></i>
                            @if($alertBadgeCount > 0)
                                <span class="absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-rose-600 px-1 text-[10px] font-bold text-white">{{ $alertBadgeCount }}</span>
                            @endif
                        </button>
                        <div x-show="open" x-cloak @click.away="open = false" class="absolute right-0 mt-2 w-80 rounded-2xl border border-slate-200 bg-white p-3 shadow-xl dark:border-slate-700 dark:bg-slate-900">
                            <div class="flex items-center justify-between pb-2 border-b border-slate-100 dark:border-slate-800">
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Alerts & Reminders</span>
                                <a href="{{ route('admin.notifications.index') }}" class="text-xs font-semibold text-teal-700 hover:underline dark:text-teal-400">View All</a>
                            </div>
                            <div class="mt-2 max-h-72 space-y-2 overflow-y-auto">
                                @forelse(array_slice($liveAlerts, 0, 5) as $alert)
                                    <a href="{{ $alert['url'] }}" class="block rounded-xl border border-slate-100 bg-slate-50 p-2.5 text-xs hover:bg-teal-50 dark:border-slate-800 dark:bg-slate-800/70">
                                        <div class="font-semibold text-slate-900 dark:text-white">{{ $alert['title'] }}</div>
                                        <div class="mt-0.5 text-slate-500 dark:text-slate-400">{{ $alert['message'] }}</div>
                                    </a>
                                @empty
                                    <p class="py-4 text-center text-xs text-slate-500">All systems compliant and up to date.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                @endcan

                {{-- User Profile Dropdown --}}
                <div class="relative" x-data="{ open: false }">
                    <button type="button" @click="open = !open" class="flex items-center gap-2 rounded-xl border border-slate-200 px-2.5 py-1.5 text-left hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800">
                        <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-teal-700 text-xs font-bold text-white">
                            {{ strtoupper(substr($user?->name ?? 'A', 0, 1)) }}
                        </div>
                        <div class="hidden sm:block">
                            <div class="text-xs font-semibold leading-none">{{ \Illuminate\Support\Str::limit($user?->name ?? 'Admin', 18) }}</div>
                            <div class="mt-0.5 text-[10px] text-slate-500 dark:text-slate-400">{{ $user?->getRoleNames()->first() ?? 'Staff' }}</div>
                        </div>
                        <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-slate-400"></i>
                    </button>
                    <div x-show="open" x-cloak @click.away="open = false" class="absolute right-0 mt-2 w-48 rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg dark:border-slate-700 dark:bg-slate-900">
                        <a href="{{ route('admin.settings.profile') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium hover:bg-slate-100 dark:hover:bg-slate-800">
                            <i data-lucide="user" class="h-3.5 w-3.5"></i> My Profile
                        </a>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/50">
                                <i data-lucide="log-out" class="h-3.5 w-3.5"></i> Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- Independent Scrollable Right Workspace --}}
        <div class="flex flex-1 flex-col overflow-y-auto overscroll-contain print:overflow-visible">
            {{-- Breadcrumb & Page Title --}}
            <div class="border-b border-slate-200 bg-white px-4 py-3.5 sm:px-6 dark:border-slate-800 dark:bg-slate-900/60 no-print">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <nav class="flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-teal-700">Admin</a>
                            @hasSection('breadcrumb')
                                <span>/</span>
                                @yield('breadcrumb')
                            @endif
                        </nav>
                        <h1 class="mt-0.5 text-lg font-bold text-slate-900 dark:text-white">@yield('heading', 'Dashboard')</h1>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        @yield('actions')
                    </div>
                </div>
            </div>

            {{-- Main Content Area --}}
            <main class="flex-1 p-4 sm:p-6">
                <x-flash-messages />
                @yield('content')
            </main>

            <footer class="border-t border-slate-200 bg-white px-6 py-3 text-xs text-slate-500 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400 no-print">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span>{{ $profile?->pharmacy_name ?? 'Pharmacy System' }} • Administration Panel</span>
                    <span>Developed by <a href="https://www.codebitsflow.com" target="_blank" class="font-semibold text-teal-700 hover:underline dark:text-teal-400">CodeBitsFlow Software Solutions Pvt. Ltd.</a></span>
                </div>
            </footer>
        </div>
    </div>
</div>

@stack('scripts')
</body>
</html>
