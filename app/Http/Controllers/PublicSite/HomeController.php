<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\DrugLicence;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\GalleryCategory;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Models\Page;
use App\Models\Pharmacist;
use App\Models\Service;
use App\Services\SiteDataService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(SiteDataService $siteData): View
    {
        $profile = $siteData->profile();
        $banners = Banner::query()->active()->get();
        $licences = DrugLicence::query()->publiclyVisible()->limit(3)->get();
        $pharmacists = Pharmacist::query()->publiclyVisible()->limit(4)->get();
        $featuredCategories = MedicineCategory::query()->active()->where('is_featured', true)->withCount('medicines')->limit(8)->get();
        $featuredMedicines = Medicine::query()->publicCatalog()->with(['category', 'manufacturer', 'stock', 'price'])
            ->orderByDesc('is_featured')->orderBy('name')->limit(8)->get();
        $services = Service::query()->published()->limit(6)->get();
        $galleryItems = Gallery::query()->published()->with('category')->limit(6)->get();
        $faqs = Faq::query()->published()->limit(5)->get();
        $seo = $siteData->seoFor('home');

        return view('public.home', compact(
            'profile',
            'banners',
            'licences',
            'pharmacists',
            'featuredCategories',
            'featuredMedicines',
            'services',
            'galleryItems',
            'faqs',
            'seo'
        ));
    }

    public function about(SiteDataService $siteData): View
    {
        $profile = $siteData->profile();
        $pharmacists = Pharmacist::query()->publiclyVisible()->get();
        $licences = DrugLicence::query()->publiclyVisible()->orderBy('id')->get();
        $services = Service::query()->published()->get();
        $galleryItems = Gallery::query()->published()->with('category')->limit(6)->get();
        $seo = $siteData->seoFor('about', 'About Us');

        return view('public.about', compact('profile', 'pharmacists', 'licences', 'services', 'galleryItems', 'seo'));
    }

    public function drugLicence(SiteDataService $siteData): View
    {
        $profile = $siteData->profile();
        $licences = DrugLicence::query()->publiclyVisible()->orderBy('id')->get();
        $seo = $siteData->seoFor('drug_licence', 'Drug Licence & Regulatory Disclosure');

        return view('public.drug-licence', compact('profile', 'licences', 'seo'));
    }

    public function pharmacists(SiteDataService $siteData): View
    {
        $profile = $siteData->profile();
        $pharmacists = Pharmacist::query()->publiclyVisible()->get();
        $seo = $siteData->seoFor('pharmacists', 'Registered Pharmacists');

        return view('public.pharmacists', compact('profile', 'pharmacists', 'seo'));
    }

    public function services(SiteDataService $siteData): View
    {
        $profile = $siteData->profile();
        $services = Service::query()->published()->get();
        $seo = $siteData->seoFor('services', 'Pharmacy Services');

        return view('public.services', compact('profile', 'services', 'seo'));
    }

    public function gallery(Request $request, SiteDataService $siteData): View
    {
        $categorySlug = $request->query('category');
        $categories = GalleryCategory::query()->where('is_active', true)->orderBy('display_order')->get();
        $items = Gallery::query()
            ->published()
            ->with('category')
            ->when(filled($categorySlug), fn ($q) => $q->whereHas('category', fn ($cq) => $cq->where('slug', $categorySlug)))
            ->paginate(18)
            ->withQueryString();
        $seo = $siteData->seoFor('gallery', 'Pharmacy Gallery');

        return view('public.gallery', compact('categories', 'items', 'categorySlug', 'seo'));
    }

    public function faqs(SiteDataService $siteData): View
    {
        $faqs = Faq::query()->published()->get()->groupBy('category');
        $seo = $siteData->seoFor('faqs', 'Frequently Asked Questions');

        return view('public.faqs', compact('faqs', 'seo'));
    }

    public function page(string $slug, SiteDataService $siteData): View
    {
        $page = Page::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();
        $seo = [
            'title' => $page->meta_title ?: $page->title.' | '.($siteData->profile()?->pharmacy_name ?? config('app.name')),
            'description' => $page->meta_description ?: $page->subtitle ?: '',
            'keywords' => '',
            'canonical' => $page->canonical_url ?: url()->current(),
            'og_title' => $page->meta_title ?: $page->title,
            'og_description' => $page->meta_description ?: $page->subtitle ?: '',
            'og_image' => null,
            'robots' => 'index,follow',
            'schema_type' => 'WebPage',
            'ga_id' => null,
            'gsc_meta' => null,
        ];

        return view('public.page', compact('page', 'seo'));
    }
}
