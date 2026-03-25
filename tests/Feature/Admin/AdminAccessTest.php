<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create admin role
        Role::create(['name' => 'admin']);
    }

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        // Start a fresh session to ensure no stale user data
        $this->withSession([]);
        
        $response = $this->get('/admin/dashboard');
        
        // Guest should be redirected to login
        $response->assertStatus(302);
    }

    public function test_regular_user_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get('/admin/dashboard');
        
        $response->assertStatus(403);
    }

    public function test_admin_can_access_dashboard(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        
        $response = $this->actingAs($admin)->get('/admin/dashboard');
        
        $response->assertStatus(200);
    }

    public function test_unverified_admin_is_redirected_to_email_verification(): void
    {
        $admin = User::factory()->unverified()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertRedirect(route('verification.notice', absolute: false));
    }

    public function test_inactive_admin_is_logged_out_and_redirected_to_login(): void
    {
        $admin = User::factory()->create([
            'is_active' => false,
        ]);
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertRedirect(route('login', absolute: false));
        $this->assertGuest();
    }

    public function test_admin_can_access_users_page(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        
        $response = $this->actingAs($admin)->get('/admin/users');
        
        $response->assertStatus(200);
    }

    public function test_admin_can_access_services_page(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        
        $response = $this->actingAs($admin)->get('/admin/services');
        
        $response->assertStatus(200);
    }

    public function test_admin_can_access_industries_page(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        
        $response = $this->actingAs($admin)->get('/admin/industries');
        
        $response->assertStatus(200);
    }

    public function test_admin_can_access_achievements_page(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        
        $response = $this->actingAs($admin)->get('/admin/achievements');
        
        $response->assertStatus(200);
    }

    public function test_admin_can_access_knowledge_center_page(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        
        $response = $this->actingAs($admin)->get('/admin/knowledge-center');
        
        $response->assertStatus(200);
    }

    public function test_admin_can_access_faqs_page(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        
        $response = $this->actingAs($admin)->get('/admin/faqs');
        
        $response->assertStatus(200);
    }

    public function test_admin_can_access_messages_page(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        
        $response = $this->actingAs($admin)->get('/admin/messages');
        
        $response->assertStatus(200);
    }

    public function test_admin_can_access_settings_page(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        
        $response = $this->actingAs($admin)->get('/admin/settings');
        
        $response->assertStatus(200);
    }
}
