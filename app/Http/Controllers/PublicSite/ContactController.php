<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Medicine;
use App\Models\Service;
use App\Models\SystemSetting;
use App\Services\NotificationService;
use App\Services\SiteDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(Request $request, SiteDataService $siteData): View
    {
        $profile = $siteData->profile();
        $seo = $siteData->seoFor('contact', 'Contact Us');
        $prefillService = $request->query('service') ? Service::find($request->query('service')) : null;
        $prefillMedicine = $request->query('medicine') ? Medicine::find($request->query('medicine')) : null;

        return view('public.contact', compact('profile', 'seo', 'prefillService', 'prefillMedicine'));
    }

    public function store(Request $request, NotificationService $notificationService, SiteDataService $siteData): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:255'],
            'mobile_number' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:2000'],
            'service_id' => ['nullable', 'exists:services,id'],
            'medicine_id' => ['nullable', 'exists:medicines,id'],
        ]);

        $enquiry = Enquiry::create([
            'reference_number' => 'ENQ-'.now()->format('Ymd').'-'.strtoupper(Str::random(4)),
            'full_name' => $data['full_name'],
            'email' => $data['email'] ?? null,
            'mobile_number' => $data['mobile_number'],
            'subject' => $data['subject'],
            'service_id' => $data['service_id'] ?? null,
            'medicine_id' => $data['medicine_id'] ?? null,
            'message' => $data['message'],
            'status' => 'new',
            'source_page' => $request->input('source_page', 'contact'),
            'ip_address' => $request->ip(),
        ]);

        $notificationService->notifyAdmins(
            category: 'enquiries',
            severity: 'info',
            title: "New Customer Enquiry ({$enquiry->reference_number})",
            message: "{$enquiry->full_name} ({$enquiry->mobile_number}): {$enquiry->subject}",
            actionUrl: route('admin.enquiries.show', $enquiry),
        );

        if (SystemSetting::getValue('enquiry_email_notifications', '0') === '1') {
            $recipient = $siteData->profile()?->email ?: SystemSetting::getValue('notify_email_recipient');
            if (filled($recipient)) {
                try {
                    Mail::raw(
                        "New Customer Enquiry [{$enquiry->reference_number}]\nName: {$enquiry->full_name}\nMobile: {$enquiry->mobile_number}\nSubject: {$enquiry->subject}\n\n{$enquiry->message}",
                        fn ($mail) => $mail->to($recipient)->subject("New Pharmacy Enquiry: {$enquiry->subject}")
                    );
                } catch (\Throwable) {
                    // Fail gracefully if SMTP isn't configured
                }
            }
        }

        return back()->with('success', "Thank you! Your enquiry has been submitted with reference number {$enquiry->reference_number}.");
    }
}
