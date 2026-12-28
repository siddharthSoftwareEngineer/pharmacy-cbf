@extends('layouts.admin')

@section('title', 'Medicine Categories')
@section('heading', 'Medicine Categories')
@section('breadcrumb')
    <span>Medicine Management</span> / <span class="font-semibold">Categories</span>
@endsection

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <h2 class="text-sm font-bold">Add Category</h2>
        <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="mt-4 space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold">Category Name *</label>
                <input type="text" name="name" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Lucide Icon Name</label>
                <input type="text" name="icon" value="pill" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Display Order</label>
                <input type="number" name="display_order" value="0" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Description</label>
                <textarea name="description" rows="2" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold">Category Image</label>
                <input type="file" name="image" class="mt-1 w-full text-xs">
            </div>
            <div class="flex gap-4 text-xs">
                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_active" value="1" checked> Active</label>
                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_featured" value="1"> Featured</label>
            </div>
            <button type="submit" class="w-full rounded-xl bg-teal-700 py-2 text-xs font-semibold text-white hover:bg-teal-800">Add Category</button>
        </form>
    </div>

    <div class="lg:col-span-8 space-y-4">
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search categories..." class="flex-1 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900">
            <button class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white">Search</button>
        </form>

        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
                    <tr>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Order</th>
                        <th class="px-4 py-3">Medicines</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach($categories as $cat)
                        <tr x-data="{ editing: false }">
                            <td class="px-4 py-3">
                                <span x-show="!editing" class="font-semibold">{{ $cat->name }} @if($cat->is_featured)<span class="ml-1 text-[10px] text-teal-600">(Featured)</span>@endif</span>
                                <form x-show="editing" x-cloak method="POST" action="{{ route('admin.categories.update', $cat) }}" class="flex flex-wrap gap-2">
                                    @csrf @method('PUT')
                                    <input type="text" name="name" value="{{ $cat->name }}" class="rounded-lg border px-2 py-1 text-xs">
                                    <input type="number" name="display_order" value="{{ $cat->display_order }}" class="w-16 rounded-lg border px-2 py-1 text-xs">
                                    <label class="text-xs flex items-center gap-1"><input type="checkbox" name="is_active" value="1" @checked($cat->is_active)> Active</label>
                                    <label class="text-xs flex items-center gap-1"><input type="checkbox" name="is_featured" value="1" @checked($cat->is_featured)> Featured</label>
                                    <button class="rounded-lg bg-teal-700 px-2.5 py-1 text-xs text-white">Save</button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-xs">{{ $cat->display_order }}</td>
                            <td class="px-4 py-3 text-xs">{{ $cat->medicines_count }} ({{ $cat->subcategories_count }} sub)</td>
                            <td class="px-4 py-3"><x-status-badge :status="$cat->is_active ? 'active' : 'archived'" :label="$cat->is_active ? 'Active' : 'Inactive'" /></td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <button type="button" @click="editing = !editing" class="text-xs font-semibold text-teal-700 hover:underline">Edit</button>
                                <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" class="inline" onsubmit="return confirm('Delete category?')">@csrf @method('DELETE')<button class="text-xs font-semibold text-rose-600 hover:underline">Delete</button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $categories->links() }}
    </div>
</div>
@endsection
