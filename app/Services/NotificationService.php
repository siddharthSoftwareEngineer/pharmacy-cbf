<?php

namespace App\Services;

use App\Models\DrugLicence;
use App\Models\Enquiry;
use App\Models\MedicineImport;
use App\Models\MedicineStock;
use App\Models\PharmacyProfile;
use App\Models\SystemSetting;
use App\Models\User;
use App\Notifications\PharmacyAlertNotification;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public function __construct(
        protected ComplianceService $complianceService,
    ) {}

    /**
     * Collect live system alerts from real database state.
     *
     * @return array<int, array{category: string, severity: string, title: string, message: string, url: string}>
     */
    public function collectLiveAlerts(): array
    {
        $alerts = [];
        $profile = PharmacyProfile::query()->first();

        if ($profile) {
            if (! $profile->last_inventory_reviewed_at || ($profile->next_inventory_review_at && $profile->next_inventory_review_at->isPast())) {
                $alerts[] = [
                    'category' => 'inventory_review',
                    'severity' => 'warning',
                    'title' => 'Inventory Review Overdue',
                    'message' => 'Scheduled inventory review requires confirmation by authorized staff.',
                    'url' => route('admin.inventory.weekly-review'),
                ];
            }
        }

        $outOfStockCount = MedicineStock::query()->where('stock_status', 'out_of_stock')->count();
        if ($outOfStockCount > 0) {
            $alerts[] = [
                'category' => 'out_of_stock',
                'severity' => 'danger',
                'title' => "{$outOfStockCount} Out-of-Stock Medicines",
                'message' => 'Review out-of-stock items and update inventory availability.',
                'url' => route('admin.inventory.out-of-stock'),
            ];
        }

        $lowStockCount = MedicineStock::query()->where('stock_status', 'low_stock')->count();
        if ($lowStockCount > 0) {
            $alerts[] = [
                'category' => 'low_stock',
                'severity' => 'warning',
                'title' => "{$lowStockCount} Low-Stock Medicines",
                'message' => 'Stock levels have reached or fallen below threshold.',
                'url' => route('admin.inventory.low-stock'),
            ];
        }

        $expiringLicences = DrugLicence::query()
            ->whereNotNull('valid_until')
            ->where('status', '!=', 'archived')
            ->get()
            ->filter(fn (DrugLicence $l): bool => $l->valid_until->lte(now()->addDays(max(1, (int) $l->renewal_reminder_days))))
            ->count();

        if ($expiringLicences > 0) {
            $alerts[] = [
                'category' => 'licence_renewal',
                'severity' => 'danger',
                'title' => "{$expiringLicences} Drug Licence Renewal Reminder(s)",
                'message' => 'One or more drug licences are expiring soon or expired.',
                'url' => route('admin.licences.index'),
            ];
        }

        $newEnquiries = Enquiry::query()->where('status', 'new')->count();
        if ($newEnquiries > 0) {
            $alerts[] = [
                'category' => 'enquiries',
                'severity' => 'info',
                'title' => "{$newEnquiries} New Customer Enquir".($newEnquiries === 1 ? 'y' : 'ies'),
                'message' => 'Pending customer enquiries await follow-up.',
                'url' => route('admin.enquiries.index', ['status' => 'new']),
            ];
        }

        $failedImports = MedicineImport::query()->where('status', 'failed')->where('created_at', '>=', now()->subDays(7))->count();
        if ($failedImports > 0) {
            $alerts[] = [
                'category' => 'imports',
                'severity' => 'danger',
                'title' => "{$failedImports} Failed Import(s)",
                'message' => 'Recent bulk import encountered errors.',
                'url' => route('admin.imports.history'),
            ];
        }

        $compliance = $this->complianceService->evaluate();
        if ($compliance['percentage'] < 100) {
            $alerts[] = [
                'category' => 'compliance',
                'severity' => 'warning',
                'title' => "Regulatory Disclosure Checklist ({$compliance['percentage']}%)",
                'message' => 'Some regulatory information disclosures need completion or review.',
                'url' => route('admin.regulatory.checklist'),
            ];
        }

        return $alerts;
    }

    public function notifyAdmins(string $category, string $severity, string $title, string $message, ?string $actionUrl = null): void
    {
        $admins = User::query()
            ->where('is_active', true)
            ->role(['Administrator', 'Pharmacy Owner', 'Pharmacist', 'Inventory Manager'])
            ->get();

        foreach ($admins as $admin) {
            $admin->notify(new PharmacyAlertNotification($category, $severity, $title, $message, $actionUrl));
        }

        $emailEnabled = SystemSetting::getValue('notify_email_enabled', '0') === '1';
        $notifyTo = SystemSetting::getValue('notify_email_recipient');

        if ($emailEnabled && filled($notifyTo)) {
            try {
                Mail::raw("{$title}\n\n{$message}\n".($actionUrl ? "\nView: {$actionUrl}" : ''), function ($mail) use ($notifyTo, $title): void {
                    $mail->to($notifyTo)->subject('[Pharmacy Alert] '.$title);
                });
            } catch (\Throwable) {
                // Keep operational flow resilient if SMTP isn't configured yet
            }
        }
    }
}
