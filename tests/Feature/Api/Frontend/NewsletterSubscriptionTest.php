<?php

namespace Tests\Feature\Api\Frontend;

use App\Mail\FormSubmissionNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NewsletterSubscriptionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config()->set('mail.forms_recipient', 'forms@example.com');
    }

    public function test_newsletter_subscription_is_stored_and_notified(): void
    {
        Mail::fake();

        $response = $this->postJson('/api/frontend/newsletter', [
            'email' => 'newsletter@example.com',
        ]);

        $response->assertCreated()
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseHas('newsletters', [
            'email' => 'newsletter@example.com',
        ]);

        Mail::assertSent(FormSubmissionNotification::class, function (FormSubmissionNotification $mail) {
            return $mail->type === 'newsletter' && $mail->hasTo('forms@example.com');
        });
    }
}
