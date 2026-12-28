@extends('layouts.admin')

@section('title', 'Regulatory Settings')
@section('heading', 'Regulatory & Public Pricing Disclosure Settings')
@section('breadcrumb')
    <span>Regulatory Information</span> / <span class="font-semibold">Regulatory Settings</span>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.regulatory.settings.update') }}" class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4 dark:border-slate-800 dark:bg-slate-900">
    @csrf
    @method('PUT')
    <p class="text-xs text-slate-500">Configure which medicine quantity and pricing columns appear on public pages according to your pharmacy type (retail vs hospital pharmacy) and verified UP FSDA directives.</p>

    <div class="space-y-3 text-sm">
        @foreach($settings as $setting)
            <label class="flex items-center justify-between rounded-xl border border-slate-200 p-3 dark:border-slate-700">
                <span class="font-medium">{{ $setting->label }}</span>
                <input type="checkbox" name="{{ $setting->key }}" value="1" @checked($setting->value === '1') class="h-4 w-4 accent-teal-700">
            </label>
        @endforeach
    </div>

    <div class="pt-2">
        <button type="submit" class="rounded-xl bg-teal-700 px-5 py-2.5 text-xs font-semibold text-white hover:bg-teal-800">Save Regulatory Settings</button>
    </div>
</form>
@endsection
