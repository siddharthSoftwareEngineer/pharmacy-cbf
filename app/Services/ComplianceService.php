<?php

namespace App\Services;

use App\Models\ComplianceRecord;
use App\Models\DrugLicence;
use App\Models\Medicine;
use App\Models\MedicinePrice;
use App\Models\Pharmacist;
use App\Models\PharmacyProfile;
use App\Models\QrCode;
use App\Models\RegulatoryRequirement;
use Illuminate\Support\Collection;

class ComplianceService
{
    /**
     * Evaluate live completeness against actual database records.
     * Note: Reports informational completeness only and never claims government approval.
     *
     * @return array{percentage: int, complete_count: int, total_applicable: int, items: Collection}
     */
    public function evaluate(): array
    {
        $profile = PharmacyProfile::query()->first();
        $activeLicences = DrugLicence::query()->publiclyVisible()->get();
        $activePharmacists = Pharmacist::query()->publiclyVisible()->get();
        $publishedMedicinesCount = Medicine::query()->publicCatalog()->count();
        $qrCount = QrCode::query()->whereNotNull('generated_at')->count();

        $requirements = RegulatoryRequirement::query()
            ->with('complianceRecord.verifier')
            ->where('is_active', true)
            ->orderBy('display_order')
            ->get();

        $items = $requirements->map(function (RegulatoryRequirement $req) use (
            $profile,
            $activeLicences,
            $activePharmacists,
            $publishedMedicinesCount,
            $qrCount
        ): array {
            $detected = $this->detectStatus($req->code, $profile, $activeLicences, $activePharmacists, $publishedMedicinesCount, $qrCount);
            $record = $req->complianceRecord;

            if (! $record) {
                $record = ComplianceRecord::create([
                    'regulatory_requirement_id' => $req->id,
                    'verification_status' => $detected,
                    'auto_detected_status' => $detected,
                ]);
            } else {
                $record->update(['auto_detected_status' => $detected]);
            }

            $effectiveStatus = $record->verification_status === 'not_applicable'
                ? 'not_applicable'
                : $detected;

            return [
                'requirement' => $req,
                'record' => $record,
                'detected_status' => $detected,
                'effective_status' => $effectiveStatus,
            ];
        });

        $applicable = $items->where('effective_status', '!=', 'not_applicable');
        $totalApplicable = $applicable->count();
        $completeCount = $applicable->where('effective_status', 'complete')->count();
        $percentage = $totalApplicable > 0 ? (int) round(($completeCount / $totalApplicable) * 100) : 0;

        return [
            'percentage' => $percentage,
            'complete_count' => $completeCount,
            'total_applicable' => $totalApplicable,
            'items' => $items,
        ];
    }

    protected function detectStatus(
        string $code,
        ?PharmacyProfile $profile,
        Collection $licences,
        Collection $pharmacists,
        int $publishedMedicinesCount,
        int $qrCount
    ): string {
        return match ($code) {
            'public_website_availability' => $profile ? 'complete' : 'incomplete',
            'drug_licence_completeness' => $licences->isNotEmpty() && $licences->every(fn (DrugLicence $l): bool => filled($l->licence_number) && filled($l->issuing_authority))
                ? ($licences->contains(fn (DrugLicence $l): bool => $l->valid_until !== null && $l->valid_until->isPast()) ? 'update_required' : 'complete')
                : 'incomplete',
            'licence_holder_information' => ($profile && filled($profile->licence_holder_name) && $licences->contains(fn (DrugLicence $l): bool => filled($l->licence_holder_name)))
                ? 'complete'
                : 'incomplete',
            'licensed_premises_address' => ($profile && filled($profile->address_line_1) && $licences->contains(fn (DrugLicence $l): bool => filled($l->licensed_premises_address)))
                ? 'complete'
                : 'incomplete',
            'pharmacist_information' => $pharmacists->isNotEmpty() ? 'complete' : 'incomplete',
            'pharmacist_registration_number' => ($pharmacists->isNotEmpty() && $pharmacists->every(fn (Pharmacist $p): bool => filled($p->registration_number)))
                ? 'complete'
                : 'incomplete',
            'pharmacist_photograph' => ($pharmacists->isNotEmpty() && $pharmacists->every(fn (Pharmacist $p): bool => filled($p->photo_path)))
                ? 'complete'
                : 'update_required',
            'medicine_availability_info' => $publishedMedicinesCount > 0 ? 'complete' : 'incomplete',
            'inventory_update_frequency' => $this->detectInventoryFrequencyStatus($profile),
            'medicine_pricing_disclosures' => MedicinePrice::query()->where('mrp', '>', 0)->exists() ? 'complete' : 'incomplete',
            'website_qr_code' => $qrCount >= 3 ? 'complete' : ($qrCount > 0 ? 'update_required' : 'incomplete'),
            'pharmacy_contact_information' => ($profile && filled($profile->contact_number) && filled($profile->email)) ? 'complete' : 'incomplete',
            default => 'incomplete',
        };
    }

    protected function detectInventoryFrequencyStatus(?PharmacyProfile $profile): string
    {
        if (! $profile || ! $profile->last_inventory_reviewed_at) {
            return 'update_required';
        }

        if ($profile->next_inventory_review_at && $profile->next_inventory_review_at->isPast()) {
            return 'update_required';
        }

        return 'complete';
    }
}
