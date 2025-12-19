<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\ContactSubmission;
use App\Models\QuoteRequest;
use App\Models\InvestmentRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

class MessageManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
        
        Role::create(['name' => 'admin']);
        
        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
    }

    public function test_admin_can_view_messages_list(): void
    {
        ContactSubmission::factory()->count(3)->create();
        QuoteRequest::factory()->count(2)->create();
        
        $response = $this->actingAs($this->admin)->get('/admin/messages');
        
        $response->assertStatus(200);
    }

    public function test_admin_can_view_contact_message(): void
    {
        $message = ContactSubmission::factory()->create();
        
        $response = $this->actingAs($this->admin)->get("/admin/messages/contact/{$message->id}");
        
        $response->assertStatus(200);
    }

    public function test_admin_can_view_quote_request(): void
    {
        $quote = QuoteRequest::factory()->create();
        
        $response = $this->actingAs($this->admin)->get("/admin/messages/quote/{$quote->id}");
        
        $response->assertStatus(200);
    }

    public function test_admin_can_toggle_message_read_status(): void
    {
        $message = ContactSubmission::factory()->create(['is_read' => false]);
        
        $response = $this->actingAs($this->admin)->post("/admin/messages/contact/{$message->id}/toggle-read");
        
        $response->assertJson(['success' => true]);
        
        $message->refresh();
        $this->assertTrue((bool) $message->is_read);
    }

    public function test_admin_can_delete_contact_message(): void
    {
        $message = ContactSubmission::factory()->create();
        
        $response = $this->actingAs($this->admin)->delete("/admin/messages/contact/{$message->id}");
        
        $response->assertRedirect('/admin/messages');
        
        $this->assertDatabaseMissing('contact_submissions', [
            'id' => $message->id,
        ]);
    }

    public function test_admin_can_mark_all_messages_as_read(): void
    {
        ContactSubmission::factory()->count(3)->create(['is_read' => false]);
        QuoteRequest::factory()->count(2)->create(['is_read' => false]);
        
        $response = $this->actingAs($this->admin)->post('/admin/messages/mark-all-read');
        
        $response->assertJson(['success' => true]);
        
        $this->assertEquals(0, ContactSubmission::where('is_read', false)->count());
        $this->assertEquals(0, QuoteRequest::where('is_read', false)->count());
    }

    public function test_admin_can_get_unread_count(): void
    {
        ContactSubmission::factory()->count(3)->create(['is_read' => false]);
        QuoteRequest::factory()->count(2)->create(['is_read' => false]);
        
        $response = $this->actingAs($this->admin)->get('/admin/messages/unread-count');
        
        $response->assertJson(['count' => 5]);
    }

    public function test_admin_can_get_latest_messages(): void
    {
        ContactSubmission::factory()->count(3)->create(['is_read' => false]);
        
        $response = $this->actingAs($this->admin)->get('/admin/messages/latest');
        
        $response->assertStatus(200);
        $response->assertJsonStructure(['messages', 'count']);
    }
}
