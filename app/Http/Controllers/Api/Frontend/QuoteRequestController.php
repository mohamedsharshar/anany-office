<?php

namespace App\Http\Controllers\Api\Frontend;

use App\Http\Controllers\Controller;
use App\Models\QuoteRequest;
use App\Services\FormNotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class QuoteRequestController extends Controller
{
    /**
     * Store a new quote request
     */
    public function store(Request $request, FormNotificationService $formNotificationService): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'service_type' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
            'file' => 'nullable|file|max:10240', // 10MB max
        ]);

        if ($request->hasFile('file')) {
            $validated['file_path'] = $request->file('file')->store('quote-requests', 'public');
        }

        $validated['ip_address'] = $request->ip();
        $validated['is_read'] = false;
        $validated['status'] = 'pending';

        $quoteRequest = QuoteRequest::create($validated);

        $formNotificationService->sendQuoteRequest($quoteRequest);

        return response()->json([
            'success' => true,
            'message' => 'تم إرسال طلب عرض السعر بنجاح، سنتواصل معك قريباً',
            'data' => [
                'id' => $quoteRequest->id,
                'created_at' => $quoteRequest->created_at
            ]
        ], 201);
    }
}
