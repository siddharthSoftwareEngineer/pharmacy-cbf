@extends('layouts.admin')

@section('title', 'Notifications')
@section('heading', 'Notification Centre')
@section('breadcrumb')
    <span class="font-semibold">Notifications</span>
@endsection

@section('actions')
    <form method="POST" action="{{ route('admin.notifications.read-all') }}">@csrf<button class="rounded-xl bg-teal-700 px-3.5 py-2 text-xs font-semibold text-white">Mark All Read</button></form>
@endsection

@section('content')
<div class="space-y-6">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <h2 class="text-sm font-bold">Live System & Compliance Alerts</h2>
        <div class="mt-3 grid gap-3 sm:grid-cols-2">
            @forelse($liveAlerts as $alert)
                <a href="{{ $alert['url'] }}" class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-xs hover:border-teal-400 dark:border-slate-700 dark:bg-slate-800">
                    <div class="font-bold">{{ $alert['title'] }}</div>
                    <div class="mt-0.5 text-slate-500">{{ $alert['message'] }}</div>
                </a>
            @empty
                <p class="text-xs text-slate-500">All inventory reviews, stock levels, and regulatory checklists are up to date.</p>
            @endforelse
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <h2 class="text-sm font-bold">Notification History</h2>
        <div class="mt-3 divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($notifications as $n)
                <div class="flex items-center justify-between gap-4 py-3 text-xs">
                    <div>
                        <div class="font-semibold {{ $n->read_at ? 'text-slate-500' : 'text-slate-900 dark:text-white' }}">{{ $n->data['title'] ?? 'Alert' }}</div>
                        <div class="text-slate-500">{{ $n->data['message'] ?? '' }}</div>
                        <div class="text-[11px] text-slate-400">{{ $n->created_at->diffForHumans() }}</div>
                    </div>
                    @if(! $n->read_at)
                        <form method="POST" action="{{ route('admin.notifications.read', $n->id) }}">@csrf<button class="rounded-lg border px-2.5 py-1 font-semibold hover:bg-slate-50">Mark Read</button></form>
                    @endif
                </div>
            @empty
                <p class="py-6 text-center text-xs text-slate-500">No stored notifications yet.</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $notifications->links() }}</div>
    </div>
</div>
@endsection
