<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OpeningHour;
use App\Models\PharmacyProfile;
use App\Services\ActivityLogger;
use App\Services\MediaStorageService;
use App\Services\SiteDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PharmacyProfileController extends Controller
{
    public function edit(): View
    {
        $profile = PharmacyProfile::query()->firstOrFail();

        return view('admin.pharmacy.profile', compact('profile'));
    }

    public function update(
        Request $request,
        MediaStorageService $mediaStorage,
        SiteDataService $siteData,
        ActivityLogger $logger
    ): RedirectResponse {
        $profile = PharmacyProfile::query()->firstOrFail();

        $data = $request->validate([
            'pharmacy_name' => ['required', 'string', 'max:255'],
            'registered_business_name' => ['required', 'string', 'max:255'],
            'pharmacy_type' => ['required', 'in:retail,hospital,wholesale_retail,clinic_pharmacy'],
            'licence_holder_name' => ['required', 'string', 'max:255'],
            'establishment_year' => ['nullable', 'integer', 'min:1900', 'max:'.((int) date('Y') + 1)],
            'tagline' => ['nullable', 'string', 'max:255'],
            'short_intro' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'achievements_text' => ['nullable', 'string'],
            'facilities_text' => ['nullable', 'string'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'district' => ['required', 'string', 'max:120'],
            'state' => ['required', 'string', 'max:120'],
            'pin_code' => ['required', 'string', 'max:15'],
            'contact_number' => ['required', 'string', 'max:30'],
            'alternate_contact_number' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'google_maps_embed_url' => ['nullable', 'string', 'max:2000'],
            'google_maps_link' => ['nullable', 'url', 'max:1000'],
            'facebook_url' => ['nullable', 'url', 'max:500'],
            'instagram_url' => ['nullable', 'url', 'max:500'],
            'review_frequency_days' => ['required', 'integer', 'min:1', 'max:90'],
            'logo' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'favicon' => ['nullable', 'file', 'mimes:png,ico,svg', 'max:1024'],
        ]);

        $previous = $profile->only(['pharmacy_name', 'registered_business_name', 'pharmacy_type', 'licence_holder_name', 'contact_number']);

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $mediaStorage->storePublic($request->file('logo'), 'branding');
        }
        if ($request->hasFile('favicon')) {
            $data['favicon_path'] = $mediaStorage->storePublic($request->file('favicon'), 'branding');
        }

        $data['achievements'] = collect(preg_split('/\r\n|\r|\n/', (string) ($data['achievements_text'] ?? '')))
            ->map('trim')->filter()->values()->all();
        $data['facilities'] = collect(preg_split('/\r\n|\r|\n/', (string) ($data['facilities_text'] ?? '')))
            ->map('trim')->filter()->values()->all();
        $data['social_links'] = array_filter([
            'facebook' => $data['facebook_url'] ?? null,
            'instagram' => $data['instagram_url'] ?? null,
        ]);

        unset($data['achievements_text'], $data['facilities_text'], $data['facebook_url'], $data['instagram_url'], $data['logo'], $data['favicon']);

        $profile->update($data);
        $siteData->clearAllCache();

        $logger->log(
            action: 'pharmacy_profile_updated',
            module: 'pharmacy_profile',
            subject: $profile,
            subjectLabel: $profile->pharmacy_name,
            previousValues: $previous,
            updatedValues: $profile->only(['pharmacy_name', 'registered_business_name', 'pharmacy_type', 'licence_holder_name', 'contact_number']),
        );

        return back()->with('success', 'Pharmacy profile updated successfully.');
    }

    public function openingHours(): View
    {
        $profile = PharmacyProfile::query()->with('openingHours')->firstOrFail();

        return view('admin.pharmacy.opening-hours', compact('profile'));
    }

    public function updateOpeningHours(Request $request, SiteDataService $siteData, ActivityLogger $logger): RedirectResponse
    {
        $profile = PharmacyProfile::query()->firstOrFail();

        $validated = $request->validate([
            'hours' => ['required', 'array'],
            'hours.*.id' => ['required', 'exists:opening_hours,id'],
            'hours.*.open_time' => ['nullable', 'string'],
            'hours.*.close_time' => ['nullable', 'string'],
            'hours.*.is_closed' => ['nullable', 'boolean'],
            'hours.*.is_24_hours' => ['nullable', 'boolean'],
            'hours.*.notes' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($validated['hours'] as $row) {
            OpeningHour::where('id', $row['id'])
                ->where('pharmacy_profile_id', $profile->id)
                ->update([
                    'open_time' => ! empty($row['open_time']) ? $row['open_time'] : null,
                    'close_time' => ! empty($row['close_time']) ? $row['close_time'] : null,
                    'is_closed' => (bool) ($row['is_closed'] ?? false),
                    'is_24_hours' => (bool) ($row['is_24_hours'] ?? false),
                    'notes' => $row['notes'] ?? null,
                ]);
        }

        $siteData->clearAllCache();
        $logger->log(action: 'opening_hours_updated', module: 'pharmacy_profile', subject: $profile, subjectLabel: 'Opening Hours');

        return back()->with('success', 'Opening hours updated successfully.');
    }
}
