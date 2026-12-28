<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\PharmacyDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PharmacyDemoSeeder::class);
    }

    public function test_unauthenticated_users_are_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_public_registration_route_is_not_available(): void
    {
        $this->get('/register')->assertNotFound();
        $this->get('/admin/register')->assertNotFound();
    }

    public function test_active_admin_can_login_and_inactive_user_cannot(): void
    {
        $admin = User::where('email', 'admin@pharmacy.local')->firstOrFail();

        $this->post(route('admin.login.submit'), [
            'email' => $admin->email,
            'password' => 'Admin@12345',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();

        $inactive = User::factory()->create([
            'password' => Hash::make('Secret@123'),
            'is_active' => false,
        ]);
        $inactive->assignRole('Staff');

        $this->post(route('admin.login.submit'), [
            'email' => $inactive->email,
            'password' => 'Secret@123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
