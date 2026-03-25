<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use App\Services\FormNotificationService;
use App\Services\ZohoCRMService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function __construct(
        protected ZohoCRMService $zohoService,
        protected FormNotificationService $formNotificationService,
    ) {
    }

    public function index()
    {
        return view('contact');
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
            'service_interested_in' => 'nullable|string|max:255',
        ]);

        $submission = ContactSubmission::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'subject' => $validated['subject'] ?? null,
            'message' => $validated['message'],
            'service_interested_in' => $validated['service_interested_in'] ?? null,
            'ip_address' => $request->ip(),
            'is_read' => false,
        ]);

        $this->formNotificationService->sendContactSubmission($submission);

        if ($this->zohoService->isConnected()) {
            $this->zohoService->createContact([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'subject' => $validated['subject'] ?? null,
                'message' => $validated['message'],
                'service_type' => $validated['service_interested_in'] ?? null,
                'source' => 'Contact Form',
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => __('contact.success_message')
            ]);
        }

        return back()->with('success', __('contact.success_message'));
    }
}
