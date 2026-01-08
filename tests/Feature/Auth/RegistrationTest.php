<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create roles if they don't exist
        if (!Role::where('name', 'user')->exists()) {
            Role::create(['name' => 'user', 'guard_name' => 'web']);
        }
        if (!Role::where('name', 'admin')->exists()) {
            Role::create(['name' => 'admin', 'guard_name' => 'web']);
        }
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        // Regular users are redirected to home page
        $response->assertRedirect(route('home', absolute: false));
    }

    public function test_admin_registration_page_can_be_rendered(): void
    {
        $response = $this->get('/admin-register-secret-2025');

        $response->assertStatus(200);
    }

    public function test_admin_can_register_with_secret_key(): void
    {
        $response = $this->post('/admin-register-secret-2025', [
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'admin_secret' => 'AnanyAdmin2025!',
        ]);

        $this->assertAuthenticated();
        // Admin users are redirected to admin dashboard
        $response->assertRedirect(route('admin.dashboard', absolute: false));
    }

    public function test_admin_cannot_register_with_wrong_secret_key(): void
    {
        $response = $this->post('/admin-register-secret-2025', [
            'name' => 'Admin User',
            'email' => 'admin2@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'admin_secret' => 'wrong-secret',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('admin_secret');
    }
}
