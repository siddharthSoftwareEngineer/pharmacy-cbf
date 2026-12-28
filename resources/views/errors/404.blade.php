<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 Not Found | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-50 px-4 text-slate-800">
    <div class="max-w-md rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-lg">
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-teal-50 text-teal-700">
            <i data-lucide="search-x" class="h-7 w-7"></i>
        </div>
        <p class="text-xs font-bold uppercase tracking-widest text-teal-700">Error 404</p>
        <h1 class="mt-2 text-2xl font-bold text-slate-900">Page Not Found</h1>
        <p class="mt-2 text-sm text-slate-600">The medicine, page, or disclosure record you are looking for could not be found.</p>
        <div class="mt-6 flex justify-center gap-3">
            <a href="{{ url('/') }}" class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Back to Home</a>
            <a href="{{ route('medicines.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Browse Medicines</a>
        </div>
    </div>
</body>
</html>
