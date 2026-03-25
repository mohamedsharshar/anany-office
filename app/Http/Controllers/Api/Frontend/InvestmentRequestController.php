<?php

namespace App\Http\Controllers\Api\Frontend;

use App\Http\Controllers\Controller;
use App\Models\InvestmentRequest;
use App\Services\FormNotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class InvestmentRequestController extends Controller
{
    /**
     * Store a new investment request
     */
    public function store(Request $request, FormNotificationService $formNotificationService): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $validated['ip_address'] = $request->ip();
        $validated['is_read'] = false;

        $investmentRequest = InvestmentRequest::create($validated);

        $formNotificationService->sendInvestmentRequest($investmentRequest);

        return response()->json([
            'success' => true,
            'message' => 'تم إرسال طلب الاستثمار بنجاح، سنتواصل معك قريباً',
            'data' => [
                'id' => $investmentRequest->id,
                'created_at' => $investmentRequest->created_at
            ]
        ], 201);
    }
}
