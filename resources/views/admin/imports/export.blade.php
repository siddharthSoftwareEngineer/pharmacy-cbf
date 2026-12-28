@extends('layouts.admin')

@section('title', 'Export Records')
@section('heading', 'Export Pharmacy & Inventory Records')
@section('breadcrumb')
    <span>Import & Export</span> / <span class="font-semibold">Export Records</span>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.imports.export.download') }}" class="max-w-xl rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4 dark:border-slate-800 dark:bg-slate-900">
    @csrf
    <div>
        <label class="block text-xs font-semibold">Select Dataset *</label>
        <select name="dataset" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <option value="all_medicines">All Medicines (Full Catalog)</option>
            <option value="available">Available Medicines Only</option>
            <option value="out_of_stock">Out-of-Stock Medicines Only</option>
            <option value="inventory">Current Inventory Snapshot</option>
            <option value="prices">Medicine Prices (MRP, PTR, PTC, Selling)</option>
            <option value="manufacturers">Manufacturer Records</option>
            <option value="stock_history">Stock Update History</option>
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold">Export Format *</label>
        <select name="format" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <option value="xlsx">Microsoft Excel (.xlsx)</option>
            <option value="csv">Comma Separated Values (.csv)</option>
        </select>
    </div>
    <button type="submit" class="rounded-xl bg-teal-700 px-6 py-2.5 text-xs font-semibold text-white hover:bg-teal-800">Download Export</button>
</form>
@endsection
