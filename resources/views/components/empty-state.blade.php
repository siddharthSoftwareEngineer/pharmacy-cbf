@props(['title' => 'No records found', 'message' => 'There are currently no items matching your criteria.', 'icon' => 'inbox', 'actionUrl' => null, 'actionText' => null])

<div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white/80 px-6 py-12 text-center dark:border-slate-700 dark:bg-slate-900/60">
    <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-teal-50 text-teal-700 dark:bg-teal-950/60 dark:text-teal-300">
        <i data-lucide="{{ $icon }}" class="h-7 w-7"></i>
    </div>
    <h3 class="text-base font-semibold text-slate-900 dark:text-white">{{ $title }}</h3>
    <p class="mt-1 max-w-md text-sm text-slate-500 dark:text-slate-400">{{ $message }}</p>
    @if($actionUrl && $actionText)
        <a href="{{ $actionUrl }}" class="mt-5 inline-flex items-center gap-2 rounded-xl brand-bg px-4 py-2 text-sm font-semibold text-white shadow-sm hover:opacity-95">
            {{ $actionText }}
        </a>
    @endif
</div>
