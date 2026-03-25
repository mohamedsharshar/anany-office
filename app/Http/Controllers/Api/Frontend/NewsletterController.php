<?php

namespace App\Http\Controllers\Api\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use App\Services\FormNotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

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
