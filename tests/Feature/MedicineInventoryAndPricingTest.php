<?php

namespace Tests\Feature;

use App\Models\DrugLicence;
use App\Models\Medicine;
use App\Models\User;
use Database\Seeders\PharmacyDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MedicineInventoryAndPricingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PharmacyDemoSeeder::class);
    }

    public function test_inventory_adjustment_updates_stock_history_and_public_page(): void
    {
        $admin = User::where('email', 'admin@pharmacy.local')->firstOrFail();
        $medicine = Medicine::where('product_code', 'MED-1008')->firstOrFail(); // initially out of stock (0)

        $this->actingAs($admin)->post(route('admin.inventory.adjustment.store'), [
            'medicine_id' => $medicine->id,
            'available_quantity' => 45,
            'low_stock_threshold' => 10,
            'adjustment_reason' => 'New stock received from supplier',
        ])->assertRedirect();

        $this->assertDatabaseHas('medicine_stocks', [
            'medicine_id' => $medicine->id,
            'available_quantity' => 45,
            'stock_status' => 'in_stock',
        ]);

        $this->assertDatabaseHas('inventory_transactions', [
            'medicine_id' => $medicine->id,
            'previous_quantity' => 0,
            'updated_quantity' => 45,
            'quantity_difference' => 45,
        ]);

        $this->get(route('medicines.show', $medicine->slug))
            ->assertOk()
            ->assertSee('In Stock')
            ->assertSee('45 units');
    }

    public function test_price_update_records_price_history(): void
    {
        $admin = User::where('email', 'admin@pharmacy.local')->firstOrFail();
        $medicine = Medicine::where('product_code', 'MED-1001')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.prices.update', $medicine), [
            'mrp' => 38.00,
            'ptc' => 34.00,
            'selling_price' => 34.00,
            'show_mrp' => '1',
            'show_ptc' => '1',
            'show_selling_price' => '1',
            'change_reason' => 'Updated batch MRP',
        ])->assertRedirect();

        $this->assertDatabaseHas('medicine_prices', [
            'medicine_id' => $medicine->id,
            'mrp' => 38.00,
            'ptc' => 34.00,
        ]);

        $this->assertDatabaseHas('medicine_price_histories', [
            'medicine_id' => $medicine->id,
            'updated_mrp' => 38.00,
            'change_reason' => 'Updated batch MRP',
        ]);
    }

    public function test_weekly_inventory_review_confirmation_logs_snapshot(): void
    {
        $admin = User::where('email', 'admin@pharmacy.local')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.inventory.weekly-review.confirm'), [
            'remarks' => 'Verified weekly shelf stock',
        ])->assertRedirect();

        $this->assertDatabaseHas('inventory_review_logs', [
            'remarks' => 'Verified weekly shelf stock',
            'status' => 'completed',
        ]);
    }

    public function test_mandatory_drug_licence_cannot_be_hidden_and_original_doc_requires_auth(): void
    {
        $admin = User::where('email', 'admin@pharmacy.local')->firstOrFail();
        $licence = DrugLicence::where('is_mandatory_disclosure', true)->firstOrFail();

        Storage::disk('local')->put('private-licences/secret.pdf', 'private-content');
        $licence->update(['original_document_path' => 'private-licences/secret.pdf']);

        $this->get(route('admin.licences.download-original', $licence))
            ->assertRedirect(route('admin.login'));

        $this->actingAs($admin)->put(route('admin.licences.update', $licence), [
            'licence_type' => $licence->licence_type,
            'form_code' => $licence->form_code,
            'licence_number' => $licence->licence_number,
            'licence_holder_name' => $licence->licence_holder_name,
            'issuing_authority' => $licence->issuing_authority,
            'licensed_premises_address' => $licence->licensed_premises_address,
            'renewal_reminder_days' => 30,
            'status' => 'active',
            // is_publicly_visible intentionally omitted (false)
        ])->assertSessionHasErrors('is_publicly_visible');
    }
}
