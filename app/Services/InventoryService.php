<?php

namespace App\Services;

use App\Models\InventoryReviewLog;
use App\Models\InventoryTransaction;
use App\Models\Medicine;
use App\Models\MedicineStock;
use App\Models\PharmacyProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function __construct(
        protected ActivityLogger $activityLogger,
    ) {}

    public function updateStock(
        Medicine $medicine,
        int $newQuantity,
        string $reason,
        string $transactionType = 'manual_update',
        ?int $lowStockThreshold = null,
        ?string $notes = null,
        ?string $batchNumber = null,
        ?string $expiryDate = null,
    ): MedicineStock {
        return DB::transaction(function () use (
            $medicine,
            $newQuantity,
            $reason,
            $transactionType,
            $lowStockThreshold,
            $notes,
            $batchNumber,
            $expiryDate
        ): MedicineStock {
            $stock = $medicine->stock()->lockForUpdate()->first();

            if (! $stock) {
                $stock = new MedicineStock([
                    'medicine_id' => $medicine->id,
                    'available_quantity' => 0,
                    'low_stock_threshold' => $lowStockThreshold ?? 10,
                ]);
            }

            $previousQuantity = (int) $stock->available_quantity;
            $threshold = $lowStockThreshold ?? (int) $stock->low_stock_threshold;
            $newStatus = MedicineStock::resolveStatus($newQuantity, $threshold);
            $now = now();

            $stock->fill([
                'available_quantity' => max(0, $newQuantity),
                'low_stock_threshold' => max(0, $threshold),
                'stock_status' => $newStatus,
                'batch_number' => $batchNumber !== null ? $batchNumber : $stock->batch_number,
                'expiry_date' => $expiryDate !== null ? $expiryDate : $stock->expiry_date,
                'updated_by' => Auth::id(),
                'last_stock_updated_at' => $now,
            ]);
            $stock->save();

            InventoryTransaction::create([
                'medicine_id' => $medicine->id,
                'previous_quantity' => $previousQuantity,
                'updated_quantity' => $stock->available_quantity,
                'quantity_difference' => $stock->available_quantity - $previousQuantity,
                'transaction_type' => $transactionType,
                'adjustment_reason' => $reason,
                'notes' => $notes,
                'updated_by' => Auth::id(),
                'transacted_at' => $now,
            ]);

            $this->touchProfileInventoryTimestamp($now);

            $this->activityLogger->log(
                action: 'stock_updated',
                module: 'inventory',
                subject: $medicine,
                subjectLabel: $medicine->name.' ('.$medicine->product_code.')',
                previousValues: ['available_quantity' => $previousQuantity],
                updatedValues: [
                    'available_quantity' => $stock->available_quantity,
                    'stock_status' => $newStatus,
                    'reason' => $reason,
                ],
            );

            return $stock;
        });
    }

    /**
     * @param  array<int, array{medicine_id: int, available_quantity: int, low_stock_threshold?: int|null}>  $items
     */
    public function bulkUpdateStock(array $items, string $reason): int
    {
        $updatedCount = 0;

        DB::transaction(function () use ($items, $reason, &$updatedCount): void {
            foreach ($items as $item) {
                $medicine = Medicine::find($item['medicine_id']);
                if (! $medicine) {
                    continue;
                }

                $this->updateStock(
                    medicine: $medicine,
                    newQuantity: (int) $item['available_quantity'],
                    reason: $reason,
                    transactionType: 'bulk_update',
                    lowStockThreshold: isset($item['low_stock_threshold']) ? (int) $item['low_stock_threshold'] : null,
                );
                $updatedCount++;
            }
        });

        return $updatedCount;
    }

    public function confirmWeeklyReview(?string $remarks = null): InventoryReviewLog
    {
        return DB::transaction(function () use ($remarks): InventoryReviewLog {
            $profile = PharmacyProfile::query()->firstOrFail();
            $now = now();
            $frequencyDays = max(1, (int) ($profile->review_frequency_days ?: 7));
            $nextReviewAt = $now->copy()->addDays($frequencyDays);

            $totalCount = Medicine::query()->count();
            $availableCount = MedicineStock::query()->where('stock_status', 'in_stock')->count();
            $lowStockCount = MedicineStock::query()->where('stock_status', 'low_stock')->count();
            $outOfStockCount = MedicineStock::query()->where('stock_status', 'out_of_stock')->count();

            $log = InventoryReviewLog::create([
                'pharmacy_profile_id' => $profile->id,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => $now,
                'next_scheduled_review_at' => $nextReviewAt,
                'total_medicines_count' => $totalCount,
                'available_count' => $availableCount,
                'low_stock_count' => $lowStockCount,
                'out_of_stock_count' => $outOfStockCount,
                'status' => 'completed',
                'remarks' => $remarks,
            ]);

            $profile->update([
                'last_inventory_updated_at' => $now,
                'last_inventory_reviewed_at' => $now,
                'next_inventory_review_at' => $nextReviewAt,
            ]);

            $this->activityLogger->log(
                action: 'inventory_review_confirmed',
                module: 'inventory',
                subject: $log,
                subjectLabel: 'Inventory Review '.$now->format('d M Y'),
                updatedValues: [
                    'total_medicines_count' => $totalCount,
                    'available_count' => $availableCount,
                    'low_stock_count' => $lowStockCount,
                    'out_of_stock_count' => $outOfStockCount,
                    'next_scheduled_review_at' => $nextReviewAt->toDateTimeString(),
                ],
            );

            return $log;
        });
    }

    protected function touchProfileInventoryTimestamp(\DateTimeInterface $timestamp): void
    {
        $profile = PharmacyProfile::query()->first();
        if ($profile) {
            $profile->update(['last_inventory_updated_at' => $timestamp]);
        }
    }
}
