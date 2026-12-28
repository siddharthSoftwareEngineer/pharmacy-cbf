@extends('layouts.admin')

@section('title', 'Enquiry '.$enquiry->reference_number)
@section('heading', 'Enquiry Details: '.$enquiry->reference_number)
@section('breadcrumb')
    <a href="{{ route('admin.enquiries.index') }}">Enquiries</a> / <span class="font-semibold">{{ $enquiry->reference_number }}</span>
@endsection

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-7 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4 dark:border-slate-800 dark:bg-slate-900">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-bold">{{ $enquiry->subject }}</h2>
            <x-status-badge :status="$enquiry->status" />
        </div>
        <dl class="grid gap-3 sm:grid-cols-2 text-xs border-y border-slate-100 py-4 dark:border-slate-800">
            <div><dt class="text-slate-500">Full Name</dt><dd class="font-semibold">{{ $enquiry->full_name }}</dd></div>
            <div><dt class="text-slate-500">Mobile Number</dt><dd class="font-semibold">{{ $enquiry->mobile_number }}</dd></div>
            <div><dt class="text-slate-500">Email</dt><dd>{{ $enquiry->email ?: '—' }}</dd></div>
            <div><dt class="text-slate-500">Submitted At</dt><dd>{{ $enquiry->created_at?->format('d M Y, h:i A') }}</dd></div>
        </dl>
        <div class="text-sm leading-relaxed">{{ $enquiry->message }}</div>

        <form method="POST" action="{{ route('admin.enquiries.status', $enquiry) }}" class="flex items-center gap-3 pt-4 border-t border-slate-100 dark:border-slate-800">
            @csrf @method('PUT')
            <select name="status" class="rounded-xl border px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-800">
                @foreach(['new', 'contacted', 'resolved', 'archived'] as $st)
                    <option value="{{ $st }}" @selected($enquiry->status === $st)>Mark as {{ ucfirst($st) }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-teal-700 px-4 py-2 text-xs font-semibold text-white">Update Status</button>
        </form>
    </div>

    <div class="lg:col-span-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4 dark:border-slate-800 dark:bg-slate-900">
        <h3 class="text-sm font-bold">Internal Staff Notes</h3>
        <form method="POST" action="{{ route('admin.enquiries.notes.store', $enquiry) }}" class="space-y-2">
            @csrf
            <textarea name="note" rows="3" required placeholder="Add follow-up note..." class="w-full rounded-xl border px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-800"></textarea>
            <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white">Add Note</button>
        </form>
        <div class="space-y-2 pt-2">
            @foreach($enquiry->notes as $note)
                <div class="rounded-xl bg-slate-50 p-3 text-xs dark:bg-slate-800">
                    <div class="font-semibold">{{ $note->author?->name ?? 'Staff' }} • <span class="text-slate-400 font-normal">{{ $note->created_at?->diffForHumans() }}</span></div>
                    <p class="mt-1">{{ $note->note }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
