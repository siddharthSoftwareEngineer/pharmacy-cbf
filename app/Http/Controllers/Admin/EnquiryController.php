<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\EnquiryNote;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $status = $request->query('status');

        $enquiries = Enquiry::query()
            ->with(['service', 'medicine'])
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('full_name', 'like', "%{$search}%")->orWhere('mobile_number', 'like', "%{$search}%")->orWhere('subject', 'like', "%{$search}%")->orWhere('reference_number', 'like', "%{$search}%")))
            ->when(filled($status), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.enquiries.index', compact('enquiries', 'search', 'status'));
    }

    public function show(Enquiry $enquiry): View
    {
        $enquiry->load(['service', 'medicine', 'notes.author']);

        return view('admin.enquiries.show', compact('enquiry'));
    }

    public function updateStatus(Request $request, Enquiry $enquiry, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,contacted,resolved,archived'],
        ]);

        $previous = $enquiry->status;
        $enquiry->update([
            'status' => $data['status'],
            'assigned_to' => Auth::id(),
            'resolved_at' => $data['status'] === 'resolved' ? now() : $enquiry->resolved_at,
        ]);

        $logger->log('enquiry_status_updated', 'enquiries', $enquiry, $enquiry->reference_number, ['status' => $previous], ['status' => $data['status']]);

        return back()->with('success', 'Enquiry status updated.');
    }

    public function addNote(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $data = $request->validate([
            'note' => ['required', 'string', 'max:2000'],
        ]);

        EnquiryNote::create([
            'enquiry_id' => $enquiry->id,
            'user_id' => Auth::id(),
            'note' => $data['note'],
        ]);

        return back()->with('success', 'Internal note added.');
    }

    public function destroy(Enquiry $enquiry, ActivityLogger $logger): RedirectResponse
    {
        $enquiry->delete();
        $logger->log('enquiry_deleted', 'enquiries', $enquiry, $enquiry->reference_number);

        return redirect()->route('admin.enquiries.index')->with('success', 'Enquiry archived.');
    }

    public function export(): StreamedResponse
    {
        $enquiries = Enquiry::query()->latest()->get();

        return response()->streamDownload(function () use ($enquiries): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Reference', 'Full Name', 'Mobile', 'Email', 'Subject', 'Status', 'Created At']);
            foreach ($enquiries as $e) {
                fputcsv($handle, [
                    $e->reference_number,
                    $e->full_name,
                    $e->mobile_number,
                    $e->email,
                    $e->subject,
                    $e->status,
                    $e->created_at?->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($handle);
        }, 'enquiries-'.now()->format('Ymd_His').'.csv', ['Content-Type' => 'text/csv']);
    }
}
