<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Medicine;
use App\Models\User;
use Database\Seeders\PharmacyDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAllModulesSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PharmacyDemoSeeder::class);
    }

    public function test_all_admin_pages_and_reports_render_successfully_for_administrator(): void
    {
        $admin = User::where('email', 'admin@pharmacy.local')->firstOrFail();
        $medicine = Medicine::firstOrFail();
        $enquiry = Enquiry::firstOrFail();

        $routes = [
            route('admin.dashboard'),
            route('admin.pharmacy.profile'),
            route('admin.pharmacy.opening-hours'),
            route('admin.licences.index'),
            route('admin.licences.create'),
            route('admin.pharmacists.index'),
            route('admin.pharmacists.create'),
            route('admin.categories.index'),
            route('admin.categories.subcategories'),
            route('admin.manufacturers.index'),
            route('admin.manufacturers.brands'),
            route('admin.medicines.index'),
            route('admin.medicines.create'),
            route('admin.medicines.edit', $medicine),
            route('admin.inventory.index'),
            route('admin.inventory.low-stock'),
            route('admin.inventory.out-of-stock'),
            route('admin.inventory.bulk-update'),
            route('admin.inventory.adjustment'),
            route('admin.inventory.history'),
            route('admin.inventory.weekly-review'),
            route('admin.prices.index'),
            route('admin.prices.bulk-update'),
            route('admin.prices.history'),
            route('admin.imports.upload', 'medicines'),
            route('admin.imports.upload', 'inventory'),
            route('admin.imports.upload', 'prices'),
            route('admin.imports.history'),
            route('admin.imports.export'),
            route('admin.regulatory.checklist'),
            route('admin.regulatory.history'),
            route('admin.regulatory.settings'),
            route('admin.cms.banners'),
            route('admin.cms.about'),
            route('admin.cms.services'),
            route('admin.cms.gallery'),
            route('admin.cms.faqs'),
            route('admin.cms.pages'),
            route('admin.cms.pages.create'),
            route('admin.cms.navigation'),
            route('admin.cms.header'),
            route('admin.cms.footer'),
            route('admin.cms.appearance'),
            route('admin.cms.seo'),
            route('admin.qr-codes.index'),
            route('admin.enquiries.index'),
            route('admin.enquiries.show', $enquiry),
            route('admin.reports.index'),
            route('admin.users.index'),
            route('admin.users.roles'),
            route('admin.users.permissions'),
            route('admin.notifications.index'),
            route('admin.activity-logs.index'),
            route('admin.settings.general'),
            route('admin.settings.email'),
            route('admin.settings.backups'),
            route('admin.settings.profile'),
        ];

        foreach ($routes as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }

        // Verify PDF & XLSX report downloads + SQL backup creation
        $this->actingAs($admin)
            ->get(route('admin.reports.export', ['type' => 'complete_inventory', 'format' => 'pdf']))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.reports.export', ['type' => 'medicine_pricing', 'format' => 'xlsx']))
            ->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.settings.backups.create'))
            ->assertRedirect();
    }
}
