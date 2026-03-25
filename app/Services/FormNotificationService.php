<?php

namespace App\Services;

use App\Mail\FormSubmissionNotification;
use App\Models\ContactSubmission;
use App\Models\InvestmentRequest;
use App\Models\Newsletter;
use App\Models\QuoteRequest;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Throwable;

class FormNotificationService
{
    public function sendContactSubmission(ContactSubmission $submission): void
    {
        $this->send(
            type: 'contact',
            details: [
                'heading' => 'New contact form submission',
                'subject_line' => 'New Contact Form Submission - ' . $submission->name,
                'fields' => [
                    'Name' => $submission->name,
                    'Email' => $submission->email,
                    'Phone' => $submission->phone,
                    'Subject' => $submission->subject ?: 'N/A',
                    'Service' => $submission->service_interested_in ?: 'N/A',
                    'IP Address' => $submission->ip_address ?: 'N/A',
                    'Submitted At' => optional($submission->created_at)->format('Y-m-d H:i:s') ?: now()->format('Y-m-d H:i:s'),
                ],
                'message' => $submission->message,
            ],
            replyToEmail: $submission->email,
            replyToName: $submission->name,
        );
    }

    public function sendQuoteRequest(QuoteRequest $submission): void
    {
        $this->send(
            type: 'quote',
            details: [
                'heading' => 'New quote request',
                'subject_line' => 'New Quote Request - ' . $submission->name,
                'fields' => [
                    'Name' => $submission->name,
                    'Email' => $submission->email,
                    'Phone' => $submission->phone,
                    'Company' => $submission->company ?: 'N/A',
                    'Service Type' => $submission->service_type ?: 'N/A',
                    'Status' => $submission->status ?: 'pending',
                    'IP Address' => $submission->ip_address ?: 'N/A',
                    'Submitted At' => optional($submission->created_at)->format('Y-m-d H:i:s') ?: now()->format('Y-m-d H:i:s'),
                ],
                'message' => $submission->message,
                'file_url' => $this->resolveFileUrl($submission->file_path),
            ],
            replyToEmail: $submission->email,
            replyToName: $submission->name,
        );
    }

    public function sendInvestmentRequest(InvestmentRequest $submission): void
    {
        $this->send(
            type: 'investment',
            details: [
                'heading' => 'New investment request',
                'subject_line' => 'New Investment Request - ' . $submission->name,
                'fields' => [
                    'Name' => $submission->name,
                    'Email' => $submission->email,
                    'Phone' => $submission->phone,
                    'Company' => $submission->company ?: 'N/A',
                    'IP Address' => $submission->ip_address ?: 'N/A',
                    'Submitted At' => optional($submission->created_at)->format('Y-m-d H:i:s') ?: now()->format('Y-m-d H:i:s'),
                ],
                'message' => $submission->message,
            ],
            replyToEmail: $submission->email,
            replyToName: $submission->name,
        );
    }

    public function sendNewsletterSubscription(Newsletter $newsletter): void
    {
        $this->send(
            type: 'newsletter',
            details: [
                'heading' => 'New newsletter subscription',
                'subject_line' => 'New Newsletter Subscription - ' . $newsletter->email,
                'fields' => [
                    'Email' => $newsletter->email,
                    'Submitted At' => optional($newsletter->created_at)->format('Y-m-d H:i:s') ?: now()->format('Y-m-d H:i:s'),
                ],
            ],
            replyToEmail: $newsletter->email,
        );
    }

    protected function send(string $type, array $details, ?string $replyToEmail = null, ?string $replyToName = null): void
    {
        $recipient = $this->resolveRecipient();

        if (blank($recipient)) {
            Log::warning('Form notification recipient is not configured.', ['type' => $type]);

            return;
        }

        try {
            Mail::to($recipient)->send(new FormSubmissionNotification(
                type: $type,
                details: $details,
                replyToEmail: $replyToEmail,
                replyToName: $replyToName,
            ));
        } catch (Throwable $exception) {
            Log::error('Failed to send form notification email.', [
                'type' => $type,
                'recipient' => $recipient,
                'error' => $exception->getMessage(),
            ]);
        }
    }

    protected function resolveRecipient(): ?string
    {
        $configuredRecipient = config('mail.forms_recipient');

        if (filled($configuredRecipient)) {
            return $configuredRecipient;
        }

        if (Schema::hasTable('settings')) {
            $siteEmail = Setting::getValue('site_email');

            if (filled($siteEmail)) {
                return $siteEmail;
            }
        }

        return config('mail.from.address');
    }

    protected function resolveFileUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, '/storage/')) {
            return url($path);
        }

        return url('/storage/' . ltrim($path, '/'));
    }
}
