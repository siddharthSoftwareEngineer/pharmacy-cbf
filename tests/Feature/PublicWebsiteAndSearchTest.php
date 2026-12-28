<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Medicine;
use Database\Seeders\PharmacyDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicWebsiteAndSearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PharmacyDemoSeeder::class);
    }

    public function test_all_public_pages_render_without_authentication(): void
    {
        $medicine = Medicine::firstOrFail();

        $this->get(route('home'))->assertOk()->assertSee('Your Trusted Pharmacy for Quality Healthcare');
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Our Registered Pharmacists')
            ->assertSee('Dr. Amitabh Tiwari (Sample)')
            ->assertSee('Our Pharmacy Services')
            ->assertSee('Pharmacy Photographs');
        $this->get(route('drug-licence'))->assertOk();
        $this->get(route('pharmacists'))->assertOk();
        $this->get(route('medicines.index'))->assertOk();
        $this->get(route('medicines.show', $medicine->slug))->assertOk();
        $this->get(route('prices.index'))->assertOk();
        $this->get(route('services'))->assertOk();
        $this->get(route('gallery'))->assertOk();
        $this->get(route('faqs'))->assertOk();
        $this->get(route('contact'))->assertOk();
        $this->get(route('legal.privacy'))->assertOk();
        $this->get(route('legal.terms'))->assertOk();
        $this->get(route('legal.disclaimer'))->assertOk();
        $this->get(route('legal.regulatory'))->assertOk();
        $this->get(route('sitemap'))->assertOk()->assertHeader('Content-Type', 'application/xml');
        $this->get(route('robots'))->assertOk()->assertSee('Disallow: /admin');
    }

    public function test_public_medicine_directory_filters_and_search_work(): void
    {
        $this->get(route('medicines.index', ['search' => 'Paracetamol']))
            ->assertOk()
            ->assertSee('Dolo 650 Tablet');

        $this->get(route('medicines.index', ['availability' => 'out_of_stock']))
            ->assertOk()
            ->assertSee('Asthalin 100mcg Inhaler');
    }

    public function test_customer_can_submit_general_enquiry(): void
    {
        $this->post(route('contact.store'), [
            'full_name' => 'Vikas Mishra',
            'mobile_number' => '+91 9839001122',
            'email' => 'vikas@example.com',
            'subject' => 'Checking medicine stock',
            'message' => 'Is Dolo 650 available today?',
        ])->assertRedirect();

        $this->assertDatabaseHas('enquiries', [
            'full_name' => 'Vikas Mishra',
            'subject' => 'Checking medicine stock',
            'status' => 'new',
        ]);
        $this->assertGreaterThanOrEqual(1, Enquiry::where('full_name', 'Vikas Mishra')->count());
    }

    public function test_homepage_works_with_database_cache_driver_and_serializable_classes_disabled(): void
    {
        config(['cache.default' => 'database', 'cache.serializable_classes' => false]);

        $this->get(route('home'))->assertOk();
        $this->get(route('home'))->assertOk();
    }

    public function test_header_cta_url_resolves_relative_to_subdirectory_base_path(): void
    {
        $this->withServerVariables([
            'SCRIPT_NAME' => '/pharmacy-cbf/index.php',
            'PHP_SELF' => '/pharmacy-cbf/index.php',
            'SCRIPT_FILENAME' => public_path('index.php'),
            'HTTP_HOST' => 'projects.codebitsflow.com',
            'HTTPS' => 'on',
        ])
            ->get('https://projects.codebitsflow.com/pharmacy-cbf/contact-us')
            ->assertOk()
            ->assertSee('href="https://projects.codebitsflow.com/pharmacy-cbf/medicines"', false)
            ->assertDontSee('href="/medicines"', false);
    }
}
