@props(['status', 'label' => null])

@php
    $map = [
        'in_stock' => ['bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/50 dark:text-emerald-300 dark:border-emerald-800', 'In Stock'],
        'low_stock' => ['bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/50 dark:text-amber-300 dark:border-amber-800', 'Low Stock'],
        'out_of_stock' => ['bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/50 dark:text-rose-300 dark:border-rose-800', 'Out of Stock'],
        'complete' => ['bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/50 dark:text-emerald-300 dark:border-emerald-800', 'Complete'],
        'incomplete' => ['bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/50 dark:text-rose-300 dark:border-rose-800', 'Incomplete'],
        'update_required' => ['bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/50 dark:text-amber-300 dark:border-amber-800', 'Update Required'],
        'not_applicable' => ['bg-slate-100 text-slate-600 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700', 'Not Applicable'],
        'active' => ['bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/50 dark:text-emerald-300 dark:border-emerald-800', 'Active'],
        'expiring_soon' => ['bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/50 dark:text-amber-300 dark:border-amber-800', 'Expiring Soon'],
        'expired' => ['bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/50 dark:text-rose-300 dark:border-rose-800', 'Expired'],
        'archived' => ['bg-slate-100 text-slate-600 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700', 'Archived'],
        'new' => ['bg-sky-50 text-sky-700 border-sky-200 dark:bg-sky-950/50 dark:text-sky-300 dark:border-sky-800', 'New'],
        'contacted' => ['bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/50 dark:text-amber-300 dark:border-amber-800', 'Contacted'],
        'resolved' => ['bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/50 dark:text-emerald-300 dark:border-emerald-800', 'Resolved'],
        'completed' => ['bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/50 dark:text-emerald-300 dark:border-emerald-800', 'Completed'],
        'processing' => ['bg-sky-50 text-sky-700 border-sky-200', 'Processing'],
        'pending' => ['bg-slate-100 text-slate-700 border-slate-200', 'Pending'],
        'failed' => ['bg-rose-50 text-rose-700 border-rose-200', 'Failed'],
    ];

    [$classes, $defaultLabel] = $map[$status] ?? ['bg-slate-100 text-slate-700 border-slate-200', ucfirst(str_replace('_', ' ', (string) $status))];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-semibold {$classes}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
    {{ $label ?? $defaultLabel }}
</span>
