<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\Page;
use App\Services\MediaStorageService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $staticUrls = [
            route('home'),
            route('about'),
            route('drug-licence'),
            route('pharmacists'),
            route('medicines.index'),
            route('prices.index'),
            route('services'),
            route('gallery'),
            route('faqs'),
            route('contact'),
        ];

        $pages = Page::query()->where('is_published', true)->get(['slug', 'updated_at']);
        $medicines = Medicine::query()->publicCatalog()->get(['slug', 'updated_at']);

        $xml = view('public.seo.sitemap', compact('staticUrls', 'pages', 'medicines'))->render();

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /admin/',
            'Allow: /',
            'Sitemap: '.route('sitemap'),
        ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain']);
    }

    public function mediaFallback(string $path, MediaStorageService $media): BinaryFileResponse
    {
        $cleanPath = ltrim(str_replace('..', '', $path), '/');
        $disk = $media->publicDisk();

        abort_unless(Storage::disk($disk)->exists($cleanPath), 404);

        return response()->file(Storage::disk($disk)->path($cleanPath));
    }
}
