<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\InvestmentRequest;
use Illuminate\Http\Request;

class InvestmentRequestController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'company' => 'nullable|string|max:255',
        ]);

        InvestmentRequest::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => __('investment.request_success', ['default' => 'Your request has been received. We will contact you shortly.']),
            ]);
        }

        return back()->with('success', __('investment.request_success', ['default' => 'Your request has been received. We will contact you shortly.']));
    }
}
