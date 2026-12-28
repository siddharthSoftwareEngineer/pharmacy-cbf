@extends('layouts.admin')

@section('title', 'Medicine Subcategories')
@section('heading', 'Medicine Subcategories')
@section('breadcrumb')
    <a href="{{ route('admin.categories.index') }}">Categories</a> / <span class="font-semibold">Subcategories</span>
@endsection

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <h2 class="text-sm font-bold">Add Subcategory</h2>
        <form method="POST" action="{{ route('admin.categories.subcategories.store') }}" class="mt-4 space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold">Parent Category *</label>
                <select name="category_id" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold">Subcategory Name *</label>
                <input type="text" name="name" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-xs font-semibold">Display Order</label>
                <input type="number" name="display_order" value="0" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>
            <label class="inline-flex items-center gap-2 text-xs"><input type="checkbox" name="is_active" value="1" checked> Active</label>
            <button type="submit" class="w-full rounded-xl bg-teal-700 py-2 text-xs font-semibold text-white">Add Subcategory</button>
        </form>
    </div>

    <div class="lg:col-span-8 space-y-4">
        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
                    <tr>
                        <th class="px-4 py-3">Subcategory</th>
                        <th class="px-4 py-3">Parent Category</th>
                        <th class="px-4 py-3">Medicines</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach($subcategories as $sub)
                        <tr>
                            <td class="px-4 py-3 font-semibold">{{ $sub->name }}</td>
                            <td class="px-4 py-3 text-xs">{{ $sub->category?->name }}</td>
                            <td class="px-4 py-3 text-xs">{{ $sub->medicines_count }}</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('admin.categories.subcategories.destroy', $sub) }}" class="inline" onsubmit="return confirm('Delete subcategory?')">@csrf @method('DELETE')<button class="text-xs font-semibold text-rose-600 hover:underline">Delete</button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $subcategories->links() }}
    </div>
</div>
@endsection
