@extends('layouts.admin')

@section('title', 'Stock Adjustment')
@section('heading', 'Individual Stock Adjustment')
@section('breadcrumb')
    <a href="{{ route('admin.inventory.index') }}">Inventory</a> / <span class="font-semibold">Stock Adjustment</span>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.inventory.adjustment.store') }}" class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4 dark:border-slate-800 dark:bg-slate-900">
    @csrf
    <div>
        <label class="block text-xs font-semibold">Select Medicine *</label>
        <select name="medicine_id" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            @foreach($medicines as $med)
                <option value="{{ $med->id }}">{{ $med->product_code }} — {{ $med->name }} (Current: {{ $med->stock?->available_quantity ?? 0 }})</option>
            @endforeach
        </select>
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="block text-xs font-semibold">Updated Available Quantity *</label>
            <input type="number" name="available_quantity" required min="0" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Low Stock Threshold</label>
            <input type="number" name="low_stock_threshold" min="0" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Batch Number</label>
            <input type="text" name="batch_number" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div>
            <label class="block text-xs font-semibold">Expiry Date</label>
            <input type="date" name="expiry_date" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
    </div>
    <div>
        <label class="block text-xs font-semibold">Adjustment Reason *</label>
        <input type="text" name="adjustment_reason" required placeholder="e.g. New distributor purchase / Physical stock audit" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
    </div>
    <div>
        <label class="block text-xs font-semibold">Notes</label>
        <textarea name="notes" rows="2" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"></textarea>
    </div>
    <button type="submit" class="rounded-xl bg-teal-700 px-6 py-2.5 text-xs font-semibold text-white hover:bg-teal-800">Record Stock Adjustment</button>
</form>
@endsection
