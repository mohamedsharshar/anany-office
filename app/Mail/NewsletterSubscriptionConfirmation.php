<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewsletterSubscriptionConfirmation extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public string $email,
    ) {
    }

    public function build(): static
    {
        $isAr = app()->getLocale() === 'ar';

        return $this
            ->subject($isAr ? 'تم تأكيد الاشتراك في النشرة البريدية' : 'Newsletter Subscription Confirmed')
            ->view('emails.newsletter-subscription-confirmation');
    }
}
