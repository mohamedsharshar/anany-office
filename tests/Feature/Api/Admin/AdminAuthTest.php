<?php

namespace Tests\Feature\Api\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::create(['name' => 'admin']);
        Role::create(['name' => 'user']);
    }

    public function test_admin_can_login_via_admin_api(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->postJson('/api/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'user',
                    'token',
                ],
            ]);
    }

    public function test_regular_user_cannot_login_via_admin_api(): void
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $response = $this->postJson('/api/admin/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('status', false);
    }

    public function test_unverified_admin_cannot_login_via_admin_api(): void
    {
        $admin = User::factory()->unverified()->create();
        $admin->assignRole('admin');

        $response = $this->postJson('/api/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('status', false);
    }

    public function test_non_admin_token_cannot_access_admin_api_routes(): void
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/admin/user');

        $response->assertForbidden()
            ->assertJsonPath('status', false);
    }
}
