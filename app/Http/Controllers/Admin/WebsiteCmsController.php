<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\GalleryCategory;
use App\Models\NavigationMenu;
use App\Models\Page;
use App\Models\PharmacyProfile;
use App\Models\SeoSetting;
use App\Models\Service;
use App\Models\WebsiteSetting;
use App\Services\ActivityLogger;
use App\Services\MediaStorageService;
use App\Services\SiteDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WebsiteCmsController extends Controller
{
    public function banners(): View
    {
        $banners = Banner::query()->orderBy('display_order')->get();

        return view('admin.cms.banners', compact('banners'));
    }

    public function storeBanner(Request $request, MediaStorageService $media, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'badge_text' => ['nullable', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'button_text' => ['nullable', 'string', 'max:80'],
            'button_url' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'desktop_image' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:4096'],
            'mobile_image' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:4096'],
        ]);

        $payload = collect($data)->except(['desktop_image', 'mobile_image'])->toArray();
        $payload['display_order'] = (int) ($data['display_order'] ?? 0);
        $payload['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('desktop_image')) {
            $payload['desktop_image_path'] = $media->storePublic($request->file('desktop_image'), 'banners');
        }
        if ($request->hasFile('mobile_image')) {
            $payload['mobile_image_path'] = $media->storePublic($request->file('mobile_image'), 'banners');
        }

        $banner = Banner::create($payload);
        $logger->log('banner_created', 'website_cms', $banner, $banner->title);

        return back()->with('success', 'Homepage banner added.');
    }

    public function updateBanner(Request $request, Banner $banner, MediaStorageService $media, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'badge_text' => ['nullable', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'button_text' => ['nullable', 'string', 'max:80'],
            'button_url' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'desktop_image' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:4096'],
            'mobile_image' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:4096'],
        ]);

        $payload = collect($data)->except(['desktop_image', 'mobile_image'])->toArray();
        $payload['display_order'] = (int) ($data['display_order'] ?? 0);
        $payload['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('desktop_image')) {
            $media->deletePublic($banner->desktop_image_path);
            $payload['desktop_image_path'] = $media->storePublic($request->file('desktop_image'), 'banners');
        }
        if ($request->hasFile('mobile_image')) {
            $media->deletePublic($banner->mobile_image_path);
            $payload['mobile_image_path'] = $media->storePublic($request->file('mobile_image'), 'banners');
        }

        $banner->update($payload);
        $logger->log('banner_updated', 'website_cms', $banner, $banner->title);

        return back()->with('success', 'Banner updated.');
    }

    public function deleteBanner(Banner $banner, MediaStorageService $media, ActivityLogger $logger): RedirectResponse
    {
        $media->deletePublic($banner->desktop_image_path);
        $media->deletePublic($banner->mobile_image_path);
        $banner->delete();
        $logger->log('banner_deleted', 'website_cms', $banner, $banner->title);

        return back()->with('success', 'Banner deleted.');
    }

    public function about(): View
    {
        $profile = PharmacyProfile::query()->firstOrFail();

        return view('admin.cms.about', compact('profile'));
    }

    public function updateAbout(Request $request, SiteDataService $siteData, ActivityLogger $logger): RedirectResponse
    {
        $profile = PharmacyProfile::query()->firstOrFail();
        $data = $request->validate([
            'short_intro' => ['required', 'string', 'max:1000'],
            'description' => ['required', 'string'],
            'mission' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'achievements_text' => ['nullable', 'string'],
            'facilities_text' => ['nullable', 'string'],
        ]);

        $profile->update([
            'short_intro' => $data['short_intro'],
            'description' => $data['description'],
            'mission' => $data['mission'] ?? null,
            'vision' => $data['vision'] ?? null,
            'achievements' => collect(preg_split('/\r\n|\r|\n/', (string) ($data['achievements_text'] ?? '')))->map('trim')->filter()->values()->all(),
            'facilities' => collect(preg_split('/\r\n|\r|\n/', (string) ($data['facilities_text'] ?? '')))->map('trim')->filter()->values()->all(),
        ]);

        $siteData->clearAllCache();
        $logger->log('about_updated', 'website_cms', $profile, 'About Us Content');

        return back()->with('success', 'About Us content updated.');
    }

    public function services(): View
    {
        $services = Service::query()->orderBy('display_order')->get();

        return view('admin.cms.services', compact('services'));
    }

    public function storeService(Request $request, MediaStorageService $media, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'icon' => ['nullable', 'string', 'max:60'],
            'short_description' => ['required', 'string', 'max:500'],
            'detailed_description' => ['nullable', 'string'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
        ]);

        $slug = Str::slug($data['name']);
        if (Service::where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(4));
        }

        $service = Service::create([
            'name' => $data['name'],
            'slug' => $slug,
            'icon' => $data['icon'] ?? 'stethoscope',
            'image_path' => $request->hasFile('image') ? $media->storePublic($request->file('image'), 'services') : null,
            'short_description' => $data['short_description'],
            'detailed_description' => $data['detailed_description'] ?? null,
            'enquiry_enabled' => $request->boolean('enquiry_enabled', true),
            'display_order' => (int) ($data['display_order'] ?? 0),
            'is_published' => $request->boolean('is_published', true),
        ]);

        $logger->log('service_created', 'website_cms', $service, $service->name);

        return back()->with('success', 'Service added.');
    }

    public function updateService(Request $request, Service $service, MediaStorageService $media, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'icon' => ['nullable', 'string', 'max:60'],
            'short_description' => ['required', 'string', 'max:500'],
            'detailed_description' => ['nullable', 'string'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
        ]);

        $payload = [
            'name' => $data['name'],
            'icon' => $data['icon'] ?? $service->icon,
            'short_description' => $data['short_description'],
            'detailed_description' => $data['detailed_description'] ?? null,
            'enquiry_enabled' => $request->boolean('enquiry_enabled'),
            'display_order' => (int) ($data['display_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
        ];

        if ($request->hasFile('image')) {
            $media->deletePublic($service->image_path);
            $payload['image_path'] = $media->storePublic($request->file('image'), 'services');
        }

        $service->update($payload);
        $logger->log('service_updated', 'website_cms', $service, $service->name);

        return back()->with('success', 'Service updated.');
    }

    public function deleteService(Service $service, MediaStorageService $media, ActivityLogger $logger): RedirectResponse
    {
        $media->deletePublic($service->image_path);
        $service->delete();
        $logger->log('service_deleted', 'website_cms', $service, $service->name);

        return back()->with('success', 'Service deleted.');
    }

    public function gallery(): View
    {
        $categories = GalleryCategory::query()->orderBy('display_order')->get();
        $items = Gallery::query()->with('category')->orderBy('display_order')->paginate(24);

        return view('admin.cms.gallery', compact('categories', 'items'));
    }

    public function storeGalleryCategory(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:120']]);
        GalleryCategory::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']).'-'.Str::lower(Str::random(3)),
            'is_active' => true,
        ]);

        return back()->with('success', 'Gallery category created.');
    }

    public function storeGallery(Request $request, MediaStorageService $media, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'gallery_category_id' => ['required', 'exists:gallery_categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'caption' => ['nullable', 'string', 'max:500'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['file', 'mimes:png,jpg,jpeg,webp,svg', 'max:4096'],
        ]);

        foreach ($request->file('images') as $idx => $file) {
            $path = $media->storePublic($file, 'gallery');
            $item = Gallery::create([
                'gallery_category_id' => $data['gallery_category_id'],
                'title' => $data['title'].(count($request->file('images')) > 1 ? ' #'.($idx + 1) : ''),
                'caption' => $data['caption'] ?? null,
                'alt_text' => $data['alt_text'] ?? $data['title'],
                'image_path' => $path,
                'display_order' => (int) ($data['display_order'] ?? 0) + $idx,
                'is_published' => true,
            ]);
            $logger->log('gallery_image_uploaded', 'website_cms', $item, $item->title);
        }

        return back()->with('success', 'Gallery image(s) uploaded.');
    }

    public function updateGallery(Request $request, Gallery $gallery, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'gallery_category_id' => ['required', 'exists:gallery_categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'caption' => ['nullable', 'string', 'max:500'],
            'display_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $gallery->update([
            'gallery_category_id' => $data['gallery_category_id'],
            'title' => $data['title'],
            'caption' => $data['caption'] ?? null,
            'display_order' => (int) ($data['display_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
        ]);

        $logger->log('gallery_updated', 'website_cms', $gallery, $gallery->title);

        return back()->with('success', 'Gallery item updated.');
    }

    public function deleteGallery(Gallery $gallery, MediaStorageService $media, ActivityLogger $logger): RedirectResponse
    {
        $media->deletePublic($gallery->image_path);
        $gallery->delete();
        $logger->log('gallery_deleted', 'website_cms', $gallery, $gallery->title);

        return back()->with('success', 'Gallery image deleted.');
    }

    public function faqs(): View
    {
        $faqs = Faq::query()->orderBy('display_order')->paginate(25);

        return view('admin.cms.faqs', compact('faqs'));
    }

    public function storeFaq(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'category' => ['required', 'string', 'max:100'],
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
            'display_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $faq = Faq::create([
            'category' => $data['category'],
            'question' => $data['question'],
            'answer' => $data['answer'],
            'display_order' => (int) ($data['display_order'] ?? 0),
            'is_published' => $request->boolean('is_published', true),
        ]);

        $logger->log('faq_created', 'website_cms', $faq, $faq->question);

        return back()->with('success', 'FAQ added.');
    }

    public function updateFaq(Request $request, Faq $faq, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'category' => ['required', 'string', 'max:100'],
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
            'display_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $faq->update([
            'category' => $data['category'],
            'question' => $data['question'],
            'answer' => $data['answer'],
            'display_order' => (int) ($data['display_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
        ]);

        $logger->log('faq_updated', 'website_cms', $faq, $faq->question);

        return back()->with('success', 'FAQ updated.');
    }

    public function deleteFaq(Faq $faq, ActivityLogger $logger): RedirectResponse
    {
        $faq->delete();
        $logger->log('faq_deleted', 'website_cms', $faq, $faq->question);

        return back()->with('success', 'FAQ deleted.');
    }

    public function pages(): View
    {
        $pages = Page::query()->orderByDesc('is_system_page')->orderBy('title')->get();

        return view('admin.cms.pages', compact('pages'));
    }

    public function editPage(?Page $page = null): View
    {
        return view('admin.cms.page-form', [
            'page' => $page ?? new Page(['page_type' => 'custom', 'is_published' => true]),
        ]);
    }

    public function savePage(Request $request, ?Page $page, SiteDataService $siteData, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'canonical_url' => ['nullable', 'url', 'max:500'],
        ]);

        $slug = Str::slug($data['slug']);
        $payload = [
            'title' => $data['title'],
            'slug' => $page && $page->is_system_page ? $page->slug : $slug,
            'subtitle' => $data['subtitle'] ?? null,
            'content' => $data['content'],
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'canonical_url' => $data['canonical_url'] ?? null,
            'is_published' => ($page && $page->page_type === 'regulatory_disclosure') ? true : $request->boolean('is_published', true),
            'updated_by' => Auth::id(),
        ];

        if ($page && $page->exists) {
            $page->update($payload);
            $logger->log('page_updated', 'website_cms', $page, $page->title);
        } else {
            $payload['page_type'] = 'custom';
            $page = Page::create($payload);
            $logger->log('page_created', 'website_cms', $page, $page->title);
        }

        $siteData->clearAllCache();

        return redirect()->route('admin.cms.pages')->with('success', 'Page saved successfully.');
    }

    public function deletePage(Page $page, SiteDataService $siteData, ActivityLogger $logger): RedirectResponse
    {
        if ($page->is_system_page) {
            return back()->withErrors(['error' => 'Mandatory legal/system pages cannot be deleted.']);
        }

        $page->delete();
        $siteData->clearAllCache();
        $logger->log('page_deleted', 'website_cms', $page, $page->title);

        return back()->with('success', 'Custom page deleted.');
    }

    public function navigation(): View
    {
        $menus = NavigationMenu::query()->with('parent')->orderBy('location')->orderBy('display_order')->get();
        $parents = NavigationMenu::query()->whereNull('parent_id')->orderBy('label')->get();

        return view('admin.cms.navigation', compact('menus', 'parents'));
    }

    public function storeNavigation(Request $request, SiteDataService $siteData, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'location' => ['required', 'in:header,footer_quick,footer_compliance'],
            'parent_id' => ['nullable', 'exists:navigation_menus,id'],
            'label' => ['required', 'string', 'max:100'],
            'url' => ['nullable', 'string', 'max:255'],
            'route_name' => ['nullable', 'string', 'max:120'],
            'target' => ['required', 'in:_self,_blank'],
            'display_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $menu = NavigationMenu::create(array_merge($data, [
            'display_order' => (int) ($data['display_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]));

        $siteData->clearAllCache();
        $logger->log('navigation_created', 'website_cms', $menu, $menu->label);

        return back()->with('success', 'Menu item added.');
    }

    public function updateNavigation(Request $request, NavigationMenu $menu, SiteDataService $siteData, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'url' => ['nullable', 'string', 'max:255'],
            'route_name' => ['nullable', 'string', 'max:120'],
            'display_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $menu->update(array_merge($data, [
            'display_order' => (int) ($data['display_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]));

        $siteData->clearAllCache();
        $logger->log('navigation_updated', 'website_cms', $menu, $menu->label);

        return back()->with('success', 'Menu item updated.');
    }

    public function deleteNavigation(NavigationMenu $menu, SiteDataService $siteData, ActivityLogger $logger): RedirectResponse
    {
        $menu->delete();
        $siteData->clearAllCache();
        $logger->log('navigation_deleted', 'website_cms', $menu, $menu->label);

        return back()->with('success', 'Menu item deleted.');
    }

    public function headerSettings(): View
    {
        $settings = WebsiteSetting::query()->where('group', 'header')->get()->keyBy('key');

        return view('admin.cms.header', compact('settings'));
    }

    public function updateHeaderSettings(Request $request, SiteDataService $siteData, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'header_announcement' => ['nullable', 'string', 'max:255'],
            'header_cta_text' => ['nullable', 'string', 'max:60'],
            'header_cta_url' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($data as $key => $value) {
            WebsiteSetting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => 'header', 'label' => $key]);
        }

        $siteData->clearAllCache();
        $logger->log('header_settings_updated', 'website_cms', null, 'Header Settings');

        return back()->with('success', 'Header settings saved.');
    }

    public function footerSettings(): View
    {
        $settings = WebsiteSetting::query()->where('group', 'footer')->get()->keyBy('key');

        return view('admin.cms.footer', compact('settings'));
    }

    public function updateFooterSettings(Request $request, SiteDataService $siteData, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'footer_text' => ['required', 'string', 'max:255'],
        ]);

        WebsiteSetting::updateOrCreate(['key' => 'footer_text'], ['value' => $data['footer_text'], 'group' => 'footer', 'label' => 'Footer Attribution']);
        WebsiteSetting::updateOrCreate(['key' => 'show_codebitsflow_branding'], ['value' => $request->boolean('show_codebitsflow_branding') ? '1' : '0', 'group' => 'footer', 'label' => 'CodeBitsFlow Branding']);

        $siteData->clearAllCache();
        $logger->log('footer_settings_updated', 'website_cms', null, 'Footer Settings');

        return back()->with('success', 'Footer settings saved.');
    }

    public function appearance(): View
    {
        $appearance = app(SiteDataService::class)->appearance();

        return view('admin.cms.appearance', compact('appearance'));
    }

    public function updateAppearance(Request $request, MediaStorageService $media, SiteDataService $siteData, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'primary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'font_family' => ['required', 'string', 'max:80'],
            'logo' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'favicon' => ['nullable', 'file', 'mimes:png,ico,svg', 'max:1024'],
        ]);

        foreach (['primary_color', 'secondary_color', 'accent_color', 'font_family'] as $key) {
            WebsiteSetting::updateOrCreate(['key' => $key], ['value' => $data[$key], 'group' => 'appearance', 'label' => $key]);
        }

        foreach (['show_hero_section', 'show_categories_section', 'show_services_section', 'show_why_choose_us', 'show_gallery_section', 'show_faq_section'] as $toggle) {
            WebsiteSetting::updateOrCreate(['key' => $toggle], ['value' => $request->boolean($toggle) ? '1' : '0', 'group' => 'sections', 'label' => $toggle]);
        }

        $profile = PharmacyProfile::query()->first();
        if ($profile) {
            if ($request->hasFile('logo')) {
                $profile->update(['logo_path' => $media->storePublic($request->file('logo'), 'branding')]);
            }
            if ($request->hasFile('favicon')) {
                $profile->update(['favicon_path' => $media->storePublic($request->file('favicon'), 'branding')]);
            }
        }

        $siteData->clearAllCache();
        $logger->log('appearance_updated', 'website_cms', null, 'Website Appearance');

        return back()->with('success', 'Website appearance updated.');
    }

    public function seo(): View
    {
        $seoPages = SeoSetting::query()->orderBy('id')->get();

        return view('admin.cms.seo', compact('seoPages'));
    }

    public function updateSeo(Request $request, SeoSetting $seo, MediaStorageService $media, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'canonical_url' => ['nullable', 'url', 'max:500'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string', 'max:500'],
            'robots_directive' => ['required', 'string', 'max:80'],
            'google_analytics_id' => ['nullable', 'string', 'max:60'],
            'google_search_console_meta' => ['nullable', 'string', 'max:255'],
            'og_image' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('og_image')) {
            $media->deletePublic($seo->og_image_path);
            $data['og_image_path'] = $media->storePublic($request->file('og_image'), 'seo');
        }
        unset($data['og_image']);

        $seo->update($data);
        $logger->log('seo_updated', 'website_cms', $seo, $seo->page_label);

        return back()->with('success', "SEO settings updated for [{$seo->page_label}].");
    }
}
