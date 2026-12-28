@if (session('success'))
    <div x-data="{ show: true }" x-show="show" class="mb-5 flex items-start justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-sm dark:border-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-200">
        <div class="flex items-center gap-2.5">
            <i data-lucide="check-circle-2" class="h-5 w-5 shrink-0 text-emerald-600 dark:text-emerald-400"></i>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" @click="show = false" class="text-emerald-600 hover:text-emerald-900 dark:text-emerald-400">
            <i data-lucide="x" class="h-4 w-4"></i>
        </button>
    </div>
@endif

@if (session('error'))
    <div x-data="{ show: true }" x-show="show" class="mb-5 flex items-start justify-between gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-sm dark:border-rose-800 dark:bg-rose-950/60 dark:text-rose-200">
        <div class="flex items-center gap-2.5">
            <i data-lucide="alert-circle" class="h-5 w-5 shrink-0 text-rose-600 dark:text-rose-400"></i>
            <span>{{ session('error') }}</span>
        </div>
        <button type="button" @click="show = false" class="text-rose-600 hover:text-rose-900 dark:text-rose-400">
            <i data-lucide="x" class="h-4 w-4"></i>
        </button>
    </div>
@endif

@if ($errors->any())
    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-sm dark:border-rose-800 dark:bg-rose-950/60 dark:text-rose-200">
        <div class="flex items-center gap-2 font-semibold">
            <i data-lucide="alert-triangle" class="h-4 w-4 text-rose-600"></i>
            <span>Please review the following errors:</span>
        </div>
        <ul class="mt-2 list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
