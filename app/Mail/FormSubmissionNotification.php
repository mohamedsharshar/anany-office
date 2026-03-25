<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FormSubmissionNotification extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public string $type,
        public array $details,
        public ?string $replyToEmail = null,
        public ?string $replyToName = null,
    ) {
    }

    public function build(): static
    {
        $mail = $this->subject($this->details['subject_line'] ?? $this->defaultSubject())
            ->view('emails.form-submission-notification');

        if ($this->replyToEmail) {
            $mail->replyTo($this->replyToEmail, $this->replyToName);
        }

        return $mail;
    }

    protected function defaultSubject(): string
    {
        return match ($this->type) {
            'contact' => 'New Contact Form Submission',
            'quote' => 'New Quote Request',
            'investment' => 'New Investment Request',
            'newsletter' => 'New Newsletter Subscription',
            default => 'New Website Form Submission',
        };
    }
}
