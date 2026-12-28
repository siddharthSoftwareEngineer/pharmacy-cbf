<?php

namespace App\Services;

use App\Models\QrCode;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode as ChillerlanQRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Facades\Auth;

class QrCodeService
{
    public function __construct(
        protected MediaStorageService $mediaStorage,
        protected ActivityLogger $activityLogger,
    ) {}

    /**
     * @return array<int, QrCode>
     */
    public function generateAll(?string $baseUrl = null): array
    {
        $defaultBase = app()->runningInConsole() ? config('app.url', url('/')) : url('/');
        $base = rtrim($baseUrl ?: $defaultBase, '/');

        $definitions = [
            'homepage' => [
                'title' => 'Pharmacy Website Homepage',
                'target_url' => $base.'/',
                'description_en' => 'Scan to visit our pharmacy website for services, hours, and contact information.',
                'description_hi' => 'फार्मेसी की वेबसाइट, समय और संपर्क जानकारी देखने के लिए स्कैन करें।',
            ],
            'medicine_availability' => [
                'title' => 'Medicine Availability & Stock Directory',
                'target_url' => $base.'/medicines',
                'description_en' => 'Scan to check live medicine availability, pack size, and pricing online.',
                'description_hi' => 'दवाओं की उपलब्धता और मूल्य ऑनलाइन देखने के लिए स्कैन करें।',
            ],
            'drug_licence' => [
                'title' => 'Drug Licence & Regulatory Disclosure',
                'target_url' => $base.'/drug-licence',
                'description_en' => 'Scan to view our drug licence details and registered pharmacist information.',
                'description_hi' => 'ड्रग लाइसेंस और पंजीकृत फार्मासिस्ट विवरण देखने के लिए स्कैन करें।',
            ],
        ];

        $generated = [];
        foreach ($definitions as $key => $meta) {
            $generated[] = $this->generateOne($key, $meta['title'], $meta['target_url'], $meta['description_en'], $meta['description_hi']);
        }

        return $generated;
    }

    public function generateOne(
        string $codeKey,
        string $title,
        string $targetUrl,
        ?string $descriptionEn = null,
        ?string $descriptionHi = null,
    ): QrCode {
        $svgOptions = new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'outputBase64' => false,
            'eccLevel' => EccLevel::M,
            'addQuietzone' => true,
            'quietzoneSize' => 2,
            'svgAddXmlHeader' => true,
        ]);
        $svgContent = (string) (new ChillerlanQRCode($svgOptions))->render($targetUrl);

        $pngOptions = new QROptions([
            'outputInterface' => QRGdImagePNG::class,
            'outputBase64' => false,
            'eccLevel' => EccLevel::M,
            'scale' => 10,
            'addQuietzone' => true,
            'quietzoneSize' => 2,
        ]);
        $pngContent = (string) (new ChillerlanQRCode($pngOptions))->render($targetUrl);

        $svgPath = 'qr_codes/'.$codeKey.'.svg';
        $pngPath = 'qr_codes/'.$codeKey.'.png';

        $this->mediaStorage->storePublicContent($svgPath, $svgContent);
        $this->mediaStorage->storePublicContent($pngPath, $pngContent);

        $qr = QrCode::updateOrCreate(
            ['code_key' => $codeKey],
            [
                'title' => $title,
                'target_url' => $targetUrl,
                'svg_path' => $svgPath,
                'png_path' => $pngPath,
                'description_en' => $descriptionEn,
                'description_hi' => $descriptionHi,
                'generated_at' => now(),
                'generated_by' => Auth::id(),
            ]
        );

        $this->activityLogger->log(
            action: 'qr_generated',
            module: 'qr_codes',
            subject: $qr,
            subjectLabel: $title,
            updatedValues: ['target_url' => $targetUrl],
        );

        return $qr;
    }
}
