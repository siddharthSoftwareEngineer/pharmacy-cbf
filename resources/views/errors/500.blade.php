<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 Server Error | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-50 px-4 text-slate-800">
    <div class="max-w-md rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-lg">
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-rose-50 text-rose-600">
            <i data-lucide="server-crash" class="h-7 w-7"></i>
        </div>
        <p class="text-xs font-bold uppercase tracking-widest text-rose-600">Error 500</p>
        <h1 class="mt-2 text-2xl font-bold text-slate-900">Something Went Wrong</h1>
        <p class="mt-2 text-sm text-slate-600">We encountered an unexpected technical issue while loading this page. Please try again shortly.</p>
        <div class="mt-6 flex justify-center">
            <a href="{{ url('/') }}" class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Return Home</a>
        </div>
    </div>
</body>
</html>
