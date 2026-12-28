<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\DrugLicence;
use App\Models\Enquiry;
use App\Models\InventoryReviewLog;
use App\Models\InventoryTransaction;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Models\Pharmacist;
use App\Models\PharmacyProfile;
use App\Services\ImportExportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->query('type', 'complete_inventory');
        $from = $request->query('from');
        $to = $request->query('to');

        $report = $this->buildReportData($type, $from, $to);

        return view('admin.reports.index', [
            'type' => $type,
            'from' => $from,
            'to' => $to,
            'report' => $report,
            'reportTypes' => $this->reportTypes(),
        ]);
    }

    public function export(Request $request, ImportExportService $importExport): BinaryFileResponse|Response
    {
        $type = $request->query('type', 'complete_inventory');
        $format = $request->query('format', 'pdf');
        $from = $request->query('from');
        $to = $request->query('to');

        $report = $this->buildReportData($type, $from, $to);
        $profile = PharmacyProfile::query()->first();

        if (in_array($format, ['xlsx', 'csv'], true)) {
            $path = $importExport->buildSpreadsheetFile($report['headers'], $report['rows'], $format);

            return response()->download($path, "report-{$type}-".now()->format('Ymd_His').".{$format}")->deleteFileAfterSend(true);
        }

        $pdf = Pdf::loadView('admin.reports.pdf', [
            'report' => $report,
            'profile' => $profile,
            'from' => $from,
            'to' => $to,
        ])->setPaper('a4', 'landscape');

        return $pdf->download("report-{$type}-".now()->format('Ymd_His').'.pdf');
    }

    /**
     * @return array<string, string>
     */
    protected function reportTypes(): array
    {
        return [
            'complete_inventory' => 'Complete Medicine Inventory',
            'available_medicines' => 'Available Medicines',
            'out_of_stock' => 'Out-of-Stock Medicines',
            'low_stock' => 'Low-Stock Medicines',
            'category_distribution' => 'Medicine Category Distribution',
            'medicine_pricing' => 'Medicine Pricing Report',
            'inventory_transactions' => 'Inventory Transactions',
            'weekly_reviews' => 'Weekly Inventory Reviews',
            'drug_licences' => 'Drug Licence Information',
            'pharmacists' => 'Registered Pharmacist Information',
            'customer_enquiries' => 'Customer Enquiries',
            'staff_activities' => 'Staff Activity Logs',
        ];
    }

    /**
     * @return array{title: string, headers: array<int, string>, rows: array<int, array<int, mixed>>}
     */
    protected function buildReportData(string $type, ?string $from, ?string $to): array
    {
        $title = $this->reportTypes()[$type] ?? 'Pharmacy Report';

        return match ($type) {
            'available_medicines' => [
                'title' => $title,
                'headers' => ['Code', 'Medicine', 'Generic', 'Category', 'Qty', 'Status', 'MRP'],
                'rows' => Medicine::query()->with(['category', 'stock', 'price'])->whereHas('stock', fn ($q) => $q->where('available_quantity', '>', 0))->orderBy('name')->get()
                    ->map(fn (Medicine $m): array => [$m->product_code, $m->name, $m->generic_name, $m->category?->name, $m->stock?->available_quantity ?? 0, $m->stock?->stock_status, $m->price?->mrp])->all(),
            ],
            'out_of_stock' => [
                'title' => $title,
                'headers' => ['Code', 'Medicine', 'Generic', 'Category', 'Manufacturer', 'Last Updated'],
                'rows' => Medicine::query()->with(['category', 'manufacturer', 'stock'])->whereHas('stock', fn ($q) => $q->where('stock_status', 'out_of_stock'))->orderBy('name')->get()
                    ->map(fn (Medicine $m): array => [$m->product_code, $m->name, $m->generic_name, $m->category?->name, $m->manufacturer?->name, $m->stock?->last_stock_updated_at?->format('Y-m-d H:i')])->all(),
            ],
            'low_stock' => [
                'title' => $title,
                'headers' => ['Code', 'Medicine', 'Category', 'Available Qty', 'Threshold', 'Last Updated'],
                'rows' => Medicine::query()->with(['category', 'stock'])->whereHas('stock', fn ($q) => $q->where('stock_status', 'low_stock'))->orderBy('name')->get()
                    ->map(fn (Medicine $m): array => [$m->product_code, $m->name, $m->category?->name, $m->stock?->available_quantity ?? 0, $m->stock?->low_stock_threshold ?? 10, $m->stock?->last_stock_updated_at?->format('Y-m-d H:i')])->all(),
            ],
            'category_distribution' => [
                'title' => $title,
                'headers' => ['Category', 'Total Medicines', 'Status'],
                'rows' => MedicineCategory::query()->withCount('medicines')->orderByDesc('medicines_count')->get()
                    ->map(fn (MedicineCategory $c): array => [$c->name, $c->medicines_count, $c->is_active ? 'Active' : 'Inactive'])->all(),
            ],
            'medicine_pricing' => [
                'title' => $title,
                'headers' => ['Code', 'Medicine', 'Pack Unit', 'MRP', 'PTR', 'PTC', 'Selling Price'],
                'rows' => Medicine::query()->with('price')->orderBy('name')->get()
                    ->map(fn (Medicine $m): array => [$m->product_code, $m->name, $m->packaging_unit, $m->price?->mrp, $m->price?->ptr, $m->price?->ptc, $m->price?->selling_price])->all(),
            ],
            'inventory_transactions' => [
                'title' => $title,
                'headers' => ['Date', 'Code', 'Medicine', 'Prev Qty', 'New Qty', 'Diff', 'Reason', 'Updated By'],
                'rows' => InventoryTransaction::query()->with(['medicine', 'updater'])
                    ->when($from, fn ($q) => $q->whereDate('transacted_at', '>=', $from))
                    ->when($to, fn ($q) => $q->whereDate('transacted_at', '<=', $to))
                    ->latest('transacted_at')->limit(500)->get()
                    ->map(fn (InventoryTransaction $t): array => [$t->transacted_at?->format('Y-m-d H:i'), $t->medicine?->product_code, $t->medicine?->name, $t->previous_quantity, $t->updated_quantity, $t->quantity_difference, $t->adjustment_reason, $t->updater?->name])->all(),
            ],
            'weekly_reviews' => [
                'title' => $title,
                'headers' => ['Reviewed At', 'Reviewer', 'Total', 'Available', 'Low Stock', 'Out of Stock', 'Next Due', 'Remarks'],
                'rows' => InventoryReviewLog::query()->with('reviewer')
                    ->when($from, fn ($q) => $q->whereDate('reviewed_at', '>=', $from))
                    ->when($to, fn ($q) => $q->whereDate('reviewed_at', '<=', $to))
                    ->latest('reviewed_at')->get()
                    ->map(fn (InventoryReviewLog $r): array => [$r->reviewed_at?->format('Y-m-d H:i'), $r->reviewer?->name, $r->total_medicines_count, $r->available_count, $r->low_stock_count, $r->out_of_stock_count, $r->next_scheduled_review_at?->format('Y-m-d'), $r->remarks])->all(),
            ],
            'drug_licences' => [
                'title' => $title,
                'headers' => ['Type', 'Number', 'Holder', 'Issuing Authority', 'Valid Until', 'Status', 'Public'],
                'rows' => DrugLicence::query()->orderBy('id')->get()
                    ->map(fn (DrugLicence $l): array => [$l->licence_type, $l->licence_number, $l->licence_holder_name, $l->issuing_authority, $l->valid_until?->format('Y-m-d'), $l->status, $l->is_publicly_visible ? 'Yes' : 'No'])->all(),
            ],
            'pharmacists' => [
                'title' => $title,
                'headers' => ['Name', 'Registration No.', 'Council', 'Qualification', 'Designation', 'Experience (Yrs)', 'Valid Until', 'Active'],
                'rows' => Pharmacist::query()->orderBy('display_order')->get()
                    ->map(fn (Pharmacist $p): array => [$p->full_name, $p->registration_number, $p->pharmacy_council_name, $p->qualification, $p->designation, $p->experience_years, $p->registration_valid_until?->format('Y-m-d'), $p->is_active ? 'Yes' : 'No'])->all(),
            ],
            'customer_enquiries' => [
                'title' => $title,
                'headers' => ['Ref', 'Name', 'Mobile', 'Subject', 'Status', 'Date'],
                'rows' => Enquiry::query()
                    ->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
                    ->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to))
                    ->latest()->get()
                    ->map(fn (Enquiry $e): array => [$e->reference_number, $e->full_name, $e->mobile_number, $e->subject, $e->status, $e->created_at?->format('Y-m-d H:i')])->all(),
            ],
            'staff_activities' => [
                'title' => $title,
                'headers' => ['Date', 'User', 'Module', 'Action', 'Subject', 'IP'],
                'rows' => ActivityLog::query()
                    ->when($from, fn ($q) => $q->whereDate('performed_at', '>=', $from))
                    ->when($to, fn ($q) => $q->whereDate('performed_at', '<=', $to))
                    ->latest('performed_at')->limit(500)->get()
                    ->map(fn (ActivityLog $a): array => [$a->performed_at?->format('Y-m-d H:i'), $a->user_name, $a->module, $a->action, $a->subject_label, $a->ip_address])->all(),
            ],
            default => [
                'title' => $title,
                'headers' => ['Code', 'Medicine', 'Generic', 'Category', 'Manufacturer', 'Qty', 'Status', 'MRP'],
                'rows' => Medicine::query()->with(['category', 'manufacturer', 'stock', 'price'])->orderBy('name')->get()
                    ->map(fn (Medicine $m): array => [$m->product_code, $m->name, $m->generic_name, $m->category?->name, $m->manufacturer?->name, $m->stock?->available_quantity ?? 0, $m->stock?->stock_status, $m->price?->mrp])->all(),
            ],
        };
    }
}
