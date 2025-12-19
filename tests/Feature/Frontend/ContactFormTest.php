<?php

namespace Tests\Feature\Frontend;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
    }

    public function test_contact_form_submission_succeeds_with_valid_data(): void
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->post('/contact', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '0501234567',
            'subject' => 'Test Subject',
            'message' => 'This is a test message for the contact form.',
        ]);

        $response->assertRedirect();
        
        $this->assertDatabaseHas('contact_submissions', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }

    public function test_contact_form_fails_without_name(): void
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->post('/contact', [
            'email' => 'test@example.com',
            'phone' => '0501234567',
            'message' => 'Test message',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_contact_form_fails_without_email(): void
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->post('/contact', [
            'name' => 'Test User',
            'phone' => '0501234567',
            'message' => 'Test message',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_contact_form_fails_with_invalid_email(): void
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->post('/contact', [
            'name' => 'Test User',
            'email' => 'invalid-email',
            'phone' => '0501234567',
            'message' => 'Test message',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_contact_form_fails_without_message(): void
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->post('/contact', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '0501234567',
        ]);

        $response->assertSessionHasErrors('message');
    }

    public function test_guest_cannot_submit_contact_form(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '0501234567',
            'message' => 'Test message',
        ]);

        $response->assertRedirect('/login');
    }
}
