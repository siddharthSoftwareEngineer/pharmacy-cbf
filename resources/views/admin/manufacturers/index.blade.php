@extends('layouts.admin')

@section('title', 'Manufacturers')
@section('heading', 'Pharmaceutical Manufacturers')
@section('breadcrumb')
    <span>Medicine Management</span> / <span class="font-semibold">Manufacturers</span>
@endsection

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <h2 class="text-sm font-bold">Add Manufacturer</h2>
        <form method="POST" action="{{ route('admin.manufacturers.store') }}" class="mt-4 space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold">Manufacturer Name *</label>
                <input type="text" name="name" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Short Name</label>
                <input type="text" name="short_name" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Country</label>
                <input type="text" name="country" value="India" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <label class="inline-flex items-center gap-2 text-xs"><input type="checkbox" name="is_active" value="1" checked> Active</label>
            <button type="submit" class="w-full rounded-xl bg-teal-700 py-2 text-xs font-semibold text-white">Add Manufacturer</button>
        </form>
    </div>

    <div class="lg:col-span-8 space-y-4">
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search manufacturers..." class="flex-1 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900">
            <button class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white">Search</button>
        </form>

        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
                    <tr>
                        <th class="px-4 py-3">Manufacturer</th>
                        <th class="px-4 py-3">Brands / Medicines</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach($manufacturers as $mfg)
                        <tr x-data="{ editing: false }">
                            <td class="px-4 py-3">
                                <div x-show="!editing">
                                    <div class="font-semibold">{{ $mfg->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $mfg->short_name }} • {{ $mfg->country }}</div>
                                </div>
                                <form x-show="editing" x-cloak method="POST" action="{{ route('admin.manufacturers.update', $mfg) }}" class="flex flex-wrap gap-2">
                                    @csrf @method('PUT')
                                    <input type="text" name="name" value="{{ $mfg->name }}" class="rounded-lg border px-2 py-1 text-xs">
                                    <input type="text" name="short_name" value="{{ $mfg->short_name }}" class="w-28 rounded-lg border px-2 py-1 text-xs">
                                    <label class="text-xs flex items-center gap-1"><input type="checkbox" name="is_active" value="1" @checked($mfg->is_active)> Active</label>
                                    <button class="rounded-lg bg-teal-700 px-2.5 py-1 text-xs text-white">Save</button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-xs">{{ $mfg->brands_count }} brands / {{ $mfg->medicines_count }} meds</td>
                            <td class="px-4 py-3"><x-status-badge :status="$mfg->is_active ? 'active' : 'archived'" :label="$mfg->is_active ? 'Active' : 'Inactive'" /></td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <button type="button" @click="editing = !editing" class="text-xs font-semibold text-teal-700 hover:underline">Edit</button>
                                <form method="POST" action="{{ route('admin.manufacturers.destroy', $mfg) }}" class="inline" onsubmit="return confirm('Delete manufacturer?')">@csrf @method('DELETE')<button class="text-xs font-semibold text-rose-600 hover:underline">Delete</button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $manufacturers->links() }}
    </div>
</div>
@endsection
