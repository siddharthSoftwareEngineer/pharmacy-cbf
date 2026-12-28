<?php

namespace App\Services;

use App\Models\NavigationMenu;
use App\Models\Page;
use App\Models\PharmacyProfile;
use App\Models\SeoSetting;
use App\Models\WebsiteSetting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class SiteDataService
{
    protected ?PharmacyProfile $memoizedProfile = null;

    protected bool $profileLoaded = false;

    protected ?Collection $memoizedHeaderMenus = null;

    /**
     * @var array<string, Collection>
     */
    protected array $memoizedFooterMenus = [];

    protected ?Collection $memoizedLegalPages = null;

    public function __construct(
        protected MediaStorageService $mediaStorage,
    ) {}

    public function profile(): ?PharmacyProfile
    {
        if (! $this->profileLoaded) {
            $this->memoizedProfile = PharmacyProfile::query()
                ->with(['openingHours'])
                ->first();
            $this->profileLoaded = true;
        }

        return $this->memoizedProfile;
    }

    /**
     * @return array<string, mixed>
     */
    public function appearance(): array
    {
        return [
            'primary_color' => WebsiteSetting::getValue('primary_color', '#0F766E'),
            'secondary_color' => WebsiteSetting::getValue('secondary_color', '#FFFFFF'),
            'accent_color' => WebsiteSetting::getValue('accent_color', '#0F2942'),
            'font_family' => WebsiteSetting::getValue('font_family', 'Plus Jakarta Sans'),
            'show_hero_section' => WebsiteSetting::getValue('show_hero_section', '1') === '1',
            'show_why_choose_us' => WebsiteSetting::getValue('show_why_choose_us', '1') === '1',
            'show_gallery_section' => WebsiteSetting::getValue('show_gallery_section', '1') === '1',
            'show_faq_section' => WebsiteSetting::getValue('show_faq_section', '1') === '1',
            'show_services_section' => WebsiteSetting::getValue('show_services_section', '1') === '1',
            'show_categories_section' => WebsiteSetting::getValue('show_categories_section', '1') === '1',
            'footer_text' => WebsiteSetting::getValue('footer_text', 'Designed & Developed by CodeBitsFlow Software Solutions Pvt. Ltd.'),
            'show_codebitsflow_branding' => WebsiteSetting::getValue('show_codebitsflow_branding', '1') === '1',
            'header_announcement' => WebsiteSetting::getValue('header_announcement', ''),
            'header_cta_text' => WebsiteSetting::getValue('header_cta_text', 'Check Medicine Stock'),
            'header_cta_url' => self::resolveUrl(WebsiteSetting::getValue('header_cta_url', '/medicines'), 'medicines.index'),
            // Mandatory compliance disclosures remain visible by policy
            'show_mandatory_licences' => true,
            'show_mandatory_pharmacists' => true,
            'show_price_transparency_link' => WebsiteSetting::getValue('show_price_transparency_link', '1') === '1',
            'show_quantity_in_public_directory' => WebsiteSetting::getValue('show_quantity_in_public_directory', '1') === '1',
            'show_mrp_in_public_directory' => WebsiteSetting::getValue('show_mrp_in_public_directory', '1') === '1',
            'show_selling_price_in_public_directory' => WebsiteSetting::getValue('show_selling_price_in_public_directory', '1') === '1',
            'show_ptr_in_price_page' => WebsiteSetting::getValue('show_ptr_in_price_page', '0') === '1',
        ];
    }

    public function headerMenus(): Collection
    {
        return $this->memoizedHeaderMenus ??= NavigationMenu::query()
            ->location('header')
            ->with('children')
            ->get();
    }

    public function footerMenus(string $location = 'footer_quick'): Collection
    {
        return $this->memoizedFooterMenus[$location] ??= NavigationMenu::query()
            ->location($location)
            ->get();
    }

    public function legalPages(): Collection
    {
        return $this->memoizedLegalPages ??= Page::query()
            ->where('is_published', true)
            ->whereIn('page_type', ['privacy_policy', 'terms_conditions', 'medical_disclaimer', 'regulatory_disclosure'])
            ->get();
    }

    public function seoFor(string $pageKey, ?string $fallbackTitle = null, ?string $fallbackDescription = null): array
    {
        $seo = SeoSetting::query()->where('page_key', $pageKey)->first();
        $profile = $this->profile();
        $pharmacyName = $profile?->pharmacy_name ?? config('app.name');

        return [
            'title' => $seo?->meta_title ?: ($fallbackTitle ? "{$fallbackTitle} | {$pharmacyName}" : $pharmacyName),
            'description' => $seo?->meta_description ?: ($fallbackDescription ?? $profile?->short_intro ?? ''),
            'keywords' => $seo?->meta_keywords ?? '',
            'canonical' => $seo?->canonical_url ?: url()->current(),
            'og_title' => $seo?->og_title ?: ($seo?->meta_title ?: $fallbackTitle ?: $pharmacyName),
            'og_description' => $seo?->og_description ?: ($seo?->meta_description ?: $fallbackDescription ?? ''),
            'og_image' => $this->mediaStorage->publicUrl($seo?->og_image_path ?: $profile?->logo_path),
            'robots' => $seo?->robots_directive ?: 'index,follow',
            'schema_type' => $seo?->schema_type ?: 'Pharmacy',
            'ga_id' => $seo?->google_analytics_id ?: SeoSetting::query()->whereNotNull('google_analytics_id')->value('google_analytics_id'),
            'gsc_meta' => $seo?->google_search_console_meta ?: SeoSetting::query()->whereNotNull('google_search_console_meta')->value('google_search_console_meta'),
        ];
    }

    public static function resolveUrl(?string $path, ?string $fallbackRoute = null): string
    {
        $trimmed = trim((string) $path);

        if ($trimmed === '') {
            return $fallbackRoute && app('router')->has($fallbackRoute) ? route($fallbackRoute) : url('/');
        }

        if (Str::startsWith($trimmed, ['http://', 'https://', 'mailto:', 'tel:', '#'])) {
            return $trimmed;
        }

        $basePath = rtrim(request()->getBaseUrl(), '/');
        if ($basePath !== '' && ($trimmed === $basePath || Str::startsWith($trimmed, $basePath.'/'))) {
            $trimmed = Str::after($trimmed, $basePath);
        }

        $pathPart = $trimmed;
        $suffix = '';
        if (preg_match('/^([^?#]*)([?#].*)$/', $trimmed, $matches) === 1) {
            $pathPart = $matches[1];
            $suffix = $matches[2];
        }

        return url('/'.ltrim($pathPart, '/')).$suffix;
    }

    public function clearAllCache(): void
    {
        $this->memoizedProfile = null;
        $this->profileLoaded = false;
        $this->memoizedHeaderMenus = null;
        $this->memoizedFooterMenus = [];
        $this->memoizedLegalPages = null;

        Cache::forget('site_pharmacy_profile');
        Cache::forget('site_pharmacy_profile_v1');
        Cache::forget('site_header_menus');
        Cache::forget('site_header_menus_v1');
        Cache::forget('site_footer_menus_footer_quick');
        Cache::forget('site_footer_menus_footer_quick_v1');
        Cache::forget('site_footer_menus_footer_compliance');
        Cache::forget('site_footer_menus_footer_compliance_v1');
        Cache::forget('site_legal_pages');
        Cache::forget('site_legal_pages_v1');
        WebsiteSetting::clearCache();
    }
}
