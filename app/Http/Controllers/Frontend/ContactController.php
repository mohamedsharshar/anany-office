<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use Illuminate\Http\Request;
use App\Services\ZohoCrmService;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

   public function submit(Request $request, ZohoCrmService $zoho)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'email' => 'required|email|max:255',
        'subject' => 'nullable|string|max:255',
        'message' => 'required|string',
        'service_interested_in' => 'nullable|string'
    ]);

    $submission = ContactSubmission::create([
        'name' => $validated['name'],
        'phone' => $validated['phone'],
        'email' => $validated['email'],
        'subject' => $validated['subject'] ?? null,
        'message' => $validated['message'],
        'service_interested_in' => $validated['service_interested_in'] ?? null,
        'ip_address' => $request->ip(),
    ]);

    try {
        $zoho->createLead([
            'name'    => $submission->name,
            'email'   => $submission->email,
            'phone'   => $submission->phone,
            'subject' => $submission->subject,
            'message' => $submission->message,
            'service_interested_in' => $submission->service_interested_in,
        ]);
    } catch (\Throwable $e) {
        \Log::error('Zoho CRM Error', [
            'error' => $e->getMessage(),
            'contact_id' => $submission->id,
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
