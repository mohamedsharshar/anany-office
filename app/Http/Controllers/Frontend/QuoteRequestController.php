<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\QuoteRequest;
use App\Services\FormNotificationService;
use App\Services\ZohoCRMService;
use Illuminate\Http\Request;

class QuoteRequestController extends Controller
{
    public function __construct(
        protected ZohoCRMService $zohoService,
        protected FormNotificationService $formNotificationService,
    ) {
    }

    public function create()
    {
        return view('frontend.quote.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'company' => 'nullable|string|max:255',
            'service_type' => 'nullable|string|max:255',
            'message' => 'nullable|string|max:5000',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,png,jpeg|max:10240', // 10MB max
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('quotes', $filename, 'public');
            $filePath = '/storage/' . $path;
        }

        $quoteRequest = QuoteRequest::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'company' => $validated['company'] ?? null,
            'service_type' => $validated['service_type'] ?? null,
            'message' => $validated['message'] ?? null,
            'file_path' => $filePath,
            'status' => 'pending',
            'ip_address' => $request->ip(),
            'is_read' => false,
        ]);

        $this->formNotificationService->sendQuoteRequest($quoteRequest);

        if ($this->zohoService->isConnected()) {
            $this->zohoService->createContact([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'company' => $validated['company'] ?? null,
                'service_type' => $validated['service_type'] ?? null,
                'message' => $validated['message'] ?? null,
                'file_url' => $filePath ? url($filePath) : null,
                'source' => 'Quote Request',
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => __('contact.quote_success_message', ['default' => 'Your quote request has been sent successfully.']),
            ]);
        }

        return back()->with('success', __('contact.quote_success_message', ['default' => 'Your quote request has been sent successfully.']));
    }
}
