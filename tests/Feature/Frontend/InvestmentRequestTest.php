<?php

namespace Tests\Feature\Frontend;

use App\Mail\FormSubmissionNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class InvestmentRequestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
        config()->set('mail.forms_recipient', 'forms@example.com');
    }

    public function test_investment_request_submission_succeeds(): void
    {
        Mail::fake();

        $response = $this->post('/investment-request', [
            'name' => 'Investor Name',
            'email' => 'investor@example.com',
            'phone' => '0501234567',
            'company' => 'Investment Company',
            'message' => 'Interested in investment opportunities.',
        ]);

        $response->assertRedirect();
        
        $this->assertDatabaseHas('investment_requests', [
            'name' => 'Investor Name',
            'email' => 'investor@example.com',
            'message' => 'Interested in investment opportunities.',
        ]);

        Mail::assertSent(FormSubmissionNotification::class, function (FormSubmissionNotification $mail) {
            return $mail->type === 'investment' && $mail->hasTo('forms@example.com');
        });
    }

    public function test_investment_request_fails_without_name(): void
    {
        $response = $this->post('/investment-request', [
            'email' => 'investor@example.com',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_investment_request_fails_without_email(): void
    {
        $response = $this->post('/investment-request', [
            'name' => 'Investor Name',
        ]);

        $response->assertSessionHasErrors('email');
    }
}
