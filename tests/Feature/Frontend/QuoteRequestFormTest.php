<?php

namespace Tests\Feature\Frontend;

use App\Mail\FormSubmissionNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class QuoteRequestFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
        config()->set('mail.forms_recipient', 'forms@example.com');
    }

    public function test_quote_request_form_submission_succeeds(): void
    {
        Mail::fake();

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

        Mail::assertSent(FormSubmissionNotification::class, function (FormSubmissionNotification $mail) {
            return $mail->type === 'quote' && $mail->hasTo('forms@example.com');
        });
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
