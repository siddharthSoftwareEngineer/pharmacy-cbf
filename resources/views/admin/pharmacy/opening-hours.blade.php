@extends('layouts.admin')

@section('title', 'Opening Hours')
@section('heading', 'Pharmacy Opening Hours')
@section('breadcrumb')
    <span>Pharmacy Management</span> / <span class="font-semibold">Opening Hours</span>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.pharmacy.opening-hours.update') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900">
    @csrf
    @method('PUT')
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
            <thead class="text-left text-xs font-semibold uppercase text-slate-500">
                <tr>
                    <th class="py-2 pr-4">Day</th>
                    <th class="py-2 pr-4">Opening Time</th>
                    <th class="py-2 pr-4">Closing Time</th>
                    <th class="py-2 pr-4">24 Hours</th>
                    <th class="py-2 pr-4">Closed</th>
                    <th class="py-2">Notes</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach($profile->openingHours as $idx => $hour)
                    <tr>
                        <td class="py-3 pr-4 font-semibold">
                            {{ $hour->day_label }}
                            <input type="hidden" name="hours[{{ $idx }}][id]" value="{{ $hour->id }}">
                        </td>
                        <td class="py-3 pr-4">
                            <input type="time" name="hours[{{ $idx }}][open_time]" value="{{ $hour->open_time ? substr($hour->open_time, 0, 5) : '' }}" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-800">
                        </td>
                        <td class="py-3 pr-4">
                            <input type="time" name="hours[{{ $idx }}][close_time]" value="{{ $hour->close_time ? substr($hour->close_time, 0, 5) : '' }}" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-800">
                        </td>
                        <td class="py-3 pr-4">
                            <input type="checkbox" name="hours[{{ $idx }}][is_24_hours]" value="1" @checked($hour->is_24_hours)>
                        </td>
                        <td class="py-3 pr-4">
                            <input type="checkbox" name="hours[{{ $idx }}][is_closed]" value="1" @checked($hour->is_closed)>
                        </td>
                        <td class="py-3">
                            <input type="text" name="hours[{{ $idx }}][notes]" value="{{ $hour->notes }}" placeholder="Optional note" class="w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-800">
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-5 flex justify-end">
        <button type="submit" class="rounded-xl bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">Save Opening Hours</button>
    </div>
</form>
@endsection
