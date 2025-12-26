<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\QuoteRequest;
use App\Services\ZohoCRMService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class QuoteRequestController extends Controller
{
    protected $zohoService;

    public function __construct(ZohoCRMService $zohoService)
    {
        $this->zohoService = $zohoService;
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
            'message' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,png,jpeg|max:10240', // 10MB max
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('quotes', $filename, 'public');
            $filePath = '/storage/' . $path;
        }

        QuoteRequest::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'company' => $validated['company'] ?? null,
            'service_type' => $validated['service_type'] ?? null,
            'message' => $validated['message'] ?? null,
            'file_path' => $filePath,
            'ip_address' => $request->ip(),
        ]);

        // Send to Zoho CRM
        if ($this->zohoService->isConnected()) {
            $description = "Quote Request\n";
            $description .= "Company: " . ($validated['company'] ?? 'N/A') . "\n";
            $description .= "Service: " . ($validated['service_type'] ?? 'N/A') . "\n";
            $description .= "Message: " . ($validated['message'] ?? 'N/A');

            $this->zohoService->createContact([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'message' => $description,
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
