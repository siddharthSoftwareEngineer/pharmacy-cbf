@extends('layouts.admin')

@section('title', 'FAQs Management')
@section('heading', 'Frequently Asked Questions Management')
@section('breadcrumb')
    <span>Website Management</span> / <span class="font-semibold">FAQs</span>
@endsection

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <h2 class="text-sm font-bold">Add FAQ</h2>
        <form method="POST" action="{{ route('admin.cms.faqs.store') }}" class="mt-4 space-y-3">
            @csrf
            <input type="text" name="category" value="General" required placeholder="Category" class="w-full rounded-xl border px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-800">
            <input type="text" name="question" required placeholder="Question *" class="w-full rounded-xl border px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <textarea name="answer" rows="4" required placeholder="Answer *" class="w-full rounded-xl border px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-800"></textarea>
            <div class="flex items-center justify-between text-xs">
                <label><input type="checkbox" name="is_published" value="1" checked> Published</label>
                <input type="number" name="display_order" value="0" class="w-20 rounded-lg border px-2 py-1">
            </div>
            <button type="submit" class="w-full rounded-xl bg-teal-700 py-2 text-xs font-semibold text-white">Add FAQ</button>
        </form>
    </div>

    <div class="lg:col-span-8 space-y-3">
        @foreach($faqs as $faq)
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                <form method="POST" action="{{ route('admin.cms.faqs.update', $faq) }}" class="space-y-2">
                    @csrf @method('PUT')
                    <div class="flex gap-2">
                        <input type="text" name="category" value="{{ $faq->category }}" class="w-36 rounded-lg border px-2 py-1 text-xs dark:border-slate-700 dark:bg-slate-800">
                        <input type="text" name="question" value="{{ $faq->question }}" class="flex-1 rounded-lg border px-2 py-1 text-xs font-semibold dark:border-slate-700 dark:bg-slate-800">
                        <input type="number" name="display_order" value="{{ $faq->display_order }}" class="w-16 rounded-lg border px-2 py-1 text-xs dark:border-slate-700 dark:bg-slate-800">
                    </div>
                    <textarea name="answer" rows="2" class="w-full rounded-lg border px-2 py-1 text-xs dark:border-slate-700 dark:bg-slate-800">{{ $faq->answer }}</textarea>
                    <div class="flex items-center justify-between text-xs">
                        <label><input type="checkbox" name="is_published" value="1" @checked($faq->is_published)> Published</label>
                        <div class="space-x-2">
                            <button class="rounded-lg bg-teal-700 px-3 py-1 font-semibold text-white">Save</button>
                            <button type="submit" form="del-faq-{{ $faq->id }}" class="text-rose-600 font-semibold">Delete</button>
                        </div>
                    </div>
                </form>
                <form id="del-faq-{{ $faq->id }}" method="POST" action="{{ route('admin.cms.faqs.delete', $faq) }}">@csrf @method('DELETE')</form>
            </div>
        @endforeach
        {{ $faqs->links() }}
    </div>
</div>
@endsection
