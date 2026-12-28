<?php

namespace App\Console\Commands;

use App\Models\DrugLicence;
use App\Models\MedicineStock;
use App\Models\PharmacyProfile;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class CheckInventoryAndLicencesCommand extends Command
{
    protected $signature = 'pharmacy:check-compliance-alerts';

    protected $description = 'Evaluate pending inventory reviews, low/out-of-stock medicines, and licence renewal reminders';

    public function handle(NotificationService $notificationService): int
    {
        $profile = PharmacyProfile::query()->first();

        if ($profile && (! $profile->last_inventory_reviewed_at || ($profile->next_inventory_review_at && $profile->next_inventory_review_at->isPast()))) {
            $notificationService->notifyAdmins(
                category: 'inventory_review',
                severity: 'warning',
                title: 'Scheduled Inventory Review Due',
                message: 'The scheduled inventory verification review is pending confirmation.',
                actionUrl: route('admin.inventory.weekly-review'),
            );
        }

        $outOfStock = MedicineStock::query()->where('stock_status', 'out_of_stock')->count();
        $lowStock = MedicineStock::query()->where('stock_status', 'low_stock')->count();

        if ($outOfStock > 0 || $lowStock > 0) {
            $notificationService->notifyAdmins(
                category: 'stock_alert',
                severity: $outOfStock > 0 ? 'danger' : 'warning',
                title: "Stock Alert: {$outOfStock} Out of Stock, {$lowStock} Low Stock",
                message: 'Please review inventory levels and update stock records.',
                actionUrl: route('admin.inventory.low-stock'),
            );
        }

        $expiringLicences = DrugLicence::query()
            ->whereNotNull('valid_until')
            ->where('status', '!=', 'archived')
            ->get()
            ->filter(fn (DrugLicence $l): bool => $l->valid_until->lte(now()->addDays(max(1, (int) $l->renewal_reminder_days))));

        foreach ($expiringLicences as $licence) {
            $status = $licence->valid_until->isPast() ? 'expired' : 'expiring_soon';
            if ($licence->status !== $status) {
                $licence->update(['status' => $status]);
            }

            $notificationService->notifyAdmins(
                category: 'licence_renewal',
                severity: $status === 'expired' ? 'danger' : 'warning',
                title: "Drug Licence {$licence->licence_number} ({$licence->licence_type})",
                message: $status === 'expired'
                    ? 'Licence validity date has passed. Please renew and update record.'
                    : 'Licence validity expires on '.$licence->valid_until->format('d M Y').'.',
                actionUrl: route('admin.licences.index'),
            );
        }

        $this->info('Compliance and stock alerts evaluated.');

        return self::SUCCESS;
    }
}
