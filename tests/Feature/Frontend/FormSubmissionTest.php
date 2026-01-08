<?php

namespace Tests\Feature\Frontend;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class FormSubmissionTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    public function test_contact_form_submission_success()
    {
        $response = $this->post(route('contact.submit'), [
            'name' => $this->faker->name,
            'email' => $this->faker->email,
            'subject' => 'Test Subject', // Check if 'subject' is required or 'phone' etc.
            'message' => 'This is a test message.',
            'phone' => '1234567890',
        ]);

        $response->assertStatus(302); // Redirect back
        $response->assertSessionHasNoErrors();
        // $this->assertDatabaseHas('contact_submissions', ['email' => ...]); // If DB storage is implemented
    }

    public function test_contact_form_validation_error()
    {
        // Create and authenticate a user first (contact form requires auth)
        $user = \App\Models\User::factory()->create([
            'email_verified_at' => now(),
        ]);
        
        $response = $this->actingAs($user)->post(route('contact.submit'), [
            'name' => '', // Empty name
            'email' => 'invalid-email',
            'message' => '',
            'phone' => '', // Phone is also required
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'message', 'phone']);
    }

    public function test_investment_request_submission_success()
    {
        $response = $this->post(route('investment.request.store'), [
            'name' => 'Investor Name',
            'email' => 'investor@example.com',
            'phone' => '01012345678',
            'company' => 'Invest Corp',
            'message' => 'I want to invest.',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('investment_requests', [
            'email' => 'investor@example.com'
        ]);
    }
}
