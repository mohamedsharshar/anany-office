<?php

namespace App\Http\Controllers\Api\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\NewsletterSubscriptionConfirmation;
use App\Models\Newsletter;
use App\Services\FormNotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
    /**
     * Store a new newsletter subscription
     */
    public function store(Request $request, FormNotificationService $formNotificationService): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255|unique:newsletters,email',
        ]);

        $newsletter = Newsletter::create($validated);

        $formNotificationService->sendNewsletterSubscription($newsletter);

        try {
            Mail::to($newsletter->email)->send(new NewsletterSubscriptionConfirmation(email: $newsletter->email));
        } catch (\Throwable $exception) {
            Log::error('Failed to send newsletter confirmation email.', [
                'email' => $newsletter->email,
                'message' => $exception->getMessage(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'تم الاشتراك في النشرة البريدية بنجاح',
            'data' => [
                'id' => $newsletter->id,
                'email' => $newsletter->email
            ]
        ], 201);
    }
}
