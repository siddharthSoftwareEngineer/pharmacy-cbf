@extends('layouts.admin')

@section('title', 'Pages Management')
@section('heading', 'Dynamic & Legal Pages Management')
@section('breadcrumb')
    <span>Website Management</span> / <span class="font-semibold">Pages</span>
@endsection

@section('actions')
    <a href="{{ route('admin.cms.pages.create') }}" class="rounded-xl bg-teal-700 px-3.5 py-2 text-xs font-semibold text-white">+ Create Page</a>
@endsection

@section('content')
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
    <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
            <tr>
                <th class="px-4 py-3">Title & Slug</th>
                <th class="px-4 py-3">Type</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @foreach($pages as $p)
                <tr>
                    <td class="px-4 py-3"><div class="font-semibold">{{ $p->title }}</div><div class="text-xs text-slate-500">/page/{{ $p->slug }}</div></td>
                    <td class="px-4 py-3 text-xs uppercase">{{ $p->page_type }}</td>
                    <td class="px-4 py-3"><x-status-badge :status="$p->is_published ? 'active' : 'archived'" :label="$p->is_published ? 'Published' : 'Draft'" /></td>
                    <td class="px-4 py-3 text-right space-x-2 text-xs">
                        <a href="{{ route('page.show', $p->slug) }}" target="_blank" class="text-sky-700 hover:underline">View</a>
                        <a href="{{ route('admin.cms.pages.edit', $p) }}" class="font-semibold text-teal-700 hover:underline">Edit</a>
                        @unless($p->is_system_page)
                            <form method="POST" action="{{ route('admin.cms.pages.delete', $p) }}" class="inline" onsubmit="return confirm('Delete page?')">@csrf @method('DELETE')<button class="text-rose-600 font-semibold">Delete</button></form>
                        @endunless
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
