@extends('layouts.admin')

@section('title', 'Navigation Menu')
@section('heading', 'Navigation Menu Management')
@section('breadcrumb')
    <span>Website Management</span> / <span class="font-semibold">Navigation Menu</span>
@endsection

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <h2 class="text-sm font-bold">Add Menu Item</h2>
        <form method="POST" action="{{ route('admin.cms.navigation.store') }}" class="mt-4 space-y-3 text-xs">
            @csrf
            <select name="location" class="w-full rounded-xl border px-3 py-2 dark:border-slate-700 dark:bg-slate-800">
                <option value="header">Header Menu</option>
                <option value="footer_quick">Footer Quick Links</option>
                <option value="footer_compliance">Footer Compliance</option>
            </select>
            <select name="parent_id" class="w-full rounded-xl border px-3 py-2 dark:border-slate-700 dark:bg-slate-800">
                <option value="">Top-Level Menu Item</option>
                @foreach($parents as $par)<option value="{{ $par->id }}">Child of: {{ $par->label }}</option>@endforeach
            </select>
            <input type="text" name="label" required placeholder="Label *" class="w-full rounded-xl border px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <input type="text" name="url" placeholder="URL (e.g. /page/about or https://...)" class="w-full rounded-xl border px-3 py-2 dark:border-slate-700 dark:bg-slate-800">
            <input type="text" name="route_name" placeholder="Or Laravel route name (e.g. medicines.index)" class="w-full rounded-xl border px-3 py-2 dark:border-slate-700 dark:bg-slate-800">
            <div class="grid grid-cols-2 gap-2">
                <select name="target" class="rounded-xl border px-2 py-2 dark:border-slate-700 dark:bg-slate-800">
                    <option value="_self">Same Tab</option>
                    <option value="_blank">New Tab</option>
                </select>
                <input type="number" name="display_order" value="0" class="rounded-xl border px-2 py-2 dark:border-slate-700 dark:bg-slate-800" placeholder="Order">
            </div>
            <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_active" value="1" checked> Active</label>
            <button type="submit" class="w-full rounded-xl bg-teal-700 py-2 font-semibold text-white">Add Menu Item</button>
        </form>
    </div>

    <div class="lg:col-span-8 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <table class="min-w-full divide-y divide-slate-200 text-xs dark:divide-slate-800">
            <thead class="bg-slate-50 text-left font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
                <tr>
                    <th class="px-4 py-3">Location</th>
                    <th class="px-4 py-3">Label</th>
                    <th class="px-4 py-3">Destination</th>
                    <th class="px-4 py-3">Order</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach($menus as $menu)
                    <tr>
                        <td class="px-4 py-3 uppercase font-semibold text-slate-500">{{ $menu->location }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $menu->parent ? '↳ ' : '' }}{{ $menu->label }}</td>
                        <td class="px-4 py-3 font-mono">{{ $menu->route_name ?: $menu->url }}</td>
                        <td class="px-4 py-3">{{ $menu->display_order }}</td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('admin.cms.navigation.delete', $menu) }}" class="inline" onsubmit="return confirm('Delete menu item?')">@csrf @method('DELETE')<button class="text-rose-600 font-semibold">Delete</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
