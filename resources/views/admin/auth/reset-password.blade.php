<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Set New Password | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-100 px-4">
    <div class="w-full max-w-md rounded-3xl border border-slate-200 bg-white p-8 shadow-xl">
        <h1 class="text-xl font-bold text-slate-900">Set New Password</h1>
        <div class="mt-4"><x-flash-messages /></div>
        <form method="POST" action="{{ route('admin.password.update') }}" class="mt-4 space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label class="block text-xs font-semibold text-slate-700">Email</label>
                <input type="email" name="email" value="{{ old('email', $email) }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700">New Password</label>
                <input type="password" name="password" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700">Confirm Password</label>
                <input type="password" name="password_confirmation" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="w-full rounded-xl bg-teal-700 py-2.5 text-sm font-semibold text-white">Reset Password</button>
        </form>
    </div>
</body>
</html>
