@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('heading', 'Pharmacy Overview & Compliance Dashboard')
@section('breadcrumb')
    <span class="font-semibold text-slate-700 dark:text-slate-200">Dashboard</span>
@endsection

@section('actions')
    @can('medicines.create')
        <a href="{{ route('admin.medicines.create') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-teal-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-teal-800">
            <i data-lucide="plus" class="h-4 w-4"></i> Add Medicine
        </a>
    @endcan
    @can('inventory.edit')
        <a href="{{ route('admin.inventory.bulk-update') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
            <i data-lucide="boxes" class="h-4 w-4"></i> Update Stock
        </a>
    @endcan
@endsection

@section('content')
<div class="space-y-6">
    {{-- Primary KPI Grid --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Medicines</span>
                <span class="rounded-xl bg-teal-50 p-2 text-teal-700 dark:bg-teal-950/60 dark:text-teal-300"><i data-lucide="pill" class="h-4 w-4"></i></span>
            </div>
            <div class="mt-2 text-3xl font-extrabold">{{ number_format($stats['total_medicines']) }}</div>
            <div class="mt-2 flex gap-3 text-xs text-slate-500">
                <span class="text-emerald-600 font-semibold">{{ $stats['available_medicines'] }} Available</span>
                <span>•</span>
                <span class="text-rose-600 font-semibold">{{ $stats['out_of_stock'] }} Out of Stock</span>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Stock Alerts</span>
                <span class="rounded-xl bg-amber-50 p-2 text-amber-600 dark:bg-amber-950/60 dark:text-amber-300"><i data-lucide="alert-triangle" class="h-4 w-4"></i></span>
            </div>
            <div class="mt-2 text-3xl font-extrabold">{{ number_format($stats['pending_updates']) }}</div>
            <div class="mt-2 flex gap-3 text-xs text-slate-500">
                <span class="text-amber-600 font-semibold">{{ $stats['low_stock'] }} Low Stock</span>
                <span>•</span>
                <span class="text-rose-600 font-semibold">{{ $stats['out_of_stock'] }} Out</span>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Catalog & Team</span>
                <span class="rounded-xl bg-sky-50 p-2 text-sky-700 dark:bg-sky-950/60 dark:text-sky-300"><i data-lucide="layers" class="h-4 w-4"></i></span>
            </div>
            <div class="mt-2 text-sm font-semibold space-y-1">
                <div class="flex justify-between"><span>Categories / Manufacturers</span><span>{{ $stats['total_categories'] }} / {{ $stats['total_manufacturers'] }}</span></div>
                <div class="flex justify-between"><span>Pharmacists / Drug Licences</span><span>{{ $stats['total_pharmacists'] }} / {{ $stats['total_licences'] }}</span></div>
                <div class="flex justify-between"><span>Customer Enquiries (New)</span><span>{{ $stats['total_enquiries'] }} ({{ $stats['new_enquiries'] }})</span></div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Regulatory Completeness</span>
                <span class="rounded-xl bg-emerald-50 p-2 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300"><i data-lucide="clipboard-check" class="h-4 w-4"></i></span>
            </div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold">{{ $stats['compliance_percentage'] }}%</span>
                <span class="text-xs text-slate-500">{{ $stats['compliance_complete'] }}/{{ $stats['compliance_total'] }} checks</span>
            </div>
            <div class="mt-2 h-2 w-full rounded-full bg-slate-100 dark:bg-slate-800">
                <div class="h-2 rounded-full bg-teal-600" style="width: {{ $stats['compliance_percentage'] }}%"></div>
            </div>
        </div>
    </div>

    {{-- Inventory Schedule Strip + Quick Actions --}}
    <div class="grid gap-4 lg:grid-cols-12">
        <div class="lg:col-span-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-sm font-bold text-slate-900 dark:text-white">Inventory Schedule Status</h2>
            <dl class="mt-3 space-y-2 text-xs">
                <div class="flex justify-between">
                    <dt class="text-slate-500">Last Inventory Update</dt>
                    <dd class="font-semibold">{{ $profile?->last_inventory_updated_at?->format('d M Y, h:i A') ?? 'Not recorded' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-500">Last Confirmed Weekly Review</dt>
                    <dd class="font-semibold">{{ $profile?->last_inventory_reviewed_at?->format('d M Y, h:i A') ?? 'Pending' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-500">Next Scheduled Review</dt>
                    <dd class="font-semibold {{ $profile?->next_inventory_review_at?->isPast() ? 'text-rose-600' : 'text-teal-700 dark:text-teal-400' }}">
                        {{ $profile?->next_inventory_review_at?->format('d M Y') ?? 'Not scheduled' }}
                    </dd>
                </div>
            </dl>
        </div>

        <div class="lg:col-span-7 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-sm font-bold text-slate-900 dark:text-white">Quick Actions</h2>
            <div class="mt-3 flex flex-wrap gap-2">
                @can('medicines.create')<a href="{{ route('admin.medicines.create') }}" class="rounded-xl bg-teal-50 px-3 py-2 text-xs font-semibold text-teal-800 hover:bg-teal-100 dark:bg-teal-950/60 dark:text-teal-300">+ Add Medicine</a>@endcan
                @can('medicines.import')<a href="{{ route('admin.imports.upload', 'medicines') }}" class="rounded-xl bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200">Import Medicines</a>@endcan
                @can('inventory.edit')<a href="{{ route('admin.inventory.bulk-update') }}" class="rounded-xl bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200">Update Stock</a>@endcan
                @can('pharmacists.create')<a href="{{ route('admin.pharmacists.create') }}" class="rounded-xl bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200">Add Pharmacist</a>@endcan
                @can('drug_licences.create')<a href="{{ route('admin.licences.create') }}" class="rounded-xl bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200">Add Drug Licence</a>@endcan
                @can('qr_codes.view')<a href="{{ route('admin.qr-codes.index') }}" class="rounded-xl bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200">Download QR Code</a>@endcan
                <a href="{{ route('home') }}" target="_blank" class="rounded-xl bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800">View Website</a>
            </div>
        </div>
    </div>

    {{-- Dashboard Charts --}}
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <h3 class="text-sm font-bold">Medicine Stock Availability</h3>
            <div class="mt-4 h-64"><canvas id="stockChart"></canvas></div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <h3 class="text-sm font-bold">Medicine Category Distribution</h3>
            <div class="mt-4 h-64"><canvas id="categoryChart"></canvas></div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <h3 class="text-sm font-bold">Recent Inventory Updates (14 Days)</h3>
            <div class="mt-4 h-64"><canvas id="trendChart"></canvas></div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <h3 class="text-sm font-bold">Customer Enquiry Statistics</h3>
            <div class="mt-4 h-64"><canvas id="enquiryChart"></canvas></div>
        </div>
    </div>

    {{-- Alerts & Recent Activity --}}
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <h3 class="text-sm font-bold">Compliance & Inventory Alerts</h3>
            <div class="mt-4 space-y-2.5">
                @forelse($alerts as $alert)
                    <a href="{{ $alert['url'] }}" class="flex items-start justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50 p-3 text-xs hover:border-teal-300 dark:border-slate-800 dark:bg-slate-800/60">
                        <div>
                            <div class="font-bold text-slate-900 dark:text-white">{{ $alert['title'] }}</div>
                            <div class="mt-0.5 text-slate-500">{{ $alert['message'] }}</div>
                        </div>
                        <span class="shrink-0 font-semibold text-teal-700 dark:text-teal-400">Open &rarr;</span>
                    </a>
                @empty
                    <p class="text-xs text-slate-500 py-4">No active alerts.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold">Recent Administrative Activity</h3>
                @can('activity_logs.view')
                    <a href="{{ route('admin.activity-logs.index') }}" class="text-xs font-semibold text-teal-700 hover:underline">View All</a>
                @endcan
            </div>
            <div class="mt-4 space-y-2">
                @forelse($recentLogs as $log)
                    <div class="flex items-center justify-between border-b border-slate-100 pb-2 text-xs dark:border-slate-800">
                        <div>
                            <span class="font-semibold">{{ $log->user_name }}</span>
                            <span class="text-slate-500">{{ str_replace('_', ' ', $log->action) }}</span>
                            @if($log->subject_label)<span class="font-medium text-teal-700 dark:text-teal-400">({{ $log->subject_label }})</span>@endif
                        </div>
                        <span class="text-slate-400 shrink-0">{{ $log->performed_at?->diffForHumans() }}</span>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-4">No activity recorded yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const charts = @json($charts);

    new window.Chart(document.getElementById('stockChart'), {
        type: 'doughnut',
        data: {
            labels: charts.stock_labels,
            datasets: [{ data: charts.stock_values, backgroundColor: ['#0F766E', '#F59E0B', '#E11D48'] }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    new window.Chart(document.getElementById('categoryChart'), {
        type: 'bar',
        data: {
            labels: charts.category_labels,
            datasets: [{ label: 'Medicines', data: charts.category_values, backgroundColor: '#0F766E', borderRadius: 6 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });

    new window.Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: charts.trend_labels,
            datasets: [{ label: 'Stock Updates', data: charts.trend_values, borderColor: '#0F2942', backgroundColor: 'rgba(15,118,110,0.15)', fill: true, tension: 0.35 }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    new window.Chart(document.getElementById('enquiryChart'), {
        type: 'bar',
        data: {
            labels: charts.enquiry_labels,
            datasets: [{ label: 'Enquiries', data: charts.enquiry_values, backgroundColor: ['#0284C7', '#F59E0B', '#10B981', '#64748B'], borderRadius: 6 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });
});
</script>
@endpush
