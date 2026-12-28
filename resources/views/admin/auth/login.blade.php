<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-100 px-4 py-10">
    <div class="w-full max-w-md rounded-3xl border border-slate-200 bg-white p-8 shadow-xl">
        <div class="text-center">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-700 text-white shadow-md">
                <i data-lucide="shield-plus" class="h-6 w-6"></i>
            </div>
            <h1 class="mt-4 text-2xl font-extrabold text-slate-900">Pharmacy Admin Sign In</h1>
            <p class="mt-1 text-xs text-slate-500">Authorized pharmacy staff access only. Public registration is disabled.</p>
        </div>

        <div class="mt-6">
            <x-flash-messages />
        </div>

        <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-4 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="mt-1 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700">Password</label>
                <input type="password" name="password" required
                       class="mt-1 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-teal-700">
                    Remember me
                </label>
                <a href="{{ route('admin.password.request') }}" class="font-semibold text-teal-700 hover:underline">Forgot password?</a>
            </div>

            <button type="submit" class="w-full rounded-xl bg-teal-700 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-teal-800 transition">
                Sign In to Admin Panel
            </button>
        </form>

        <div class="mt-6 border-t border-slate-100 pt-4 text-center text-xs text-slate-500">
            <a href="{{ route('home') }}" class="font-semibold text-slate-700 hover:text-teal-700">&larr; Back to Public Pharmacy Website</a>
        </div>
    </div>
</body>
</html>
