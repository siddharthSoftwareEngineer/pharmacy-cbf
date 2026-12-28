<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DrugLicenceController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\ImportExportController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\ManufacturerController;
use App\Http\Controllers\Admin\MedicineController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\PharmacistController;
use App\Http\Controllers\Admin\PharmacyProfileController;
use App\Http\Controllers\Admin\PriceController;
use App\Http\Controllers\Admin\QrCodeController;
use App\Http\Controllers\Admin\RegulatoryController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SystemSettingsController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\WebsiteCmsController;
use App\Http\Controllers\PublicSite\ContactController;
use App\Http\Controllers\PublicSite\HomeController;
use App\Http\Controllers\PublicSite\MedicineDirectoryController;
use App\Http\Controllers\PublicSite\SeoController;
use App\Services\SiteDataService;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Pharmacy Website Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about-us', [HomeController::class, 'about'])->name('about');
Route::get('/drug-licence', [HomeController::class, 'drugLicence'])->name('drug-licence');
Route::get('/registered-pharmacists', [HomeController::class, 'pharmacists'])->name('pharmacists');
Route::get('/medicines', [MedicineDirectoryController::class, 'index'])->name('medicines.index');
Route::get('/medicines/{medicine:slug}', [MedicineDirectoryController::class, 'show'])->name('medicines.show');
Route::get('/medicine-prices', [MedicineDirectoryController::class, 'prices'])->name('prices.index');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/faqs', [HomeController::class, 'faqs'])->name('faqs');
Route::get('/contact-us', [ContactController::class, 'index'])->name('contact');
Route::post('/contact-us', [ContactController::class, 'store'])->middleware('throttle:10,1')->name('contact.store');

