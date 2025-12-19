<?php

namespace Tests\Feature\Frontend;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class QuoteRequestFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
    }

    public function test_quote_request_form_submission_succeeds(): void
    {
        $response = $this->post('/request-quote', [
            'name' => 'Test Company',
            'email' => 'company@example.com',
            'phone' => '0501234567',
            'company' => 'Test Company LLC',
            'service_type' => 'audit',
            'message' => 'We need audit services for our company.',
        ]);

        $response->assertRedirect();
        
        $this->assertDatabaseHas('quote_requests', [
            'name' => 'Test Company',
            'email' => 'company@example.com',
        ]);
    }

    public function test_quote_request_fails_without_required_fields(): void
    {
        $response = $this->post('/request-quote', []);

        $response->assertSessionHasErrors(['name', 'email']);
    }

    public function test_quote_request_fails_with_invalid_email(): void
    {
        $response = $this->post('/request-quote', [
            'name' => 'Test User',
            'email' => 'not-an-email',
            'message' => 'Test message',
        ]);

        $response->assertSessionHasErrors('email');
    }
}
