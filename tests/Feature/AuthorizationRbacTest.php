<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\PharmacyDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PharmacyDemoSeeder::class);
    }

    public function test_staff_cannot_access_user_management_or_backups(): void
    {
        $staff = User::where('email', 'staff@pharmacy.local')->firstOrFail();

        $this->actingAs($staff)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($staff)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.settings.backups'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.licences.create'))->assertForbidden();
    }

    public function test_inventory_manager_can_access_inventory_but_not_user_management(): void
    {
        $manager = User::where('email', 'inventory@pharmacy.local')->firstOrFail();

        $this->actingAs($manager)->get(route('admin.inventory.index'))->assertOk();
        $this->actingAs($manager)->get(route('admin.imports.upload', 'inventory'))->assertOk();
        $this->actingAs($manager)->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_administrator_has_full_access(): void
    {
        $admin = User::where('email', 'admin@pharmacy.local')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.settings.backups'))->assertOk();
        $this->actingAs($admin)->get(route('admin.regulatory.checklist'))->assertOk();
    }
}