Route::get('/privacy-policy', fn () => app(HomeController::class)->page('privacy-policy', app(SiteDataService::class)))->name('legal.privacy');
Route::get('/terms-conditions', fn () => app(HomeController::class)->page('terms-conditions', app(SiteDataService::class)))->name('legal.terms');
Route::get('/medical-disclaimer', fn () => app(HomeController::class)->page('medical-disclaimer', app(SiteDataService::class)))->name('legal.disclaimer');
Route::get('/regulatory-disclosure', fn () => app(HomeController::class)->page('regulatory-disclosure', app(SiteDataService::class)))->name('legal.regulatory');
Route::get('/page/{slug}', [HomeController::class, 'page'])->name('page.show');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/media/{path}', [SeoController::class, 'mediaFallback'])->where('path', '.*')->name('media.serve');

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes (No Public Registration)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
        Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
        Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
        Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
        Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
    });

    Route::middleware(['auth', 'active_staff'])->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->middleware('permission:dashboard.view')->name('dashboard');

        // Pharmacy Management
        Route::prefix('pharmacy')->name('pharmacy.')->middleware('permission:pharmacy_profile.view')->group(function (): void {
            Route::get('/profile', [PharmacyProfileController::class, 'edit'])->name('profile');
            Route::put('/profile', [PharmacyProfileController::class, 'update'])->middleware('permission:pharmacy_profile.edit')->name('profile.update');
            Route::get('/opening-hours', [PharmacyProfileController::class, 'openingHours'])->name('opening-hours');
            Route::put('/opening-hours', [PharmacyProfileController::class, 'updateOpeningHours'])->middleware('permission:pharmacy_profile.edit')->name('opening-hours.update');
        });

        // Drug Licences
        Route::prefix('licences')->name('licences.')->group(function (): void {
            Route::get('/', [DrugLicenceController::class, 'index'])->middleware('permission:drug_licences.view')->name('index');
            Route::get('/create', [DrugLicenceController::class, 'create'])->middleware('permission:drug_licences.create')->name('create');
            Route::post('/', [DrugLicenceController::class, 'store'])->middleware('permission:drug_licences.create')->name('store');
            Route::get('/{licence}/edit', [DrugLicenceController::class, 'edit'])->middleware('permission:drug_licences.edit')->name('edit');
            Route::put('/{licence}', [DrugLicenceController::class, 'update'])->middleware('permission:drug_licences.edit')->name('update');
            Route::delete('/{licence}', [DrugLicenceController::class, 'destroy'])->middleware('permission:drug_licences.delete')->name('destroy');
            Route::post('/{id}/restore', [DrugLicenceController::class, 'restore'])->middleware('permission:drug_licences.edit')->name('restore');
            Route::get('/{licence}/download-original', [DrugLicenceController::class, 'downloadOriginal'])->middleware('permission:drug_licences.view')->name('download-original');
        });

        // Registered Pharmacists
        Route::prefix('pharmacists')->name('pharmacists.')->group(function (): void {
            Route::get('/', [PharmacistController::class, 'index'])->middleware('permission:pharmacists.view')->name('index');
            Route::get('/create', [PharmacistController::class, 'create'])->middleware('permission:pharmacists.create')->name('create');
            Route::post('/', [PharmacistController::class, 'store'])->middleware('permission:pharmacists.create')->name('store');
            Route::get('/{pharmacist}/edit', [PharmacistController::class, 'edit'])->middleware('permission:pharmacists.edit')->name('edit');
            Route::put('/{pharmacist}', [PharmacistController::class, 'update'])->middleware('permission:pharmacists.edit')->name('update');
            Route::delete('/{pharmacist}', [PharmacistController::class, 'destroy'])->middleware('permission:pharmacists.delete')->name('destroy');
            Route::post('/{id}/restore', [PharmacistController::class, 'restore'])->middleware('permission:pharmacists.edit')->name('restore');
        });

        // Categories & Subcategories
        Route::prefix('categories')->name('categories.')->group(function (): void {
            Route::get('/', [CategoryController::class, 'index'])->middleware('permission:categories.view')->name('index');
            Route::post('/', [CategoryController::class, 'store'])->middleware('permission:categories.create')->name('store');
            Route::put('/{category}', [CategoryController::class, 'update'])->middleware('permission:categories.edit')->name('update');
            Route::delete('/{category}', [CategoryController::class, 'destroy'])->middleware('permission:categories.delete')->name('destroy');
            Route::get('/subcategories', [CategoryController::class, 'subcategories'])->middleware('permission:categories.view')->name('subcategories');
            Route::post('/subcategories', [CategoryController::class, 'storeSubcategory'])->middleware('permission:categories.create')->name('subcategories.store');
            Route::put('/subcategories/{subcategory}', [CategoryController::class, 'updateSubcategory'])->middleware('permission:categories.edit')->name('subcategories.update');
            Route::delete('/subcategories/{subcategory}', [CategoryController::class, 'destroySubcategory'])->middleware('permission:categories.delete')->name('subcategories.destroy');
        });

        // Manufacturers & Brands
        Route::prefix('manufacturers')->name('manufacturers.')->group(function (): void {
            Route::get('/', [ManufacturerController::class, 'index'])->middleware('permission:manufacturers.view')->name('index');
            Route::post('/', [ManufacturerController::class, 'store'])->middleware('permission:manufacturers.create')->name('store');
            Route::put('/{manufacturer}', [ManufacturerController::class, 'update'])->middleware('permission:manufacturers.edit')->name('update');
            Route::delete('/{manufacturer}', [ManufacturerController::class, 'destroy'])->middleware('permission:manufacturers.delete')->name('destroy');
            Route::get('/brands', [ManufacturerController::class, 'brands'])->middleware('permission:manufacturers.view')->name('brands');
            Route::post('/brands', [ManufacturerController::class, 'storeBrand'])->middleware('permission:manufacturers.create')->name('brands.store');
            Route::put('/brands/{brand}', [ManufacturerController::class, 'updateBrand'])->middleware('permission:manufacturers.edit')->name('brands.update');
            Route::delete('/brands/{brand}', [ManufacturerController::class, 'destroyBrand'])->middleware('permission:manufacturers.delete')->name('brands.destroy');
        });

        // Medicines
        Route::prefix('medicines')->name('medicines.')->group(function (): void {
            Route::get('/', [MedicineController::class, 'index'])->middleware('permission:medicines.view')->name('index');
            Route::get('/create', [MedicineController::class, 'create'])->middleware('permission:medicines.create')->name('create');
            Route::post('/', [MedicineController::class, 'store'])->middleware('permission:medicines.create')->name('store');
            Route::post('/bulk-action', [MedicineController::class, 'bulkAction'])->middleware('permission:medicines.edit')->name('bulk-action');
            Route::get('/{medicine}/edit', [MedicineController::class, 'edit'])->middleware('permission:medicines.edit')->name('edit');
            Route::put('/{medicine}', [MedicineController::class, 'update'])->middleware('permission:medicines.edit')->name('update');
            Route::delete('/{medicine}', [MedicineController::class, 'destroy'])->middleware('permission:medicines.delete')->name('destroy');
            Route::post('/{id}/restore', [MedicineController::class, 'restore'])->middleware('permission:medicines.edit')->name('restore');
        });

        // Inventory Management
        Route::prefix('inventory')->name('inventory.')->group(function (): void {
            Route::get('/', [InventoryController::class, 'index'])->middleware('permission:inventory.view')->name('index');
            Route::get('/low-stock', [InventoryController::class, 'lowStock'])->middleware('permission:inventory.view')->name('low-stock');
            Route::get('/out-of-stock', [InventoryController::class, 'outOfStock'])->middleware('permission:inventory.view')->name('out-of-stock');
            Route::get('/bulk-update', [InventoryController::class, 'bulkUpdateForm'])->middleware('permission:inventory.edit')->name('bulk-update');
            Route::post('/bulk-update', [InventoryController::class, 'processBulkUpdate'])->middleware('permission:inventory.edit')->name('bulk-update.process');
            Route::get('/adjustment', [InventoryController::class, 'adjustmentForm'])->middleware('permission:inventory.edit')->name('adjustment');
            Route::post('/adjustment', [InventoryController::class, 'storeAdjustment'])->middleware('permission:inventory.edit')->name('adjustment.store');
            Route::get('/history', [InventoryController::class, 'history'])->middleware('permission:inventory.view')->name('history');
            Route::get('/weekly-review', [InventoryController::class, 'weeklyReview'])->middleware('permission:inventory.view')->name('weekly-review');
            Route::post('/weekly-review/confirm', [InventoryController::class, 'confirmWeeklyReview'])->middleware('permission:inventory.edit')->name('weekly-review.confirm');
        });

        // Price Management
        Route::prefix('prices')->name('prices.')->group(function (): void {
            Route::get('/', [PriceController::class, 'index'])->middleware('permission:prices.view')->name('index');
            Route::put('/{medicine}', [PriceController::class, 'updateSingle'])->middleware('permission:prices.edit')->name('update');
            Route::get('/bulk-update', [PriceController::class, 'bulkForm'])->middleware('permission:prices.edit')->name('bulk-update');
            Route::post('/bulk-update', [PriceController::class, 'processBulk'])->middleware('permission:prices.edit')->name('bulk-update.process');
            Route::get('/history', [PriceController::class, 'history'])->middleware('permission:prices.view')->name('history');
        });

        // Import & Export
        Route::prefix('imports')->name('imports.')->group(function (): void {
            Route::get('/upload/{type?}', [ImportExportController::class, 'uploadForm'])->middleware('permission:medicines.import')->name('upload');
            Route::post('/preview', [ImportExportController::class, 'uploadAndPreview'])->middleware('permission:medicines.import')->name('preview');
            Route::post('/{import}/execute', [ImportExportController::class, 'executeImport'])->middleware('permission:medicines.import')->name('execute');
            Route::get('/history', [ImportExportController::class, 'history'])->middleware('permission:medicines.view')->name('history');
            Route::get('/export', [ImportExportController::class, 'exportPage'])->middleware('permission:medicines.export')->name('export');
            Route::post('/export/download', [ImportExportController::class, 'downloadExport'])->middleware('permission:medicines.export')->name('export.download');
            Route::get('/template/{type}/{format}', [ImportExportController::class, 'downloadTemplate'])->middleware('permission:medicines.view')->name('template');
            Route::get('/{import}', [ImportExportController::class, 'show'])->middleware('permission:medicines.view')->name('show');
            Route::get('/{import}/errors', [ImportExportController::class, 'downloadErrors'])->middleware('permission:medicines.view')->name('errors');
        });

        // Regulatory Information
        Route::prefix('regulatory')->name('regulatory.')->group(function (): void {
            Route::get('/checklist', [RegulatoryController::class, 'checklist'])->middleware('permission:regulatory.view')->name('checklist');
            Route::put('/checklist/{requirement}', [RegulatoryController::class, 'updateCompliance'])->middleware('permission:regulatory.edit')->name('checklist.update');
            Route::put('/requirements/{requirement}', [RegulatoryController::class, 'updateRequirement'])->middleware('permission:regulatory.manage_settings')->name('requirements.update');
            Route::get('/history', [RegulatoryController::class, 'history'])->middleware('permission:regulatory.view')->name('history');
            Route::get('/settings', [RegulatoryController::class, 'settings'])->middleware('permission:regulatory.view')->name('settings');
            Route::put('/settings', [RegulatoryController::class, 'updateSettings'])->middleware('permission:regulatory.manage_settings')->name('settings.update');
        });

        // Website CMS Management
        Route::prefix('cms')->name('cms.')->middleware('permission:website_cms.view')->group(function (): void {
            Route::get('/banners', [WebsiteCmsController::class, 'banners'])->name('banners');
            Route::post('/banners', [WebsiteCmsController::class, 'storeBanner'])->middleware('permission:website_cms.create')->name('banners.store');
            Route::put('/banners/{banner}', [WebsiteCmsController::class, 'updateBanner'])->middleware('permission:website_cms.edit')->name('banners.update');
            Route::delete('/banners/{banner}', [WebsiteCmsController::class, 'deleteBanner'])->middleware('permission:website_cms.delete')->name('banners.delete');

            Route::get('/about', [WebsiteCmsController::class, 'about'])->name('about');
            Route::put('/about', [WebsiteCmsController::class, 'updateAbout'])->middleware('permission:website_cms.edit')->name('about.update');

            Route::get('/services', [WebsiteCmsController::class, 'services'])->name('services');
            Route::post('/services', [WebsiteCmsController::class, 'storeService'])->middleware('permission:website_cms.create')->name('services.store');
            Route::put('/services/{service}', [WebsiteCmsController::class, 'updateService'])->middleware('permission:website_cms.edit')->name('services.update');
            Route::delete('/services/{service}', [WebsiteCmsController::class, 'deleteService'])->middleware('permission:website_cms.delete')->name('services.delete');

            Route::get('/gallery', [WebsiteCmsController::class, 'gallery'])->name('gallery');
            Route::post('/gallery/categories', [WebsiteCmsController::class, 'storeGalleryCategory'])->middleware('permission:website_cms.create')->name('gallery.categories.store');
            Route::post('/gallery', [WebsiteCmsController::class, 'storeGallery'])->middleware('permission:website_cms.create')->name('gallery.store');
            Route::put('/gallery/{gallery}', [WebsiteCmsController::class, 'updateGallery'])->middleware('permission:website_cms.edit')->name('gallery.update');
            Route::delete('/gallery/{gallery}', [WebsiteCmsController::class, 'deleteGallery'])->middleware('permission:website_cms.delete')->name('gallery.delete');

            Route::get('/faqs', [WebsiteCmsController::class, 'faqs'])->name('faqs');
            Route::post('/faqs', [WebsiteCmsController::class, 'storeFaq'])->middleware('permission:website_cms.create')->name('faqs.store');
            Route::put('/faqs/{faq}', [WebsiteCmsController::class, 'updateFaq'])->middleware('permission:website_cms.edit')->name('faqs.update');
            Route::delete('/faqs/{faq}', [WebsiteCmsController::class, 'deleteFaq'])->middleware('permission:website_cms.delete')->name('faqs.delete');

            Route::get('/pages', [WebsiteCmsController::class, 'pages'])->name('pages');
            Route::get('/pages/create', [WebsiteCmsController::class, 'editPage'])->middleware('permission:website_cms.create')->name('pages.create');
            Route::get('/pages/{page}/edit', [WebsiteCmsController::class, 'editPage'])->middleware('permission:website_cms.edit')->name('pages.edit');
            Route::post('/pages', [WebsiteCmsController::class, 'savePage'])->middleware('permission:website_cms.create')->name('pages.store');
            Route::put('/pages/{page}', [WebsiteCmsController::class, 'savePage'])->middleware('permission:website_cms.edit')->name('pages.update');
            Route::delete('/pages/{page}', [WebsiteCmsController::class, 'deletePage'])->middleware('permission:website_cms.delete')->name('pages.delete');

            Route::get('/navigation', [WebsiteCmsController::class, 'navigation'])->name('navigation');
            Route::post('/navigation', [WebsiteCmsController::class, 'storeNavigation'])->middleware('permission:website_cms.edit')->name('navigation.store');
            Route::put('/navigation/{menu}', [WebsiteCmsController::class, 'updateNavigation'])->middleware('permission:website_cms.edit')->name('navigation.update');
            Route::delete('/navigation/{menu}', [WebsiteCmsController::class, 'deleteNavigation'])->middleware('permission:website_cms.delete')->name('navigation.delete');

            Route::get('/header', [WebsiteCmsController::class, 'headerSettings'])->name('header');
            Route::put('/header', [WebsiteCmsController::class, 'updateHeaderSettings'])->middleware('permission:website_cms.manage_settings')->name('header.update');

            Route::get('/footer', [WebsiteCmsController::class, 'footerSettings'])->name('footer');
            Route::put('/footer', [WebsiteCmsController::class, 'updateFooterSettings'])->middleware('permission:website_cms.manage_settings')->name('footer.update');

            Route::get('/appearance', [WebsiteCmsController::class, 'appearance'])->name('appearance');
            Route::put('/appearance', [WebsiteCmsController::class, 'updateAppearance'])->middleware('permission:website_cms.manage_settings')->name('appearance.update');

            Route::get('/seo', [WebsiteCmsController::class, 'seo'])->name('seo');
            Route::put('/seo/{seo}', [WebsiteCmsController::class, 'updateSeo'])->middleware('permission:website_cms.manage_settings')->name('seo.update');
        });

        // QR Code Management
        Route::prefix('qr-codes')->name('qr-codes.')->group(function (): void {
            Route::get('/', [QrCodeController::class, 'index'])->middleware('permission:qr_codes.view')->name('index');
            Route::post('/regenerate', [QrCodeController::class, 'regenerate'])->middleware('permission:qr_codes.create')->name('regenerate');
            Route::get('/{qrCode}/download/{format}', [QrCodeController::class, 'download'])->middleware('permission:qr_codes.export')->name('download');
            Route::get('/{qrCode}/poster', [QrCodeController::class, 'poster'])->middleware('permission:qr_codes.view')->name('poster');
        });

        // Customer Enquiries
        Route::prefix('enquiries')->name('enquiries.')->group(function (): void {
            Route::get('/', [EnquiryController::class, 'index'])->middleware('permission:enquiries.view')->name('index');
            Route::get('/export', [EnquiryController::class, 'export'])->middleware('permission:enquiries.export')->name('export');
            Route::get('/{enquiry}', [EnquiryController::class, 'show'])->middleware('permission:enquiries.view')->name('show');
            Route::put('/{enquiry}/status', [EnquiryController::class, 'updateStatus'])->middleware('permission:enquiries.edit')->name('status');
            Route::post('/{enquiry}/notes', [EnquiryController::class, 'addNote'])->middleware('permission:enquiries.edit')->name('notes.store');
            Route::delete('/{enquiry}', [EnquiryController::class, 'destroy'])->middleware('permission:enquiries.delete')->name('destroy');
        });

        // Reports
        Route::prefix('reports')->name('reports.')->middleware('permission:reports.view')->group(function (): void {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('/export', [ReportController::class, 'export'])->middleware('permission:reports.export')->name('export');
        });

        // User & Role Management
        Route::prefix('users')->name('users.')->middleware('permission:users.view')->group(function (): void {
            Route::get('/', [UserManagementController::class, 'index'])->name('index');
            Route::post('/', [UserManagementController::class, 'store'])->middleware('permission:users.create')->name('store');
            Route::put('/{user}', [UserManagementController::class, 'update'])->middleware('permission:users.edit')->name('update');
            Route::delete('/{user}', [UserManagementController::class, 'destroy'])->middleware('permission:users.delete')->name('destroy');
            Route::get('/roles', [UserManagementController::class, 'roles'])->name('roles');
            Route::put('/roles/{role}/permissions', [UserManagementController::class, 'updateRolePermissions'])->middleware('permission:users.manage_settings')->name('roles.permissions');
            Route::get('/permissions', [UserManagementController::class, 'permissions'])->name('permissions');
        });

        // Notifications
        Route::prefix('notifications')->name('notifications.')->middleware('permission:notifications.view')->group(function (): void {
            Route::get('/', [NotificationController::class, 'index'])->name('index');
            Route::post('/{id}/read', [NotificationController::class, 'markRead'])->name('read');
            Route::post('/read-all', [NotificationController::class, 'markAllRead'])->name('read-all');
        });

        // Activity Logs
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->middleware('permission:activity_logs.view')->name('activity-logs.index');

        // System Settings
        Route::prefix('settings')->name('settings.')->group(function (): void {
            Route::get('/general', [SystemSettingsController::class, 'general'])->middleware('permission:system_settings.view')->name('general');
            Route::put('/general', [SystemSettingsController::class, 'updateGeneral'])->middleware('permission:system_settings.manage_settings')->name('general.update');
            Route::get('/email', [SystemSettingsController::class, 'email'])->middleware('permission:system_settings.view')->name('email');
            Route::get('/backups', [SystemSettingsController::class, 'backups'])->middleware('permission:system_settings.view')->name('backups');
            Route::post('/backups', [SystemSettingsController::class, 'createBackup'])->middleware('permission:system_settings.manage_settings')->name('backups.create');
            Route::get('/backups/{filename}', [SystemSettingsController::class, 'downloadBackup'])->middleware('permission:system_settings.manage_settings')->name('backups.download');
            Route::delete('/backups/{filename}', [SystemSettingsController::class, 'deleteBackup'])->middleware('permission:system_settings.manage_settings')->name('backups.delete');
            Route::get('/profile', [SystemSettingsController::class, 'profile'])->name('profile');
            Route::put('/profile', [SystemSettingsController::class, 'updateProfile'])->name('profile.update');
        });
    });
});
