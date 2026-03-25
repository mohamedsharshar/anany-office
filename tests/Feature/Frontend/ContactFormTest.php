<?php

namespace Tests\Feature\Frontend;

use App\Mail\FormSubmissionNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
        config()->set('mail.forms_recipient', 'forms@example.com');
    }

    public function test_contact_form_submission_succeeds_with_valid_data(): void
    {
        Mail::fake();

        $response = $this->post('/contact', [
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

        Mail::assertSent(FormSubmissionNotification::class, function (FormSubmissionNotification $mail) {
            return $mail->type === 'contact' && $mail->hasTo('forms@example.com');
        });
    }

    public function test_contact_form_fails_without_name(): void
    {
        $response = $this->post('/contact', [
            'email' => 'test@example.com',
            'phone' => '0501234567',
            'message' => 'Test message',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_contact_form_fails_without_email(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Test User',
            'phone' => '0501234567',
            'message' => 'Test message',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_contact_form_fails_with_invalid_email(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Test User',
            'email' => 'invalid-email',
            'phone' => '0501234567',
            'message' => 'Test message',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_contact_form_fails_without_message(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '0501234567',
        ]);

        $response->assertSessionHasErrors('message');
    }

    public function test_guest_can_submit_contact_form(): void
    {
        Mail::fake();

        $response = $this->post('/contact', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '0501234567',
            'message' => 'Test message',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('contact_submissions', [
            'email' => 'test@example.com',
        ]);

        Mail::assertSent(FormSubmissionNotification::class, function (FormSubmissionNotification $mail) {
            return $mail->type === 'contact';
        });
    }
}
