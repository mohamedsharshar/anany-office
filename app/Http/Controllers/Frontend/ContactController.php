<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use Illuminate\Http\Request;


class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function submit(Request $request)
    {
        if (!auth()->check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => __('auth.login_required', ['default' => 'Please login required first'])
                ], 401);
            }
            return redirect()->route('login')->with('error', __('auth.login_required', ['default' => 'Please login required first']));
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
            'service_interested_in' => 'nullable|string'
        ]);

        // Store locally
        ContactSubmission::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'company' => $request->company,
            'subject' => $validated['subject'] ?? null,
            'message' => $validated['message'],
            'service_interested_in' => $validated['service_interested_in'] ?? null,
            'ip_address' => $request->ip(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => __('contact.success_message')
            ]);
        }

        return back()->with('success', __('contact.success_message'));
    }


}
