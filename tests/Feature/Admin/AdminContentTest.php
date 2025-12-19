<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Industry;
use App\Models\Achievement;
use App\Models\Article;
use Spatie\Permission\Models\Role;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // Create Admin User
        $this->admin = User::factory()->create();

        // Assign admin role if using Spatie Permission
        // Check if Role exists or create it
        if (!Role::where('name', 'admin')->exists()) {
            Role::create(['name' => 'admin']);
        }
        $this->admin->assignRole('admin');
    }

    public function test_admin_can_view_industries_list()
    {
        Industry::factory()->create(['name_en' => 'Test Industry']);

        $response = $this->actingAs($this->admin)->get(route('admin.industries.index'));

        $response->assertStatus(200);
        $response->assertSee('Test Industry');
    }

    public function test_admin_can_create_industry()
    {
        $response = $this->actingAs($this->admin)->post(route('admin.industries.store'), [
            'name_ar' => 'صناعة جديدة',
            'name_en' => 'New Industry',
            'slug' => 'new-industry',
            'order' => 1,
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('admin.industries.index'));
        $this->assertDatabaseHas('industries', ['name_en' => 'New Industry']);
    }

    public function test_admin_can_view_achievements()
    {
        Achievement::factory()->create(['title_en' => 'Winner 2024']);

        $response = $this->actingAs($this->admin)->get(route('admin.achievements.index'));

        $response->assertStatus(200);
        $response->assertSee('Winner 2024');
    }

    public function test_admin_can_view_knowledge_center_articles()
    {
        Article::factory()->create(['title_en' => 'Admin Guide']);

        $response = $this->actingAs($this->admin)->get(route('admin.knowledge-center.index'));

        $response->assertStatus(200);
        $response->assertSee('Admin Guide');
    }

    public function test_non_admin_cannot_access_industries()
    {
        $user = User::factory()->create(); // No admin role

        $response = $this->actingAs($user)->get(route('admin.industries.index'));

        $response->assertStatus(403);
    }
}
