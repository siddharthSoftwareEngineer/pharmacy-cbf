<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ComplianceRecord;
use App\Models\RegulatoryRequirement;
use App\Models\WebsiteSetting;
use App\Services\ActivityLogger;
use App\Services\ComplianceService;
use App\Services\SiteDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegulatoryController extends Controller
{
    public function checklist(ComplianceService $complianceService): View
    {
        $evaluation = $complianceService->evaluate();

        return view('admin.regulatory.checklist', compact('evaluation'));
    }

    public function updateCompliance(Request $request, RegulatoryRequirement $requirement, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'verification_status' => ['required', 'in:complete,incomplete,update_required,not_applicable'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'evidence_url' => ['nullable', 'url', 'max:500'],
        ]);

        $record = ComplianceRecord::updateOrCreate(
            ['regulatory_requirement_id' => $requirement->id],
            [
                'verification_status' => $data['verification_status'],
                'notes' => $data['notes'] ?? null,
                'evidence_url' => $data['evidence_url'] ?? null,
                'verified_by' => Auth::id(),
                'verified_at' => now(),
                'next_review_due_at' => now()->addDays(max(1, (int) $requirement->update_frequency_days)),
            ]
        );

        $logger->log('compliance_record_updated', 'regulatory', $record, $requirement->requirement_name, null, ['verification_status' => $data['verification_status']]);

        return back()->with('success', "Checklist item [{$requirement->requirement_name}] updated.");
    }

    public function updateRequirement(Request $request, RegulatoryRequirement $requirement, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'requirement_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'applicability' => ['required', 'in:mandatory,conditional,optional'],
            'official_reference_url' => ['nullable', 'url', 'max:500'],
            'effective_date' => ['nullable', 'date'],
            'update_frequency_days' => ['required', 'integer', 'min:1', 'max:365'],
        ]);

        $requirement->update($data);
        $logger->log('regulatory_requirement_updated', 'regulatory', $requirement, $requirement->requirement_name);

        return back()->with('success', 'Regulatory requirement updated.');
    }

    public function history(): View
    {
        $logs = ActivityLog::query()
            ->whereIn('module', ['regulatory', 'drug_licences', 'pharmacists', 'pharmacy_profile'])
            ->latest('performed_at')
            ->paginate(25);

        return view('admin.regulatory.history', compact('logs'));
    }

    public function settings(): View
    {
        $settings = WebsiteSetting::query()->where('group', 'disclosures')->get();

        return view('admin.regulatory.settings', compact('settings'));
    }

    public function updateSettings(Request $request, SiteDataService $siteData, ActivityLogger $logger): RedirectResponse
    {
        $keys = [
            'show_price_transparency_link',
            'show_quantity_in_public_directory',
            'show_mrp_in_public_directory',
            'show_selling_price_in_public_directory',
            'show_ptr_in_price_page',
        ];

        foreach ($keys as $key) {
            WebsiteSetting::where('key', $key)->update([
                'value' => $request->boolean($key) ? '1' : '0',
            ]);
        }

        $siteData->clearAllCache();
        $logger->log('regulatory_settings_updated', 'regulatory', null, 'Public Disclosure Settings');

        return back()->with('success', 'Regulatory disclosure visibility settings saved.');
    }
}
