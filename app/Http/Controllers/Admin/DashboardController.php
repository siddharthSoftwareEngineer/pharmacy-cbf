<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\DrugLicence;
use App\Models\Enquiry;
use App\Models\InventoryTransaction;
use App\Models\Manufacturer;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Models\MedicineStock;
use App\Models\Pharmacist;
use App\Models\PharmacyProfile;
use App\Services\ComplianceService;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(ComplianceService $complianceService, NotificationService $notificationService): View
    {
        $profile = PharmacyProfile::query()->first();

        $totalMedicines = Medicine::query()->count();
        $inStockCount = MedicineStock::query()->where('stock_status', 'in_stock')->count();
        $lowStockCount = MedicineStock::query()->where('stock_status', 'low_stock')->count();
        $outOfStockCount = MedicineStock::query()->where('stock_status', 'out_of_stock')->count();
        $availableMedicines = $inStockCount + $lowStockCount;

        $totalCategories = MedicineCategory::query()->where('is_active', true)->count();
        $totalManufacturers = Manufacturer::query()->where('is_active', true)->count();
        $totalPharmacists = Pharmacist::query()->where('is_active', true)->count();
        $totalLicences = DrugLicence::query()->where('status', '!=', 'archived')->count();
        $totalEnquiries = Enquiry::query()->count();
        $newEnquiriesCount = Enquiry::query()->where('status', 'new')->count();

        $pendingUpdates = $lowStockCount + $outOfStockCount;
        $compliance = $complianceService->evaluate();
        $alerts = $notificationService->collectLiveAlerts();

        $categoryDistribution = MedicineCategory::query()
            ->withCount('medicines')
            ->orderByDesc('medicines_count')
            ->limit(8)
            ->get();

        $recentTransactions = InventoryTransaction::query()
            ->selectRaw('DATE(transacted_at) as day, COUNT(*) as total')
            ->where('transacted_at', '>=', now()->subDays(13)->startOfDay())
            ->groupBy('day')
            ->orderBy('day')
            ->pluck('total', 'day');

        $days = collect(range(13, 0))->map(fn (int $offset): string => now()->subDays($offset)->format('Y-m-d'));
        $inventoryTrendLabels = $days->map(fn (string $d): string => Carbon::parse($d)->format('d M'))->values();
        $inventoryTrendCounts = $days->map(fn (string $d): int => (int) ($recentTransactions[$d] ?? 0))->values();

        $enquiryStats = [
            'new' => Enquiry::query()->where('status', 'new')->count(),
            'contacted' => Enquiry::query()->where('status', 'contacted')->count(),
            'resolved' => Enquiry::query()->where('status', 'resolved')->count(),
            'archived' => Enquiry::query()->where('status', 'archived')->count(),
        ];

        $recentLogs = ActivityLog::query()->latest('performed_at')->limit(8)->get();

        return view('admin.dashboard', [
            'profile' => $profile,
            'stats' => [
                'total_medicines' => $totalMedicines,
                'available_medicines' => $availableMedicines,
                'in_stock' => $inStockCount,
                'low_stock' => $lowStockCount,
                'out_of_stock' => $outOfStockCount,
                'total_categories' => $totalCategories,
                'total_manufacturers' => $totalManufacturers,
                'total_pharmacists' => $totalPharmacists,
                'total_licences' => $totalLicences,
                'total_enquiries' => $totalEnquiries,
                'new_enquiries' => $newEnquiriesCount,
                'pending_updates' => $pendingUpdates,
                'compliance_percentage' => $compliance['percentage'],
                'compliance_complete' => $compliance['complete_count'],
                'compliance_total' => $compliance['total_applicable'],
            ],
            'charts' => [
                'stock_labels' => ['In Stock', 'Low Stock', 'Out of Stock'],
                'stock_values' => [$inStockCount, $lowStockCount, $outOfStockCount],
                'category_labels' => $categoryDistribution->pluck('name')->values(),
                'category_values' => $categoryDistribution->pluck('medicines_count')->values(),
                'trend_labels' => $inventoryTrendLabels,
                'trend_values' => $inventoryTrendCounts,
                'enquiry_labels' => ['New', 'Contacted', 'Resolved', 'Archived'],
                'enquiry_values' => array_values($enquiryStats),
            ],
            'alerts' => $alerts,
            'recentLogs' => $recentLogs,
        ]);
    }
}
