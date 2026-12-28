<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PharmacyProfile;
use App\Models\QrCode;
use App\Services\MediaStorageService;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class QrCodeController extends Controller
{
    public function index(): View
    {
        $qrCodes = QrCode::query()->with('generator')->orderBy('id')->get();
        $profile = PharmacyProfile::query()->first();

        return view('admin.qr-codes.index', compact('qrCodes', 'profile'));
    }

    public function regenerate(Request $request, QrCodeService $qrCodeService): RedirectResponse
    {
        $data = $request->validate([
            'base_url' => ['nullable', 'url', 'max:255'],
        ]);

        $qrCodeService->generateAll($data['base_url'] ?: config('app.url'));

        return back()->with('success', 'All pharmacy QR codes regenerated successfully.');
    }

    public function download(QrCode $qrCode, string $format, MediaStorageService $media): Response
    {
        abort_unless(in_array($format, ['svg', 'png'], true), 404);

        $path = $format === 'svg' ? $qrCode->svg_path : $qrCode->png_path;
        $disk = $media->publicDisk();

        abort_if(blank($path) || ! Storage::disk($disk)->exists($path), 404);

        $filename = $qrCode->code_key.'-qr.'.$format;

        return Storage::disk($disk)->download($path, $filename);
    }

    public function poster(QrCode $qrCode): View
    {
        $profile = PharmacyProfile::query()->first();

        return view('admin.qr-codes.poster', compact('qrCode', 'profile'));
    }
}
