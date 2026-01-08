<?php

namespace Tests\Feature\Security;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;
use App\Models\User;

class SessionSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        \Spatie\Permission\Models\Role::create(['name' => 'user']);
    }

    public function test_session_is_invalidated_on_logout()
    {
        // Create a verified user to avoid email verification redirect
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);
        $user->assignRole('user');

        // Login using actingAs to simulate authenticated state
        $this->actingAs($user);

        $this->assertAuthenticated();

        // Logout
        $this->post('/logout');

        // Verify user is guest
        $this->assertGuest();

        // Start a fresh session to ensure no stale user data
        $this->withSession([]);
        
        // Try to access admin dashboard
        $response = $this->get('/admin/dashboard');

        // Should be redirected (302 status)
        $response->assertStatus(302);
    }

    public function test_session_cookie_parameters_are_secure()
    {
        // Check config values
        $this->assertTrue(config('session.http_only'), 'Session cookie should be HttpOnly.');
        $this->assertEquals('lax', config('session.same_site'), 'Session SameSite attribute should be Lax (or Strict).');

        // Ensure secure cookie is enabled if APP_ENV is production (optional check)
        if (app()->environment('production')) {
            $this->assertTrue(config('session.secure'), 'Session cookie should be Secure in production.');
        }
    }

    public function test_guest_cannot_access_admin_dashboard()
    {
        // Start a fresh session to ensure no stale user data
        $this->withSession([]);
        
        $response = $this->get('/admin/dashboard');

        // Should redirect to login, not allow access
        $response->assertStatus(302);
    }

    public function test_password_confirmation_timeout()
    {
        // Check if password confirmation timeout is set reasonable (e.g. 3 hours = 10800 seconds)
        // This is commonly found in config/auth.php
        $timeout = config('auth.password_timeout', 10800);
        $this->assertLessThanOrEqual(10800, $timeout, 'Password confirmation timeout should not be excessive.');
    }
}
