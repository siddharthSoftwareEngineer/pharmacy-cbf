<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\ComplianceRecord;
use App\Models\DrugLicence;
use App\Models\Enquiry;
use App\Models\EnquiryNote;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\GalleryCategory;
use App\Models\InventoryReviewLog;
use App\Models\InventoryTransaction;
use App\Models\Manufacturer;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Models\MedicinePrice;
use App\Models\MedicinePriceHistory;
use App\Models\MedicineStock;
use App\Models\MedicineSubcategory;
use App\Models\NavigationMenu;
use App\Models\OpeningHour;
use App\Models\Page;
use App\Models\Pharmacist;
use App\Models\PharmacyProfile;
use App\Models\RegulatoryRequirement;
use App\Models\SeoSetting;
use App\Models\Service;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\WebsiteSetting;
use App\Services\MediaStorageService;
use App\Services\QrCodeService;
use App\Support\PermissionCatalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PharmacyDemoSeeder extends Seeder
{
    public function run(): void
    {
        $media = app(MediaStorageService::class);
        $this->seedPermissionsAndUsers();
        $admin = User::query()->where('email', 'admin@pharmacy.local')->first();

        $sampleAssets = $this->createSampleIllustrations($media);
        $profile = $this->seedPharmacyProfile($sampleAssets);
        $this->seedOpeningHours($profile);
        $this->seedDrugLicences($profile, $sampleAssets, $admin?->id);
        $this->seedPharmacists($profile, $sampleAssets, $admin?->id);
        $this->seedCatalogAndInventory($sampleAssets, $admin?->id, $profile);
        $this->seedRegulatoryChecklist($admin?->id);
        $this->seedCmsAndNavigation($sampleAssets, $admin?->id);
        $this->seedSettingsAndSeo($profile);
        $this->seedEnquiries($admin?->id);

        try {
            app(QrCodeService::class)->generateAll(config('app.url'));
        } catch (\Throwable) {
            // Allow seeding even if GD extension is unavailable in minimal environments
        }
    }

    protected function seedPermissionsAndUsers(): void
    {
        foreach (PermissionCatalog::allPermissions() as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        foreach (PermissionCatalog::roleMatrix() as $roleName => $permissions) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->syncPermissions($permissions);
        }

        $demoUsers = [
            [
                'name' => 'Rajesh Kumar Verma (Sample Admin)',
                'email' => 'admin@pharmacy.local',
                'password' => 'Admin@12345',
                'designation' => 'System Administrator',
                'phone' => '+91 98390 11001',
                'role' => 'Administrator',
            ],
            [
                'name' => 'Sunita Devi Mishra (Sample Owner)',
                'email' => 'owner@pharmacy.local',
                'password' => 'Owner@12345',
                'designation' => 'Pharmacy Proprietor',
                'phone' => '+91 98390 11002',
                'role' => 'Pharmacy Owner',
            ],
            [
                'name' => 'Dr. Amitabh Tiwari (Sample Pharmacist)',
                'email' => 'pharmacist@pharmacy.local',
                'password' => 'Pharma@12345',
                'designation' => 'Chief Registered Pharmacist',
                'phone' => '+91 98390 11003',
                'role' => 'Pharmacist',
            ],
            [
                'name' => 'Prashant Singh (Sample Inventory)',
                'email' => 'inventory@pharmacy.local',
                'password' => 'Stock@12345',
                'designation' => 'Inventory Manager',
                'phone' => '+91 98390 11004',
                'role' => 'Inventory Manager',
            ],
            [
                'name' => 'Neha Gupta (Sample Staff)',
                'email' => 'staff@pharmacy.local',
                'password' => 'Staff@12345',
                'designation' => 'Counter Support Staff',
                'phone' => '+91 98390 11005',
                'role' => 'Staff',
            ],
        ];

        foreach ($demoUsers as $item) {
            $user = User::updateOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'password' => Hash::make($item['password']),
                    'designation' => $item['designation'],
                    'phone' => $item['phone'],
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
            $user->syncRoles([$item['role']]);
        }
    }

    /**
     * @return array<string, string>
     */
    protected function createSampleIllustrations(MediaStorageService $media): array
    {
        $logoSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 180 48"><rect width="48" height="48" rx="12" fill="#0F766E"/><path d="M21 12h6v9h9v6h-9v9h-6v-9h-9v-6h9v-9z" fill="#fff"/><text x="60" y="23" font-family="Arial,sans-serif" font-size="16" font-weight="700" fill="#0F2942">Arogya Care</text><text x="60" y="39" font-family="Arial,sans-serif" font-size="11" font-weight="600" fill="#0F766E">PHARMACY (SAMPLE)</text></svg>';
        $bannerSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 520"><defs><linearGradient id="g1" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#0F2942"/><stop offset="55%" stop-color="#0F766E"/><stop offset="100%" stop-color="#14B8A6"/></linearGradient></defs><rect width="1200" height="520" fill="url(#g1)"/><circle cx="960" cy="260" r="210" fill="rgba(255,255,255,0.07)"/><circle cx="960" cy="260" r="145" fill="rgba(255,255,255,0.09)"/><rect x="920" y="170" width="80" height="180" rx="14" fill="rgba(255,255,255,0.9)"/><rect x="870" y="220" width="180" height="80" rx="14" fill="rgba(255,255,255,0.9)"/></svg>';
        $pharmacist1Svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 320"><rect width="320" height="320" rx="24" fill="#E6F4F1"/><circle cx="160" cy="118" r="54" fill="#0F766E"/><path d="M68 286c10-58 46-88 92-88s82 30 92 88" fill="#0F2942"/><rect x="148" y="225" width="24" height="44" rx="4" fill="#14B8A6"/></svg>';
        $pharmacist2Svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 320"><rect width="320" height="320" rx="24" fill="#EFF6FF"/><circle cx="160" cy="118" r="54" fill="#0F2942"/><path d="M68 286c10-58 46-88 92-88s82 30 92 88" fill="#0F766E"/><rect x="148" y="225" width="24" height="44" rx="4" fill="#fff"/></svg>';
        $licenceSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 440"><rect width="640" height="440" rx="12" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="4"/><rect x="24" y="24" width="592" height="64" rx="8" fill="#0F2942"/><text x="44" y="63" font-family="Arial,sans-serif" font-size="20" font-weight="700" fill="#FFFFFF">SAMPLE REDACTED DRUG LICENCE PREVIEW (DEMO)</text><rect x="40" y="114" width="560" height="24" rx="4" fill="#E2E8F0"/><rect x="40" y="158" width="420" height="18" rx="4" fill="#F1F5F9"/><rect x="40" y="194" width="510" height="18" rx="4" fill="#F1F5F9"/><rect x="40" y="246" width="220" height="38" rx="6" fill="#0F2942"/><text x="58" y="271" font-family="Arial,sans-serif" font-size="14" font-weight="700" fill="#FFFFFF">[REDACTED PERSONAL DETAILS]</text><rect x="420" y="310" width="160" height="80" rx="8" fill="#ECFDF5" stroke="#0F766E" stroke-width="2"/><text x="442" y="356" font-family="Arial,sans-serif" font-size="14" font-weight="700" fill="#0F766E">FORM 20 / 21 DEMO</text></svg>';
        $galleryInteriorSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 520"><rect width="800" height="520" fill="#F1F5F9"/><rect x="60" y="60" width="680" height="360" rx="18" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="3"/><rect x="100" y="110" width="260" height="180" rx="10" fill="#CCFBF1"/><rect x="390" y="110" width="310" height="80" rx="10" fill="#E0F2FE"/><rect x="390" y="210" width="310" height="80" rx="10" fill="#ECFDF5"/><rect x="100" y="320" width="600" height="60" rx="10" fill="#0F2942"/><text x="130" y="358" font-family="Arial,sans-serif" font-size="22" font-weight="700" fill="#FFFFFF">Sample Pharmacy Dispensing Counter &amp; Shelves</text></svg>';
        $galleryStorageSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 520"><rect width="800" height="520" fill="#ECFDF5"/><rect x="70" y="70" width="660" height="380" rx="18" fill="#FFFFFF" stroke="#99F6E4" stroke-width="3"/><rect x="120" y="120" width="160" height="240" rx="12" fill="#0F766E"/><rect x="310" y="120" width="370" height="105" rx="12" fill="#F0FDFA" stroke="#0F766E"/><rect x="310" y="255" width="370" height="105" rx="12" fill="#EFF6FF" stroke="#0F2942"/><text x="145" y="245" font-family="Arial,sans-serif" font-size="18" font-weight="700" fill="#FFFFFF">2°C - 8°C</text><text x="335" y="180" font-family="Arial,sans-serif" font-size="20" font-weight="700" fill="#0F2942">Temperature-Controlled Medicine Storage</text></svg>';

        $bannerPath = file_exists(public_path('uploads/samples/pharmacy-hero.jpg'))
            ? 'samples/pharmacy-hero.jpg'
            : $media->storePublicContent('samples/hero-banner.svg', $bannerSvg);

        $interiorPath = file_exists(public_path('uploads/samples/pharmacy-hero.jpg'))
            ? 'samples/pharmacy-hero.jpg'
            : $media->storePublicContent('samples/gallery-interior.svg', $galleryInteriorSvg);

        $storagePath = file_exists(public_path('uploads/samples/pharmacy-cold-chain.jpg'))
            ? 'samples/pharmacy-cold-chain.jpg'
            : $media->storePublicContent('samples/gallery-storage.svg', $galleryStorageSvg);

        return [
            'logo' => $media->storePublicContent('samples/pharmacy-logo.svg', $logoSvg),
            'banner' => $bannerPath,
            'pharmacist_1' => $media->storePublicContent('samples/pharmacist-1.svg', $pharmacist1Svg),
            'pharmacist_2' => $media->storePublicContent('samples/pharmacist-2.svg', $pharmacist2Svg),
            'licence_redacted' => $media->storePublicContent('samples/redacted-licence-sample.svg', $licenceSvg),
            'gallery_interior' => $interiorPath,
            'gallery_storage' => $storagePath,
            'med_tablets' => file_exists(public_path('uploads/samples/med-tablets.jpg')) ? 'samples/med-tablets.jpg' : null,
            'med_capsules' => file_exists(public_path('uploads/samples/med-capsules.jpg')) ? 'samples/med-capsules.jpg' : null,
            'med_syrup' => file_exists(public_path('uploads/samples/med-syrup.jpg')) ? 'samples/med-syrup.jpg' : null,
            'med_ointment' => file_exists(public_path('uploads/samples/med-ointment-inhaler.jpg')) ? 'samples/med-ointment-inhaler.jpg' : null,
            'med_equipment' => file_exists(public_path('uploads/samples/med-bp-monitor.jpg')) ? 'samples/med-bp-monitor.jpg' : null,
            'med_cold_chain' => file_exists(public_path('uploads/samples/pharmacy-cold-chain.jpg')) ? 'samples/pharmacy-cold-chain.jpg' : null,
        ];
    }

    /**
     * @param  array<string, string>  $assets
     */
    protected function seedPharmacyProfile(array $assets): PharmacyProfile
    {
        return PharmacyProfile::query()->first() ?? PharmacyProfile::create([
            'pharmacy_name' => 'Arogya Care Pharmacy (Sample Demo)',
            'registered_business_name' => 'Arogya Care Chemists & Druggists (Sample Demo)',
            'pharmacy_type' => 'retail',
            'licence_holder_name' => 'Smt. Sunita Devi Mishra',
            'logo_path' => $assets['logo'],
            'establishment_year' => 2016,
            'tagline' => 'Your Trusted Pharmacy for Quality Healthcare',
            'short_intro' => 'Sample Demo Pharmacy in Lucknow, Uttar Pradesh providing verified medicine availability, transparent pricing disclosures, and qualified pharmacist supervision.',
            'description' => "Arogya Care Pharmacy (Sample Demo) is a sample demonstration retail medical store configuration serving Gomti Nagar, Lucknow, Uttar Pradesh.\n\nThis deployment demonstrates complete public drug licence disclosures, registered pharmacist credentials, live medicine stock availability, and transparent MRP/PTC disclosures ready for individual client customization.",
            'mission' => 'To ensure accessible, authentic medicines with transparent pricing, proper cold-chain storage, and qualified pharmacist guidance.',
            'vision' => 'To set a trusted standard of regulatory transparency and community healthcare support across Uttar Pradesh.',
            'achievements' => [
                'Temperature-monitored insulin & vaccine storage',
                '100% batch & expiry verification workflow',
                'Full Uttar Pradesh FSDA regulatory disclosure readiness',
                'Weekly confirmed inventory verification log',
            ],
            'facilities' => [
                'Air-conditioned dispensing area',
                '2°C–8°C Cold-Chain Refrigerator',
                'Dedicated Generic Medicine Counter',
                'Digital Blood Pressure & Glucometer Desk',
                'Wheelchair Accessible Entrance',
            ],
            'address_line_1' => 'Shop No. 14, Ground Floor, Vibhuti Khand Commercial Complex',
            'address_line_2' => 'Near Lohia Hospital Crossing, Gomti Nagar',
            'city' => 'Lucknow',
            'district' => 'Lucknow',
            'state' => 'Uttar Pradesh',
            'pin_code' => '226010',
            'country' => 'India',
            'contact_number' => '+91 522 4001234',
            'alternate_contact_number' => '+91 98390 12345',
            'email' => 'contact@arogyacare-demo.local',
            'whatsapp_number' => '919839012345',
            'google_maps_embed_url' => 'https://www.google.com/maps?q=Gomti+Nagar+Lucknow+Uttar+Pradesh&output=embed',
            'google_maps_link' => 'https://maps.google.com/?q=Gomti+Nagar+Lucknow+Uttar+Pradesh',
            'latitude' => 26.8632,
            'longitude' => 81.0086,
            'social_links' => [
                'facebook' => 'https://facebook.com',
                'instagram' => 'https://instagram.com',
            ],
            'last_inventory_updated_at' => now()->subHours(4),
            'last_inventory_reviewed_at' => now()->subDays(2),
            'next_inventory_review_at' => now()->addDays(5),
            'review_frequency_days' => 7,
        ]);
    }

    protected function seedOpeningHours(PharmacyProfile $profile): void
    {
        $days = [
            [1, 'Monday', '08:30:00', '22:00:00', false],
            [2, 'Tuesday', '08:30:00', '22:00:00', false],
            [3, 'Wednesday', '08:30:00', '22:00:00', false],
            [4, 'Thursday', '08:30:00', '22:00:00', false],
            [5, 'Friday', '08:30:00', '22:00:00', false],
            [6, 'Saturday', '08:30:00', '22:00:00', false],
            [0, 'Sunday', '10:00:00', '18:00:00', false],
        ];

        foreach ($days as $idx => [$dayOfWeek, $label, $open, $close, $isClosed]) {
            OpeningHour::updateOrCreate(
                ['pharmacy_profile_id' => $profile->id, 'day_of_week' => $dayOfWeek],
                [
                    'day_label' => $label,
                    'open_time' => $open,
                    'close_time' => $close,
                    'is_closed' => $isClosed,
                    'is_24_hours' => false,
                    'display_order' => $idx + 1,
                ]
            );
        }
    }

    /**
     * @param  array<string, string>  $assets
     */
    protected function seedDrugLicences(PharmacyProfile $profile, array $assets, ?int $adminId): void
    {
        $licences = [
            [
                'licence_type' => 'Retail Drug Licence (Form 20)',
                'form_code' => 'Form 20',
                'licence_number' => 'UP-LKO-20-2024-001482 (SAMPLE)',
                'licence_holder_name' => $profile->licence_holder_name,
                'issuing_authority' => 'Licensing Authority, Food Safety & Drug Administration (FSDA), Lucknow Division, Uttar Pradesh',
                'licensed_premises_address' => $profile->full_address,
                'issue_date' => '2024-04-01',
                'valid_from' => '2024-04-01',
                'valid_until' => '2029-03-31',
                'validity_notes' => 'Subject to retention fee compliance under Drugs Rules, 1945 (Sample)',
                'redacted_certificate_path' => $assets['licence_redacted'],
                'is_redacted_approved' => true,
                'is_mandatory_disclosure' => true,
                'is_publicly_visible' => true,
                'renewal_reminder_days' => 60,
                'status' => 'active',
                'updated_by' => $adminId,
            ],
            [
                'licence_type' => 'Schedule C & C(1) Retail Drug Licence (Form 21)',
                'form_code' => 'Form 21',
                'licence_number' => 'UP-LKO-21-2024-001483 (SAMPLE)',
                'licence_holder_name' => $profile->licence_holder_name,
                'issuing_authority' => 'Licensing Authority, Food Safety & Drug Administration (FSDA), Lucknow Division, Uttar Pradesh',
                'licensed_premises_address' => $profile->full_address,
                'issue_date' => '2024-04-01',
                'valid_from' => '2024-04-01',
                'valid_until' => '2029-03-31',
                'validity_notes' => 'Includes biologicals and cold-chain Schedule C/C1 products (Sample)',
                'redacted_certificate_path' => $assets['licence_redacted'],
                'is_redacted_approved' => true,
                'is_mandatory_disclosure' => true,
                'is_publicly_visible' => true,
                'renewal_reminder_days' => 60,
                'status' => 'active',
                'updated_by' => $adminId,
            ],
        ];

        foreach ($licences as $lic) {
            DrugLicence::updateOrCreate(
                ['licence_number' => $lic['licence_number']],
                array_merge($lic, ['pharmacy_profile_id' => $profile->id])
            );
        }
    }

    /**
     * @param  array<string, string>  $assets
     */
    protected function seedPharmacists(PharmacyProfile $profile, array $assets, ?int $adminId): void
    {
        $pharmacists = [
            [
                'full_name' => 'Dr. Amitabh Tiwari (Sample)',
                'photo_path' => $assets['pharmacist_1'],
                'registration_number' => 'UPPC-48219-DEMO',
                'pharmacy_council_name' => 'Uttar Pradesh Pharmacy Council (UPPC)',
                'qualification' => 'M.Pharm (Pharmaceutics), B.Pharm',
                'designation' => 'Chief Registered Pharmacist',
                'experience_years' => 11,
                'availability_schedule' => 'Mon - Sat | 9:00 AM - 6:00 PM',
                'registration_valid_until' => '2028-12-31',
                'validity_notes' => 'Active UPPC Registration (Sample Demo Data)',
                'is_active' => true,
                'is_publicly_visible' => true,
                'display_order' => 1,
                'updated_by' => $adminId,
            ],
            [
                'full_name' => 'Pooja Chaturvedi (Sample)',
                'photo_path' => $assets['pharmacist_2'],
                'registration_number' => 'UPPC-61940-DEMO',
                'pharmacy_council_name' => 'Uttar Pradesh Pharmacy Council (UPPC)',
                'qualification' => 'D.Pharm',
                'designation' => 'Dispensing Pharmacist',
                'experience_years' => 6,
                'availability_schedule' => 'Mon - Sun | 2:00 PM - 10:00 PM',
                'registration_valid_until' => '2027-12-31',
                'validity_notes' => 'Active UPPC Registration (Sample Demo Data)',
                'is_active' => true,
                'is_publicly_visible' => true,
                'display_order' => 2,
                'updated_by' => $adminId,
            ],
        ];

        foreach ($pharmacists as $item) {
            Pharmacist::updateOrCreate(
                ['registration_number' => $item['registration_number']],
                array_merge($item, ['pharmacy_profile_id' => $profile->id])
            );
        }
    }

    /**
     * @param  array<string, string>  $assets
     */
    protected function seedCatalogAndInventory(array $assets, ?int $adminId, PharmacyProfile $profile): void
    {
        $categories = [
            ['Tablets', 'tablets', 'pill', true, ['Analgesics & Antipyretics', 'Cardiac & BP', 'Diabetes Care', 'Antibiotics']],
            ['Capsules', 'capsules', 'capsule', true, ['Gastro & PPI', 'Multivitamin Capsules']],
            ['Syrups', 'syrups', 'flask-conical', true, ['Cough & Cold', 'Pediatric Suspensions']],
            ['Injections', 'injections', 'syringe', true, ['Insulin & Pens', 'Critical Care']],
            ['Ointments', 'ointments', 'droplets', false, ['Dermatology & Topical']],
            ['Medical Equipment', 'medical-equipment', 'activity', true, ['Diagnostic Devices', 'Mobility & Support']],
            ['Healthcare Products', 'healthcare-products', 'heart-pulse', true, ['First Aid & Surgical', 'Hygiene']],
            ['Supplements', 'supplements', 'sparkles', false, ['Vitamins & Minerals', 'Protein & Nutrition']],
        ];

        $categoryImages = [
            'Tablets' => $assets['med_tablets'] ?? null,
            'Capsules' => $assets['med_capsules'] ?? null,
            'Syrups' => $assets['med_syrup'] ?? null,
            'Injections' => $assets['med_cold_chain'] ?? null,
            'Ointments' => $assets['med_ointment'] ?? null,
            'Medical Equipment' => $assets['med_equipment'] ?? null,
            'Healthcare Products' => $assets['med_ointment'] ?? null,
            'Supplements' => $assets['med_capsules'] ?? null,
        ];

        $categoryMap = [];
        $subcategoryMap = [];
        foreach ($categories as $idx => [$name, $slug, $icon, $featured, $subs]) {
            $cat = MedicineCategory::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'icon' => $icon,
                    'image_path' => $categoryImages[$name] ?? null,
                    'description' => "Sample category for {$name}.",
                    'is_active' => true,
                    'is_featured' => $featured,
                    'display_order' => $idx + 1,
                ]
            );
            $categoryMap[$name] = $cat;

            foreach ($subs as $sIdx => $subName) {
                $sub = MedicineSubcategory::updateOrCreate(
                    ['slug' => Str::slug($slug.'-'.$subName)],
                    [
                        'category_id' => $cat->id,
                        'name' => $subName,
                        'is_active' => true,
                        'display_order' => $sIdx + 1,
                    ]
                );
                $subcategoryMap[$subName] = $sub;
            }
        }

        $manufacturersData = [
            ['Cipla Ltd', 'Cipla', ['Cipladine', 'Montair', 'Asthalin']],
            ['Sun Pharmaceutical Industries Ltd', 'Sun Pharma', ['Pantocid', 'Volini', 'Rosuvas']],
            ['Micro Labs Ltd', 'Micro Labs', ['Dolo', 'Amlong']],
            ['Dr. Reddy\'s Laboratories', 'Dr. Reddy\'s', ['Omez', 'Nise']],
            ['Abbott India Ltd', 'Abbott', ['Thyronorm', 'Cremaffin', 'Digene']],
            ['Omron Healthcare', 'Omron', ['Omron HEM']],
        ];

        $mfgMap = [];
        $brandMap = [];
        foreach ($manufacturersData as [$mfgName, $short, $brands]) {
            $mfg = Manufacturer::updateOrCreate(
                ['slug' => Str::slug($mfgName)],
                ['name' => $mfgName, 'short_name' => $short, 'country' => 'India', 'is_active' => true]
            );
            $mfgMap[$short] = $mfg;

            foreach ($brands as $brandName) {
                $brand = Brand::updateOrCreate(
                    ['slug' => Str::slug($brandName)],
                    ['manufacturer_id' => $mfg->id, 'name' => $brandName, 'is_active' => true]
                );
                $brandMap[$brandName] = $brand;
            }
        }

        $medicines = [
            ['MED-1001', 'Dolo 650 Tablet', 'Paracetamol', 'Dolo', 'Micro Labs', 'Tablets', 'Analgesics & Antipyretics', '650 mg', 'Tablet', 'Strip of 15 Tablets', 140, 20, 34.50, 25.00, 31.00, 31.00, false, true],
            ['MED-1002', 'Pantocid 40 Tablet', 'Pantoprazole Sodium', 'Pantocid', 'Sun Pharma', 'Tablets', 'Cardiac & BP', '40 mg', 'Tablet', 'Strip of 15 Tablets', 95, 15, 168.00, 122.00, 152.00, 152.00, true, true],
            ['MED-1003', 'Thyronorm 50mcg Tablet', 'Levothyroxine Sodium', 'Thyronorm', 'Abbott', 'Tablets', 'Diabetes Care', '50 mcg', 'Tablet', 'Bottle of 120 Tablets', 64, 15, 208.00, 154.00, 190.00, 190.00, true, true],
            ['MED-1004', 'Montair LC Tablet', 'Montelukast + Levocetirizine', 'Montair', 'Cipla', 'Tablets', 'Antibiotics', '10mg + 5mg', 'Tablet', 'Strip of 15 Tablets', 82, 15, 298.00, 215.00, 268.00, 268.00, true, false],
            ['MED-1005', 'Amlong 5 Tablet', 'Amlodipine Besilate', 'Amlong', 'Micro Labs', 'Tablets', 'Cardiac & BP', '5 mg', 'Tablet', 'Strip of 15 Tablets', 12, 15, 48.00, 35.00, 44.00, 44.00, true, false],
            ['MED-1006', 'Omez 20 Capsule', 'Omeprazole', 'Omez', 'Dr. Reddy\'s', 'Capsules', 'Gastro & PPI', '20 mg', 'Capsule', 'Strip of 20 Capsules', 110, 20, 62.00, 45.00, 56.00, 56.00, false, true],
            ['MED-1007', 'Cremaffin Plus Syrup', 'Liquid Paraffin + Milk of Magnesia', 'Cremaffin', 'Abbott', 'Syrups', 'Cough & Cold', '225 ml', 'Syrup', 'Bottle of 225 ml', 28, 10, 165.00, 121.00, 150.00, 150.00, false, false],
            ['MED-1008', 'Asthalin 100mcg Inhaler', 'Salbutamol', 'Asthalin', 'Cipla', 'Healthcare Products', 'First Aid & Surgical', '100 mcg', 'Inhaler', '200 Metered Doses', 0, 8, 178.00, 132.00, 162.00, 162.00, true, false],
            ['MED-1009', 'Volini Pain Relief Gel', 'Diclofenac Diethylamine', 'Volini', 'Sun Pharma', 'Ointments', 'Dermatology & Topical', '75 g', 'Gel', 'Tube of 75 g', 45, 10, 245.00, 180.00, 222.00, 222.00, false, true],
            ['MED-1010', 'Rosuvas 10 Tablet', 'Rosuvastatin', 'Rosuvas', 'Sun Pharma', 'Tablets', 'Cardiac & BP', '10 mg', 'Tablet', 'Strip of 15 Tablets', 6, 12, 232.00, 172.00, 210.00, 210.00, true, false],
            ['MED-1011', 'Digene Mint Antacid Gel', 'Magnesium Hydroxide + Simethicone', 'Digene', 'Abbott', 'Syrups', 'Cough & Cold', '450 ml', 'Syrup', 'Bottle of 450 ml', 52, 10, 239.00, 176.00, 218.00, 218.00, false, false],
            ['MED-1012', 'Omron HEM-7120 BP Monitor', 'Digital Automatic Blood Pressure Monitor', 'Omron HEM', 'Omron', 'Medical Equipment', 'Diagnostic Devices', 'Standard Adult Cuff', 'Device', '1 Unit Box', 9, 3, 2390.00, 1850.00, 2150.00, 2150.00, false, true],
            ['MED-1013', 'Cipladine Antiseptic Ointment', 'Povidone Iodine 5%', 'Cipladine', 'Cipla', 'Ointments', 'Dermatology & Topical', '5% w/w', 'Ointment', 'Tube of 20 g', 74, 15, 58.00, 41.00, 52.00, 52.00, false, false],
            ['MED-1014', 'Nise 100mg Tablet', 'Nimesulide', 'Nise', 'Dr. Reddy\'s', 'Tablets', 'Analgesics & Antipyretics', '100 mg', 'Tablet', 'Strip of 15 Tablets', 0, 15, 118.00, 86.00, 106.00, 106.00, true, false],
        ];

        foreach ($medicines as $item) {
            [
                $code, $name, $generic, $brandName, $mfgShort, $catName, $subName,
                $strength, $form, $pack, $qty, $threshold, $mrp, $ptr, $ptc, $selling, $rx, $featured
            ] = $item;

            $medicine = Medicine::updateOrCreate(
                ['product_code' => $code],
                [
                    'category_id' => $categoryMap[$catName]->id,
                    'subcategory_id' => $subcategoryMap[$subName]->id ?? null,
                    'manufacturer_id' => $mfgMap[$mfgShort]->id,
                    'brand_id' => $brandMap[$brandName]->id ?? null,
                    'name' => $name,
                    'slug' => Str::slug($name.'-'.$code),
                    'generic_name' => $generic,
                    'strength' => $strength,
                    'dosage_form' => $form,
                    'packaging_unit' => $pack,
                    'image_path' => $categoryImages[$catName] ?? $assets['med_tablets'] ?? null,
                    'description' => "Sample catalog entry for {$name} ({$generic}). Available for stock verification at counter.",
                    'composition' => "{$generic} {$strength}",
                    'storage_instructions' => 'Store below 25°C in a cool, dry place away from direct sunlight.',
                    'prescription_required' => $rx,
                    'is_publicly_visible' => true,
                    'is_published' => true,
                    'is_featured' => $featured,
                    'show_quantity_publicly' => true,
                    'show_mrp_publicly' => true,
                    'show_selling_price_publicly' => true,
                    'show_ptc_publicly' => true,
                    'show_ptr_publicly' => false,
                    'updated_by' => $adminId,
                ]
            );

            $status = MedicineStock::resolveStatus($qty, $threshold);
            $stock = MedicineStock::updateOrCreate(
                ['medicine_id' => $medicine->id],
                [
                    'available_quantity' => $qty,
                    'low_stock_threshold' => $threshold,
                    'stock_status' => $status,
                    'batch_number' => 'DEMO-'.substr($code, -4),
                    'expiry_date' => now()->addMonths(18)->toDateString(),
                    'updated_by' => $adminId,
                    'last_stock_updated_at' => now()->subHours(4),
                ]
            );

            if ($medicine->inventoryTransactions()->count() === 0) {
                InventoryTransaction::create([
                    'medicine_id' => $medicine->id,
                    'previous_quantity' => 0,
                    'updated_quantity' => $stock->available_quantity,
                    'quantity_difference' => $stock->available_quantity,
                    'transaction_type' => 'manual_update',
                    'adjustment_reason' => 'Initial sample demonstration stock entry',
                    'updated_by' => $adminId,
                    'transacted_at' => now()->subDays(2),
                ]);
            }

            $price = MedicinePrice::updateOrCreate(
                ['medicine_id' => $medicine->id],
                [
                    'mrp' => $mrp,
                    'ptr' => $ptr,
                    'ptc' => $ptc,
                    'selling_price' => $selling,
                    'gst_percentage' => 12.00,
                    'show_mrp' => true,
                    'show_ptr' => false,
                    'show_ptc' => true,
                    'show_selling_price' => true,
                    'updated_by' => $adminId,
                    'last_price_updated_at' => now()->subDays(2),
                ]
            );

            if ($medicine->priceHistories()->count() === 0) {
                MedicinePriceHistory::create([
                    'medicine_id' => $medicine->id,
                    'previous_mrp' => null,
                    'updated_mrp' => $price->mrp,
                    'previous_ptr' => null,
                    'updated_ptr' => $price->ptr,
                    'previous_ptc' => null,
                    'updated_ptc' => $price->ptc,
                    'previous_selling_price' => null,
                    'updated_selling_price' => $price->selling_price,
                    'change_reason' => 'Initial sample pricing setup',
                    'updated_by' => $adminId,
                    'changed_at' => now()->subDays(2),
                ]);
            }
        }

        if (InventoryReviewLog::query()->count() === 0) {
            InventoryReviewLog::create([
                'pharmacy_profile_id' => $profile->id,
                'reviewed_by' => $adminId,
                'reviewed_at' => now()->subDays(2),
                'next_scheduled_review_at' => now()->addDays(5),
                'total_medicines_count' => Medicine::query()->count(),
                'available_count' => MedicineStock::query()->where('stock_status', 'in_stock')->count(),
                'low_stock_count' => MedicineStock::query()->where('stock_status', 'low_stock')->count(),
                'out_of_stock_count' => MedicineStock::query()->where('stock_status', 'out_of_stock')->count(),
                'status' => 'completed',
                'remarks' => 'Sample weekly stock verification completed.',
            ]);
        }
    }

    protected function seedRegulatoryChecklist(?int $adminId): void
    {
        $items = [
            ['public_website_availability', 'Public Website Availability', 'Website & Transparency', 'Pharmacy public website is live with contact, hours, and disclosure pages.', 'mandatory', 1],
            ['drug_licence_completeness', 'Drug Licence Information Completeness', 'UP FSDA Licences', 'Form 20 / Form 21 drug licence numbers, issuing authority, and validity details are published.', 'mandatory', 2],
            ['licence_holder_information', 'Licence Holder Information', 'UP FSDA Licences', 'Legal licence holder name is accurately disclosed on the pharmacy profile and licence page.', 'mandatory', 3],
            ['licensed_premises_address', 'Licensed Premises Address', 'UP FSDA Licences', 'Complete licensed premises street address, district, state, and PIN code match official licence.', 'mandatory', 4],
            ['pharmacist_information', 'Registered Pharmacist Information', 'Pharmacist Credentials', 'At least one active registered pharmacist profile is publicly visible.', 'mandatory', 5],
            ['pharmacist_registration_number', 'Pharmacist Registration Number', 'Pharmacist Credentials', 'State Pharmacy Council registration number is listed for each active pharmacist.', 'mandatory', 6],
            ['pharmacist_photograph', 'Pharmacist Photograph (Where Required)', 'Pharmacist Credentials', 'Clear portrait photograph of the registered pharmacist is uploaded.', 'conditional', 7],
            ['medicine_availability_info', 'Medicine Availability Directory', 'Inventory Disclosure', 'Publicly searchable medicine availability directory is enabled and populated.', 'mandatory', 8],
            ['inventory_update_frequency', 'Periodic Inventory Review & Update', 'Inventory Disclosure', 'Inventory is verified within the configured review interval (default 7 days).', 'mandatory', 9],
            ['medicine_pricing_disclosures', 'Applicable Medicine Pricing Disclosures', 'Price Transparency', 'Applicable MRP / PTC / selling price disclosures are enabled per pharmacy configuration.', 'conditional', 10],
            ['website_qr_code', 'Displayable Website QR Code', 'Counter Transparency', 'QR codes for Homepage, Medicine Stock, and Drug Licence pages are generated for counter display.', 'mandatory', 11],
            ['pharmacy_contact_information', 'Pharmacy Contact Information', 'Customer Support', 'Verified phone number, email, opening hours, and enquiry contact form are active.', 'mandatory', 12],
        ];

        foreach ($items as [$code, $name, $category, $desc, $applicability, $order]) {
            $req = RegulatoryRequirement::updateOrCreate(
                ['code' => $code],
                [
                    'requirement_name' => $name,
                    'category' => $category,
                    'description' => $desc,
                    'applicability' => $applicability,
                    'official_reference_url' => 'https://fsdaup.gov.in/',
                    'effective_date' => '2026-01-01',
                    'update_frequency_days' => 7,
                    'is_mandatory' => $applicability === 'mandatory',
                    'is_active' => true,
                    'display_order' => $order,
                ]
            );

            ComplianceRecord::firstOrCreate(
                ['regulatory_requirement_id' => $req->id],
                [
                    'verification_status' => 'complete',
                    'auto_detected_status' => 'complete',
                    'verified_by' => $adminId,
                    'verified_at' => now()->subDays(1),
                    'next_review_due_at' => now()->addDays(6),
                    'notes' => 'Verified against sample configuration.',
                ]
            );
        }
    }

    /**
     * @param  array<string, string>  $assets
     */
    protected function seedCmsAndNavigation(array $assets, ?int $adminId): void
    {
        Banner::updateOrCreate(
            ['title' => 'Your Trusted Pharmacy for Quality Healthcare'],
            [
                'badge_text' => 'UP Licensed Medical Store • Transparent Disclosures',
                'subtitle' => 'Explore medicine availability, registered pharmacist information and transparent pharmacy services.',
                'description' => 'Check real-time medicine stock, verify our Form 20/21 drug licences, and connect with our registered pharmacists in Uttar Pradesh.',
                'button_text' => 'Check Medicine Availability',
                'button_url' => '/medicines',
                'secondary_button_text' => 'View Drug Licences',
                'secondary_button_url' => '/drug-licence',
                'desktop_image_path' => $assets['banner'],
                'mobile_image_path' => $assets['banner'],
                'display_order' => 1,
                'is_active' => true,
            ]
        );

        $services = [
            ['Prescription Medicine Dispensing', 'prescription-dispensing', 'file-check-2', 'Accurate dispensing of prescribed medicines under registered pharmacist supervision.', 'Every prescription is reviewed by a State Pharmacy Council registered pharmacist for dosage accuracy, batch validity, and storage advice.'],
            ['Generic Medicine Availability', 'generic-medicines', 'pill', 'Wide inventory of quality-assured branded and generic formulations.', 'Search our live medicine directory for generic equivalents and verified manufacturers with clear pack sizes and MRP.'],
            ['Cold-Chain & Insulin Care', 'cold-chain-care', 'thermometer-snowflake', 'Monitored 2°C–8°C refrigeration for insulin, vaccines, and Schedule C/C1 products.', 'Continuous temperature logging ensures potency and safety of biologicals and temperature-sensitive injections.'],
            ['Medical Equipment & Diagnostics', 'medical-equipment', 'activity', 'Blood pressure monitors, glucometers, nebulizers, thermometers, and orthopedic supports.', 'Browse available home healthcare devices and inquire about product availability before visiting the counter.'],
            ['General Healthcare & Wellness', 'healthcare-wellness', 'heart-handshake', 'First-aid supplies, hygiene essentials, maternity & baby care, and nutritional supplements.', 'Authorized retail stock sourced exclusively from licensed distributors and verified pharmaceutical companies.'],
            ['Pharmacist Counter Consultation', 'pharmacist-consultation', 'user-check', 'In-person guidance on storage, medicine timing, and device usage at our pharmacy desk.', 'Our registered pharmacists help patients understand prescribed instructions and safe home storage practices.'],
        ];

        foreach ($services as $idx => [$name, $slug, $icon, $short, $detail]) {
            Service::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'icon' => $icon,
                    'short_description' => $short,
                    'detailed_description' => $detail,
                    'enquiry_enabled' => true,
                    'display_order' => $idx + 1,
                    'is_published' => true,
                ]
            );
        }

        $interiorCat = GalleryCategory::updateOrCreate(['slug' => 'pharmacy-interior'], ['name' => 'Pharmacy Interior', 'display_order' => 1, 'is_active' => true]);
        $storageCat = GalleryCategory::updateOrCreate(['slug' => 'medicine-storage'], ['name' => 'Medicine Storage', 'display_order' => 2, 'is_active' => true]);
        $exteriorCat = GalleryCategory::updateOrCreate(['slug' => 'pharmacy-exterior'], ['name' => 'Pharmacy Exterior & Facilities', 'display_order' => 3, 'is_active' => true]);

        $galleryItems = [
            [$interiorCat->id, 'Main Dispensing Counter (Sample)', 'Organized dispensing counter with dedicated pharmacist consultation window.', $assets['gallery_interior'], 1],
            [$storageCat->id, 'Cold-Chain & Climate Control (Sample)', '2°C–8°C biological storage refrigerator and humidity-monitored shelves.', $assets['gallery_storage'], 2],
            [$exteriorCat->id, 'Clean Patient Waiting Area (Sample)', 'Accessible pharmacy front and transparent regulatory disclosure board.', $assets['gallery_interior'], 3],
        ];

        foreach ($galleryItems as [$catId, $title, $caption, $path, $order]) {
            Gallery::updateOrCreate(
                ['title' => $title],
                [
                    'gallery_category_id' => $catId,
                    'caption' => $caption,
                    'alt_text' => $title,
                    'image_path' => $path,
                    'display_order' => $order,
                    'is_published' => true,
                ]
            );
        }

        $faqs = [
            ['Stock & Availability', 'How often is the medicine availability directory updated?', 'Our medicine inventory is updated whenever stock changes at the pharmacy and reviewed formally at least once every week. The exact last inventory update date is displayed on our Home and Medicine Availability pages.', 1],
            ['Licences & Compliance', 'Where can I verify your Drug Licence and Pharmacist registration?', 'You can view our Drug Licence numbers (Form 20 / Form 21), issuing authority, redacted certificate previews, and Registered Pharmacist details on our Drug Licence & Regulatory Disclosure and Registered Pharmacists pages.', 2],
            ['Pricing Transparency', 'What do MRP, PTR, and PTC mean on the Price Transparency page?', 'MRP is the Maximum Retail Price printed on the pack. PTC is Price to Consumer, and PTR (when applicable for hospital/institutional transparency) is Price to Retailer. All prices are subject to batch MRP.', 3],
            ['Dispensing Policy', 'Do Schedule H / Rx medicines require a valid doctor prescription?', 'Yes. Medicines marked as Prescription Required (Rx) are dispensed strictly against a valid registered medical practitioner prescription at the pharmacy counter.', 4],
            ['Enquiries', 'Can I check availability of a specific medicine before visiting?', 'Yes. Use the Medicine Availability search page to check live status, or submit a general enquiry via our Contact Us page or WhatsApp button.', 5],
        ];

        foreach ($faqs as [$cat, $q, $a, $order]) {
            Faq::updateOrCreate(
                ['question' => $q],
                ['category' => $cat, 'answer' => $a, 'display_order' => $order, 'is_published' => true]
            );
        }

        $legalPages = [
            [
                'slug' => 'privacy-policy',
                'page_type' => 'privacy_policy',
                'title' => 'Privacy Policy',
                'subtitle' => 'How we handle enquiry contact details and website information',
                'content' => '<h2>1. Information We Collect</h2><p>When you submit a general enquiry on our website, we collect your name, mobile number, email address (optional), subject, and message strictly to respond to your medicine or service availability enquiry.</p><h2>2. Sensitive Medical Records</h2><p>We do not collect prescriptions, Aadhaar/PAN numbers, or personal medical records through our public website enquiry form.</p><h2>3. Data Protection</h2><p>Enquiry records are accessible only to authorized pharmacy staff for customer follow-up and are never sold or shared with third-party marketers.</p>',
            ],
            [
                'slug' => 'terms-conditions',
                'page_type' => 'terms_conditions',
                'title' => 'Terms & Conditions',
                'subtitle' => 'Website usage terms and medicine availability disclaimers',
                'content' => '<h2>1. Informational Purpose</h2><p>This website provides public pharmacy disclosures, medicine availability status, and indicative pricing for customer convenience. Stock levels at the physical counter may change during active dispensing hours.</p><h2>2. Prescription Compliance</h2><p>Prescription medicines are dispensed solely in person against a valid prescription verified by a registered pharmacist in accordance with the Drugs and Cosmetics Act, 1940 and Rules, 1945.</p>',
            ],
            [
                'slug' => 'medical-disclaimer',
                'page_type' => 'medical_disclaimer',
                'title' => 'Medical Disclaimer',
                'subtitle' => 'Important notice regarding medicine information',
                'content' => '<h2>No Medical Advice or Dosage Recommendation</h2><p>Information published on this website (including medicine names, generic compositions, strengths, and packaging units) is strictly for inventory availability and regulatory transparency. Nothing on this website constitutes medical advice, diagnosis, treatment recommendation, or dosage instruction. Always consult a qualified registered medical practitioner before taking or altering any medication.</p>',
            ],
            [
                'slug' => 'regulatory-disclosure',
                'page_type' => 'regulatory_disclosure',
                'title' => 'Regulatory Disclosure',
                'subtitle' => 'Pharmacy licensing, pharmacist supervision, and pricing transparency notice',
                'content' => '<h2>Statutory Pharmacy Disclosures</h2><p>This standalone pharmacy website publishes drug licence numbers, licensed premises address, registered pharmacist details, and periodic stock update information to support transparency directives applicable in Uttar Pradesh. Redacted copies of licences are published with personal identification numbers masked for privacy and security.</p>',
            ],
        ];

        foreach ($legalPages as $p) {
            Page::updateOrCreate(
                ['slug' => $p['slug']],
                array_merge($p, ['is_system_page' => true, 'is_published' => true, 'updated_by' => $adminId])
            );
        }

        $headerItems = [
            ['Home', 'home', 1],
            ['About Us', 'about', 2],
            ['Medicines', 'medicines.index', 3],
            ['Price List', 'prices.index', 4],
            ['Drug Licence', 'drug-licence', 5],
            ['Pharmacists', 'pharmacists', 6],
            ['Services', 'services', 7],
            ['Gallery', 'gallery', 8],
            ['FAQs', 'faqs', 9],
            ['Contact', 'contact', 10],
        ];

        foreach ($headerItems as [$label, $routeName, $order]) {
            NavigationMenu::updateOrCreate(
                ['location' => 'header', 'label' => $label],
                ['route_name' => $routeName, 'display_order' => $order, 'is_active' => true]
            );
        }
    }

    protected function seedSettingsAndSeo(PharmacyProfile $profile): void
    {
        $websiteSettings = [
            ['primary_color', 'appearance', '#0F766E', 'color', 'Primary Medical Teal Color', false],
            ['secondary_color', 'appearance', '#FFFFFF', 'color', 'Secondary Surface Color', false],
            ['accent_color', 'appearance', '#0F2942', 'color', 'Accent Dark Navy Color', false],
            ['font_family', 'appearance', 'Plus Jakarta Sans', 'string', 'Website Typography Font', false],
            ['show_hero_section', 'sections', '1', 'boolean', 'Show Hero Banner Section', false],
            ['show_categories_section', 'sections', '1', 'boolean', 'Show Featured Categories Section', false],
            ['show_services_section', 'sections', '1', 'boolean', 'Show Pharmacy Services Section', false],
            ['show_why_choose_us', 'sections', '1', 'boolean', 'Show Why Choose Us Section', false],
            ['show_gallery_section', 'sections', '1', 'boolean', 'Show Pharmacy Gallery Section', false],
            ['show_faq_section', 'sections', '1', 'boolean', 'Show FAQ Section', false],
            ['show_price_transparency_link', 'disclosures', '1', 'boolean', 'Show Medicine Price Transparency Page', false],
            ['show_quantity_in_public_directory', 'disclosures', '1', 'boolean', 'Display Available Quantity Publicly', false],
            ['show_mrp_in_public_directory', 'disclosures', '1', 'boolean', 'Display MRP Publicly', false],
            ['show_selling_price_in_public_directory', 'disclosures', '1', 'boolean', 'Display Selling Price Publicly', false],
            ['show_ptr_in_price_page', 'disclosures', '0', 'boolean', 'Display PTR on Price Transparency Page', false],
            ['header_announcement', 'header', 'Licensed Retail Pharmacy • Live Medicine Stock & UP Regulatory Disclosures', 'string', 'Header Top Announcement Bar', false],
            ['header_cta_text', 'header', 'Check Medicine Stock', 'string', 'Header Action Button Text', false],
            ['header_cta_url', 'header', '/medicines', 'string', 'Header Action Button URL', false],
            ['footer_text', 'footer', 'Designed & Developed by CodeBitsFlow Software Solutions Pvt. Ltd.', 'string', 'Footer Developer Attribution', true],
            ['show_codebitsflow_branding', 'footer', '1', 'boolean', 'Show CodeBitsFlow Attribution', true],
        ];

        foreach ($websiteSettings as [$key, $group, $value, $type, $label, $locked]) {
            WebsiteSetting::updateOrCreate(
                ['key' => $key],
                [
                    'group' => $group,
                    'value' => $value,
                    'type' => $type,
                    'label' => $label,
                    'is_locked_mandatory' => $locked,
                ]
            );
        }

        $seoPages = [
            ['home', 'Home Page', "{$profile->pharmacy_name} | Trusted Pharmacy & Medicine Availability", 'Check live medicine availability, drug licence details, and registered pharmacist information.'],
            ['medicines', 'Medicine Availability', "Medicine Availability & Stock | {$profile->pharmacy_name}", 'Search medicines by brand, generic name, manufacturer, and availability status.'],
            ['prices', 'Medicine Price Transparency', "Medicine Price Transparency | {$profile->pharmacy_name}", 'Transparent MRP and consumer pricing disclosures for medicines.'],
            ['drug_licence', 'Drug Licence Disclosure', "Drug Licence & Regulatory Disclosures | {$profile->pharmacy_name}", 'Verified Form 20 and Form 21 drug licence details and issuing authority disclosures.'],
            ['pharmacists', 'Registered Pharmacists', "Registered Pharmacists | {$profile->pharmacy_name}", 'Meet our State Pharmacy Council registered pharmacists and check duty schedules.'],
            ['about', 'About Us', "About {$profile->pharmacy_name}", 'Learn about our pharmacy establishment, facilities, mission, and opening hours.'],
            ['contact', 'Contact Us', "Contact {$profile->pharmacy_name}", 'Get directions, phone numbers, WhatsApp contact, and submit general enquiries.'],
        ];

        foreach ($seoPages as [$key, $label, $title, $desc]) {
            SeoSetting::updateOrCreate(
                ['page_key' => $key],
                [
                    'page_label' => $label,
                    'meta_title' => $title,
                    'meta_description' => $desc,
                    'robots_directive' => 'index,follow',
                    'schema_type' => 'Pharmacy',
                ]
            );
        }

        $systemSettings = [
            ['notify_email_enabled', 'notifications', '0', false, 'boolean', 'Enable Email Alerts', 'Send email notifications for overdue reviews, low stock, and new enquiries.'],
            ['notify_email_recipient', 'notifications', $profile->email, false, 'string', 'Alert Recipient Email', 'Email address to receive administrative alerts.'],
            ['enquiry_email_notifications', 'notifications', '0', false, 'boolean', 'Email on New Customer Enquiry', 'Notify pharmacy email when a customer submits the contact form.'],
            ['backup_retention_days', 'backup', '30', false, 'string', 'Backup Retention (Days)', 'Recommended number of days to keep local SQL backups.'],
        ];

        foreach ($systemSettings as [$key, $group, $val, $enc, $type, $label, $desc]) {
            SystemSetting::updateOrCreate(
                ['key' => $key],
                [
                    'group' => $group,
                    'value' => $val,
                    'is_encrypted' => $enc,
                    'type' => $type,
                    'label' => $label,
                    'description' => $desc,
                ]
            );
        }
    }

    protected function seedEnquiries(?int $adminId): void
    {
        if (Enquiry::query()->count() > 0) {
            return;
        }

        $enq1 = Enquiry::create([
            'reference_number' => 'ENQ-2026-0001',
            'full_name' => 'Ramesh Chandra',
            'email' => 'ramesh.sample@example.com',
            'mobile_number' => '9839000111',
            'subject' => 'Availability of Omron BP Monitor',
            'message' => 'Hello, is the Omron HEM-7120 digital BP monitor currently available at your Gomti Nagar counter?',
            'status' => 'new',
            'source_page' => 'contact',
        ]);

        $enq2 = Enquiry::create([
            'reference_number' => 'ENQ-2026-0002',
            'full_name' => 'Anjali Srivastava',
            'email' => 'anjali.sample@example.com',
            'mobile_number' => '9415000222',
            'subject' => 'Cold-chain insulin storage enquiry',
            'message' => 'Could you confirm evening pharmacist availability for insulin dispensing today?',
            'status' => 'contacted',
            'source_page' => 'services',
            'assigned_to' => $adminId,
        ]);

        EnquiryNote::create([
            'enquiry_id' => $enq2->id,
            'user_id' => $adminId,
            'note' => 'Called customer and confirmed pharmacist availability up to 10:00 PM.',
        ]);
    }
}
