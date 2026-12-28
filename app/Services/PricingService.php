<?php

namespace App\Services;

use App\Models\Medicine;
use App\Models\MedicinePrice;
use App\Models\MedicinePriceHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PricingService
{
    public function __construct(
        protected ActivityLogger $activityLogger,
    ) {}

    /**
     * @param  array{mrp: float|string, ptr?: float|string|null, ptc?: float|string|null, selling_price?: float|string|null, gst_percentage?: float|string|null, pricing_notes?: string|null, show_mrp?: bool, show_ptr?: bool, show_ptc?: bool, show_selling_price?: bool}  $attributes
     */
    public function updatePrice(
        Medicine $medicine,
        array $attributes,
        string $reason = 'Manual price update',
    ): MedicinePrice {
        return DB::transaction(function () use ($medicine, $attributes, $reason): MedicinePrice {
            $price = $medicine->price()->lockForUpdate()->first();

            $prevMrp = $price?->mrp;
            $prevPtr = $price?->ptr;
            $prevPtc = $price?->ptc;
            $prevSelling = $price?->selling_price;

            if (! $price) {
                $price = new MedicinePrice(['medicine_id' => $medicine->id]);
            }

            $now = now();

            $price->fill([
                'mrp' => $attributes['mrp'],
                'ptr' => $attributes['ptr'] ?? $price->ptr,
                'ptc' => $attributes['ptc'] ?? $price->ptc,
                'selling_price' => $attributes['selling_price'] ?? $price->selling_price,
                'gst_percentage' => $attributes['gst_percentage'] ?? $price->gst_percentage,
                'pricing_notes' => $attributes['pricing_notes'] ?? $price->pricing_notes,
                'show_mrp' => array_key_exists('show_mrp', $attributes) ? (bool) $attributes['show_mrp'] : ($price->show_mrp ?? true),
                'show_ptr' => array_key_exists('show_ptr', $attributes) ? (bool) $attributes['show_ptr'] : ($price->show_ptr ?? false),
                'show_ptc' => array_key_exists('show_ptc', $attributes) ? (bool) $attributes['show_ptc'] : ($price->show_ptc ?? true),
                'show_selling_price' => array_key_exists('show_selling_price', $attributes) ? (bool) $attributes['show_selling_price'] : ($price->show_selling_price ?? true),
                'updated_by' => Auth::id(),
                'last_price_updated_at' => $now,
            ]);
            $price->save();

            $medicine->update([
                'show_mrp_publicly' => $price->show_mrp,
                'show_ptr_publicly' => $price->show_ptr,
                'show_ptc_publicly' => $price->show_ptc,
                'show_selling_price_publicly' => $price->show_selling_price,
                'updated_by' => Auth::id(),
            ]);

            MedicinePriceHistory::create([
                'medicine_id' => $medicine->id,
                'previous_mrp' => $prevMrp,
                'updated_mrp' => $price->mrp,
                'previous_ptr' => $prevPtr,
                'updated_ptr' => $price->ptr,
                'previous_ptc' => $prevPtc,
                'updated_ptc' => $price->ptc,
                'previous_selling_price' => $prevSelling,
                'updated_selling_price' => $price->selling_price,
                'change_reason' => $reason,
                'updated_by' => Auth::id(),
                'changed_at' => $now,
            ]);

            $this->activityLogger->log(
                action: 'price_updated',
                module: 'pricing',
                subject: $medicine,
                subjectLabel: $medicine->name.' ('.$medicine->product_code.')',
                previousValues: [
                    'mrp' => $prevMrp,
                    'ptr' => $prevPtr,
                    'ptc' => $prevPtc,
                    'selling_price' => $prevSelling,
                ],
                updatedValues: [
                    'mrp' => $price->mrp,
                    'ptr' => $price->ptr,
                    'ptc' => $price->ptc,
                    'selling_price' => $price->selling_price,
                    'reason' => $reason,
                ],
            );

            return $price;
        });
    }
}
