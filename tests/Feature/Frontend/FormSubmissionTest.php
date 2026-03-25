<?php

namespace Tests\Feature\Frontend;

use App\Mail\FormSubmissionNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class FormSubmissionTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        config()->set('mail.forms_recipient', 'forms@example.com');
    }

    public function test_contact_form_submission_success()
    {
        Mail::fake();

        $response = $this->post(route('contact.submit'), [
            'name' => $this->faker->name,
            'email' => $this->faker->email,
            'subject' => 'Test Subject',
            'message' => 'This is a test message.',
            'phone' => '1234567890',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('contact_submissions', [
            'phone' => '1234567890',
        ]);

        Mail::assertSent(FormSubmissionNotification::class, function (FormSubmissionNotification $mail) {
            return $mail->type === 'contact' && $mail->hasTo('forms@example.com');
        });
    }

    public function test_contact_form_validation_error()
    {
        $response = $this->post(route('contact.submit'), [
            'name' => '',
            'email' => 'invalid-email',
            'message' => '',
            'phone' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'message', 'phone']);
    }

    public function test_investment_request_submission_success()
    {
        Mail::fake();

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
            'email' => 'investor@example.com',
            'message' => 'I want to invest.',
            'is_read' => false,
        ]);

        Mail::assertSent(FormSubmissionNotification::class, function (FormSubmissionNotification $mail) {
            return $mail->type === 'investment' && $mail->hasTo('forms@example.com');
        });
    }
}
