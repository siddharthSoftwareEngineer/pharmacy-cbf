<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DrugLicence;
use App\Models\PharmacyProfile;
use App\Services\ActivityLogger;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DrugLicenceController extends Controller
{
    public function index(Request $request): View
    {
        $showArchived = $request->boolean('archived');
        $query = DrugLicence::query()->with('updater')->latest('updated_at');

        if ($showArchived) {
            $query->onlyTrashed();
        }

        $licences = $query->paginate(15)->withQueryString();

        return view('admin.licences.index', compact('licences', 'showArchived'));
    }

    public function create(): View
    {
        return view('admin.licences.form', ['licence' => new DrugLicence(['is_mandatory_disclosure' => true, 'is_publicly_visible' => true, 'renewal_reminder_days' => 30, 'status' => 'active'])]);
    }

    public function store(Request $request, MediaStorageService $media, ActivityLogger $logger): RedirectResponse
    {
        $data = $this->validatePayload($request);
        $profile = PharmacyProfile::query()->firstOrFail();

        if ($request->hasFile('original_document')) {
            $data['original_document_path'] = $media->storePrivate($request->file('original_document'), 'private-licences');
        }
        if ($request->hasFile('redacted_certificate')) {
            $data['redacted_certificate_path'] = $media->storePublic($request->file('redacted_certificate'), 'licences');
        }

        $data['pharmacy_profile_id'] = $profile->id;
        $data['updated_by'] = Auth::id();

        if ($data['is_mandatory_disclosure']) {
            $data['is_publicly_visible'] = true;
        }

        $licence = DrugLicence::create($data);

        $logger->log('licence_created', 'drug_licences', $licence, $licence->licence_number, null, $licence->only(['licence_type', 'licence_number', 'status']));

        return redirect()->route('admin.licences.index')->with('success', 'Drug licence added successfully.');
    }

    public function edit(DrugLicence $licence): View
    {
        return view('admin.licences.form', compact('licence'));
    }

    public function update(Request $request, DrugLicence $licence, MediaStorageService $media, ActivityLogger $logger): RedirectResponse
    {
        $data = $this->validatePayload($request);
        $previous = $licence->only(['licence_type', 'licence_number', 'valid_until', 'is_publicly_visible', 'status']);

        if ($request->hasFile('original_document')) {
            $media->deletePrivate($licence->original_document_path);
            $data['original_document_path'] = $media->storePrivate($request->file('original_document'), 'private-licences');
        }
        if ($request->hasFile('redacted_certificate')) {
            $media->deletePublic($licence->redacted_certificate_path);
            $data['redacted_certificate_path'] = $media->storePublic($request->file('redacted_certificate'), 'licences');
        }

        if ($licence->is_mandatory_disclosure && ! $data['is_publicly_visible']) {
            return back()->withInput()->withErrors([
                'is_publicly_visible' => 'Mandatory regulatory disclosures cannot be hidden from the public disclosure page.',
            ]);
        }

        $data['updated_by'] = Auth::id();
        $licence->update($data);

        $logger->log('licence_updated', 'drug_licences', $licence, $licence->licence_number, $previous, $licence->only(['licence_type', 'licence_number', 'valid_until', 'is_publicly_visible', 'status']));

        return redirect()->route('admin.licences.index')->with('success', 'Drug licence updated successfully.');
    }

    public function destroy(DrugLicence $licence, ActivityLogger $logger): RedirectResponse
    {
        if ($licence->is_mandatory_disclosure && DrugLicence::query()->where('is_mandatory_disclosure', true)->count() <= 1) {
            return back()->withErrors(['error' => 'At least one mandatory drug licence disclosure must remain active.']);
        }

        $licence->update(['status' => 'archived', 'updated_by' => Auth::id()]);
        $licence->delete();

        $logger->log('licence_archived', 'drug_licences', $licence, $licence->licence_number);

        return redirect()->route('admin.licences.index')->with('success', 'Drug licence archived.');
    }

    public function restore(int $id, ActivityLogger $logger): RedirectResponse
    {
        $licence = DrugLicence::onlyTrashed()->findOrFail($id);
        $licence->restore();
        $licence->update(['status' => 'active', 'updated_by' => Auth::id()]);

        $logger->log('licence_restored', 'drug_licences', $licence, $licence->licence_number);

        return redirect()->route('admin.licences.index')->with('success', 'Drug licence restored.');
    }

    public function downloadOriginal(DrugLicence $licence): StreamedResponse
    {
        abort_if(blank($licence->original_document_path) || ! Storage::disk('local')->exists($licence->original_document_path), 404);

        return Storage::disk('local')->download($licence->original_document_path);
    }

    /**
     * @return array<string, mixed>
     */
    protected function validatePayload(Request $request): array
    {
        $validated = $request->validate([
            'licence_type' => ['required', 'string', 'max:100'],
            'form_code' => ['nullable', 'string', 'max:50'],
            'licence_number' => ['required', 'string', 'max:120'],
            'licence_holder_name' => ['required', 'string', 'max:255'],
            'issuing_authority' => ['required', 'string', 'max:255'],
            'licensed_premises_address' => ['required', 'string', 'max:1000'],
            'issue_date' => ['nullable', 'date'],
            'valid_from' => ['nullable', 'date'],
            'valid_until' => ['nullable', 'date'],
            'validity_notes' => ['nullable', 'string', 'max:255'],
            'renewal_reminder_days' => ['required', 'integer', 'min:1', 'max:365'],
            'status' => ['required', 'in:active,expiring_soon,expired,archived'],
            'notes' => ['nullable', 'string'],
            'original_document' => ['nullable', 'file', 'mimes:pdf,png,jpg,jpeg', 'max:5120'],
            'redacted_certificate' => ['nullable', 'file', 'mimes:pdf,png,jpg,jpeg,webp,svg', 'max:5120'],
        ]);

        $validated['is_redacted_approved'] = $request->boolean('is_redacted_approved');
        $validated['is_mandatory_disclosure'] = $request->boolean('is_mandatory_disclosure');
        $validated['is_publicly_visible'] = $request->boolean('is_publicly_visible');

        unset($validated['original_document'], $validated['redacted_certificate']);

        return $validated;
    }
}
