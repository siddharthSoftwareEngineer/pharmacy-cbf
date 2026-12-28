<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pharmacist;
use App\Models\PharmacyProfile;
use App\Services\ActivityLogger;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PharmacistController extends Controller
{
    public function index(Request $request): View
    {
        $showArchived = $request->boolean('archived');
        $query = Pharmacist::query()->orderBy('display_order');

        if ($showArchived) {
            $query->onlyTrashed();
        }

        $pharmacists = $query->paginate(15)->withQueryString();

        return view('admin.pharmacists.index', compact('pharmacists', 'showArchived'));
    }

    public function create(): View
    {
        return view('admin.pharmacists.form', [
            'pharmacist' => new Pharmacist([
                'pharmacy_council_name' => 'Uttar Pradesh Pharmacy Council (UPPC)',
                'is_active' => true,
                'is_publicly_visible' => true,
                'display_order' => 1,
            ]),
        ]);
    }

    public function store(Request $request, MediaStorageService $media, ActivityLogger $logger): RedirectResponse
    {
        $data = $this->validatePayload($request);
        $profile = PharmacyProfile::query()->firstOrFail();

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $media->storePublic($request->file('photo'), 'pharmacists');
        }

        $data['pharmacy_profile_id'] = $profile->id;
        $data['updated_by'] = Auth::id();

        $pharmacist = Pharmacist::create($data);
        $logger->log('pharmacist_created', 'pharmacists', $pharmacist, $pharmacist->full_name, null, $pharmacist->only(['registration_number', 'designation', 'is_active']));

        return redirect()->route('admin.pharmacists.index')->with('success', 'Pharmacist profile added.');
    }

    public function edit(Pharmacist $pharmacist): View
    {
        return view('admin.pharmacists.form', compact('pharmacist'));
    }

    public function update(Request $request, Pharmacist $pharmacist, MediaStorageService $media, ActivityLogger $logger): RedirectResponse
    {
        $data = $this->validatePayload($request);
        $previous = $pharmacist->only(['full_name', 'registration_number', 'is_active', 'is_publicly_visible']);

        if ($request->hasFile('photo')) {
            $media->deletePublic($pharmacist->photo_path);
            $data['photo_path'] = $media->storePublic($request->file('photo'), 'pharmacists');
        }

        $data['updated_by'] = Auth::id();
        $pharmacist->update($data);

        $logger->log('pharmacist_updated', 'pharmacists', $pharmacist, $pharmacist->full_name, $previous, $pharmacist->only(['full_name', 'registration_number', 'is_active', 'is_publicly_visible']));

        return redirect()->route('admin.pharmacists.index')->with('success', 'Pharmacist profile updated.');
    }

    public function destroy(Pharmacist $pharmacist, ActivityLogger $logger): RedirectResponse
    {
        $pharmacist->update(['is_active' => false, 'updated_by' => Auth::id()]);
        $pharmacist->delete();
        $logger->log('pharmacist_archived', 'pharmacists', $pharmacist, $pharmacist->full_name);

        return redirect()->route('admin.pharmacists.index')->with('success', 'Pharmacist profile archived.');
    }

    public function restore(int $id, ActivityLogger $logger): RedirectResponse
    {
        $pharmacist = Pharmacist::onlyTrashed()->findOrFail($id);
        $pharmacist->restore();
        $pharmacist->update(['is_active' => true, 'updated_by' => Auth::id()]);
        $logger->log('pharmacist_restored', 'pharmacists', $pharmacist, $pharmacist->full_name);

        return redirect()->route('admin.pharmacists.index')->with('success', 'Pharmacist profile restored.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validatePayload(Request $request): array
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'registration_number' => ['required', 'string', 'max:100'],
            'pharmacy_council_name' => ['required', 'string', 'max:255'],
            'qualification' => ['required', 'string', 'max:255'],
            'designation' => ['required', 'string', 'max:120'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:70'],
            'availability_schedule' => ['nullable', 'string', 'max:255'],
            'registration_valid_until' => ['nullable', 'date'],
            'validity_notes' => ['nullable', 'string', 'max:255'],
            'display_order' => ['required', 'integer', 'min:0', 'max:999'],
            'photo' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_publicly_visible'] = $request->boolean('is_publicly_visible');
        unset($validated['photo']);

        return $validated;
    }
}
