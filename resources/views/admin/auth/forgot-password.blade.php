<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-100 px-4">
    <div class="w-full max-w-md rounded-3xl border border-slate-200 bg-white p-8 shadow-xl">
        <h1 class="text-xl font-bold text-slate-900">Forgot Admin Password</h1>
        <p class="mt-1 text-xs text-slate-500">Enter your staff email address to receive a password reset link.</p>

        <div class="mt-4"><x-flash-messages /></div>

        <form method="POST" action="{{ route('admin.password.email') }}" class="mt-4 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm">
            </div>
            <button type="submit" class="w-full rounded-xl bg-teal-700 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">Send Reset Link</button>
        </form>
        <div class="mt-4 text-center text-xs">
            <a href="{{ route('admin.login') }}" class="font-semibold text-teal-700 hover:underline">&larr; Back to Login</a>
        </div>
    </div>
</body>
</html>
