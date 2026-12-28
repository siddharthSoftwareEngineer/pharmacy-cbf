@extends('layouts.admin')

@section('title', 'Regulatory Information Checklist')
@section('heading', 'Regulatory Information Completeness Checklist')
@section('breadcrumb')
    <span>Regulatory Information</span> / <span class="font-semibold">Checklist</span>
@endsection

@section('content')
<div class="space-y-6">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold">Information Completeness Score: {{ $evaluation['percentage'] }}%</h2>
                <p class="mt-1 text-xs text-slate-500">
                    {{ $evaluation['complete_count'] }} of {{ $evaluation['total_applicable'] }} applicable disclosures complete.
                    This checklist tracks informational completeness and does not imply government certification or approval; verify requirements against official UP FSDA directives.
                </p>
            </div>
            <div class="h-3 w-48 rounded-full bg-slate-100 dark:bg-slate-800">
                <div class="h-3 rounded-full bg-teal-600" style="width: {{ $evaluation['percentage'] }}%"></div>
            </div>
        </div>
    </div>

    <div class="space-y-4">
        @foreach($evaluation['items'] as $item)
            @php $req = $item['requirement']; $rec = $item['record']; @endphp
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-semibold text-teal-700">{{ $req->category }}</span>
                            <span class="rounded bg-slate-100 px-2 py-0.5 text-[10px] uppercase font-bold text-slate-600 dark:bg-slate-800 dark:text-slate-300">{{ $req->applicability }}</span>
                        </div>
                        <h3 class="mt-1 text-base font-bold">{{ $req->requirement_name }}</h3>
                        <p class="mt-1 text-xs text-slate-500">{{ $req->description }}</p>
                        @if($req->official_reference_url)
                            <a href="{{ $req->official_reference_url }}" target="_blank" class="mt-1 inline-block text-[11px] text-sky-700 hover:underline">Official Reference Link &rarr;</a>
                        @endif
                    </div>
                    <x-status-badge :status="$item['effective_status']" />
                </div>

                @can('regulatory.edit')
                    <form method="POST" action="{{ route('admin.regulatory.checklist.update', $req) }}" class="mt-4 grid gap-3 border-t border-slate-100 pt-4 sm:grid-cols-4 dark:border-slate-800">
                        @csrf
                        @method('PUT')
                        <select name="verification_status" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-800">
                            @foreach(['complete' => 'Complete', 'incomplete' => 'Incomplete', 'update_required' => 'Update Required', 'not_applicable' => 'Not Applicable'] as $k => $v)
                                <option value="{{ $k }}" @selected($rec->verification_status === $k)>{{ $v }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="notes" value="{{ $rec->notes }}" placeholder="Verification notes..." class="sm:col-span-2 rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-800">
                        <button type="submit" class="rounded-xl bg-teal-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-teal-800">Save Status</button>
                    </form>
                @endcan
            </div>
        @endforeach
    </div>
</div>
@endsection
