@extends('layouts.admin')

@section('title', 'Footer Settings')
@section('heading', 'Website Footer & Attribution Settings')
@section('breadcrumb')
    <span>Website Management</span> / <span class="font-semibold">Footer Settings</span>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.cms.footer.update') }}" class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4 dark:border-slate-800 dark:bg-slate-900">
    @csrf @method('PUT')
    <div>
        <label class="block text-xs font-semibold">Developer Attribution Text *</label>
        <input type="text" name="footer_text" value="{{ $settings['footer_text']?->value ?? 'Designed & Developed by CodeBitsFlow Software Solutions Pvt. Ltd.' }}" required class="mt-1 w-full rounded-xl border px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
    </div>
    <label class="inline-flex items-center gap-2 text-xs font-semibold">
        <input type="checkbox" name="show_codebitsflow_branding" value="1" @checked(($settings['show_codebitsflow_branding']?->value ?? '1') === '1')>
        Display CodeBitsFlow Software Solutions Pvt. Ltd. Branding in Footer
    </label>
    <div>
        <button type="submit" class="rounded-xl bg-teal-700 px-6 py-2.5 text-xs font-semibold text-white">Save Footer Settings</button>
    </div>
</form>
@endsection
