<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_is_accessible(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('MUA HAWZA');
    }

    public function test_booking_config_has_valid_wa_number_format(): void
    {
        $wa = config('booking.wa_number');

        $this->assertNotEmpty($wa);
        $this->assertMatchesRegularExpression('/^62[0-9]+$/', $wa);
    }

    public function test_user_model_allows_mass_assignment_of_phone_and_role(): void
    {
        $user = User::create([
            'name' => 'Test Pelanggan',
            'email' => 'pelanggan@mua.test',
            'phone' => '081234567899',
            'role' => 'user',
            'password' => 'secret123',
        ]);

        $this->assertSame('081234567899', $user->phone);
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('secret123', $user->password));
    }

    public function test_register_creates_user_with_user_role_and_logs_in(): void
    {
        $response = $this->post('/register', [
            'name' => 'Ayu Lestari',
            'email' => 'ayu@mua.test',
            'phone' => '081298765432',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'email' => 'ayu@mua.test',
            'phone' => '081298765432',
            'role' => 'user',
        ]);
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $this->seed(AdminSeeder::class);

        $response = $this->post('/login', [
            'email' => 'admin@mua.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_customer_login_redirects_to_home(): void
    {
        $this->seed(AdminSeeder::class);

        $response = $this->post('/login', [
            'email' => 'sari@mua.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();
    }

    public function test_invalid_login_shows_validation_error(): void
    {
        $this->seed(AdminSeeder::class);

        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@mua.test',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_role_middleware_blocks_non_admin_from_admin_dashboard(): void
    {
        $this->seed(AdminSeeder::class);
        $customer = User::where('email', 'sari@mua.test')->firstOrFail();

        $response = $this->actingAs($customer)->get(route('admin.dashboard'));

        $response->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_when_visiting_admin_dashboard(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_access_dashboard_with_seeded_database(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@mua.test')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Studio');
        $response->assertSee('Admin MUA');
        $response->assertSee('Sari Wulandari');
    }

    public function test_authenticated_user_can_logout(): void
    {
        $this->seed(AdminSeeder::class);
        $admin = User::where('email', 'admin@mua.test')->firstOrFail();

        $response = $this->actingAs($admin)->post(route('logout'));

        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }
}
