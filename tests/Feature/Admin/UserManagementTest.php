<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
        
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'user']);
        
        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
    }

    public function test_admin_can_view_users_list(): void
    {
        User::factory()->count(5)->create();
        
        $response = $this->actingAs($this->admin)->get('/admin/users');
        
        $response->assertStatus(200);
    }

    public function test_admin_can_view_create_user_form(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/users/create');
        
        $response->assertStatus(200);
    }

    public function test_admin_can_create_new_user(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/users', [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'user',
            'is_active' => true,
        ]);
        
        $response->assertRedirect('/admin/users');
        
        $this->assertDatabaseHas('users', [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'is_admin' => false,
        ]);
    }

    public function test_admin_role_sets_is_admin_flag_when_creating_user(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/users', [
            'name' => 'Admin User',
            'email' => 'admin-user@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response->assertRedirect('/admin/users');

        $this->assertDatabaseHas('users', [
            'email' => 'admin-user@example.com',
            'role' => 'admin',
            'is_admin' => true,
        ]);
    }

    public function test_admin_can_edit_user(): void
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($this->admin)->get("/admin/users/{$user->id}/edit");
        
        $response->assertStatus(200);
    }

    public function test_admin_can_update_user(): void
    {
        $user = User::factory()->create();
        $user->assignRole('user');
        
        $response = $this->actingAs($this->admin)->put("/admin/users/{$user->id}", [
            'name' => 'Updated Name',
            'email' => $user->email,
            'role' => 'user',
            'is_active' => true,
        ]);
        
        $response->assertRedirect('/admin/users');
        
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
        ]);
    }

    public function test_updating_user_role_to_admin_syncs_is_admin_flag(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'is_admin' => false,
        ]);
        $user->syncAccessState('user');

        $response = $this->actingAs($this->admin)->put("/admin/users/{$user->id}", [
            'name' => $user->name,
            'email' => $user->email,
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response->assertRedirect('/admin/users');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'admin',
            'is_admin' => true,
        ]);
    }

    public function test_admin_can_delete_user(): void
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($this->admin)->delete("/admin/users/{$user->id}");
        
        $response->assertRedirect('/admin/users');
        
        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
        ]);
    }

    public function test_admin_cannot_delete_self(): void
    {
        $response = $this->actingAs($this->admin)->delete("/admin/users/{$this->admin->id}");
        
        $response->assertRedirect();
        
        $this->assertDatabaseHas('users', [
            'id' => $this->admin->id,
        ]);
    }

    public function test_admin_can_toggle_user_active_status(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        
        $response = $this->actingAs($this->admin)->post("/admin/users/{$user->id}/toggle-active");
        
        $response->assertJson(['success' => true]);
        
        $user->refresh();
        $this->assertFalse($user->is_active);
    }

    public function test_admin_cannot_change_own_role_via_manual_request(): void
    {
        $response = $this->actingAs($this->admin)->put("/admin/users/{$this->admin->id}", [
            'name' => $this->admin->name,
            'email' => $this->admin->email,
            'role' => 'user',
            'is_active' => true,
        ]);

        $response->assertRedirect();
        $this->assertTrue($this->admin->fresh()->isAdmin());
    }

    public function test_admin_cannot_deactivate_self_via_update_request(): void
    {
        $response = $this->actingAs($this->admin)->put("/admin/users/{$this->admin->id}", [
            'name' => $this->admin->name,
            'email' => $this->admin->email,
            'role' => 'admin',
            'is_active' => false,
        ]);

        $response->assertRedirect();
        $this->assertTrue($this->admin->fresh()->is_active);
    }
}
