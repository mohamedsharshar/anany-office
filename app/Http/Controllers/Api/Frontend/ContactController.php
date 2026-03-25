<?php

namespace App\Http\Controllers\Api\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use App\Services\FormNotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    /**
     * Store a new contact submission
     */
    public function store(Request $request, FormNotificationService $formNotificationService): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
            'service_interested_in' => 'nullable|string|max:255',
        ]);

        $validated['ip_address'] = $request->ip();
        $validated['is_read'] = false;

        $submission = ContactSubmission::create($validated);

        $formNotificationService->sendContactSubmission($submission);

        return response()->json([
            'success' => true,
            'message' => 'تم إرسال رسالتك بنجاح، سنتواصل معك قريباً',
            'data' => [
                'id' => $submission->id,
                'created_at' => $submission->created_at
            ]
        ], 201);
    }
}
