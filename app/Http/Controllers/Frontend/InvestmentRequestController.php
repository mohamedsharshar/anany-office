<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\InvestmentRequest;
use App\Services\FormNotificationService;
use Illuminate\Http\Request;

class InvestmentRequestController extends Controller
{
    public function __construct(protected FormNotificationService $formNotificationService)
    {
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'company' => 'nullable|string|max:255',
            'message' => 'nullable|string|max:5000',
        ]);

        $investmentRequest = InvestmentRequest::create([
            ...$validated,
            'ip_address' => $request->ip(),
            'is_read' => false,
        ]);

        $this->formNotificationService->sendInvestmentRequest($investmentRequest);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => __('investment.request_success', ['default' => 'Your request has been received. We will contact you shortly.']),
            ]);
        }

        return back()->with('success', __('investment.request_success', ['default' => 'Your request has been received. We will contact you shortly.']));
    }
}
