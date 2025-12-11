<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use Illuminate\Http\Request;

class ContactSubmissionController extends Controller
{
    public function index()
    {
        return ContactSubmission::latest()->paginate(20);
    }

    public function show($id)
    {
        $submission = ContactSubmission::findOrFail($id);
        if (!$submission->is_read) {
            $submission->update(['is_read' => true]);
        }
        return $submission;
    }

    public function markRead($id)
    {
        $submission = ContactSubmission::findOrFail($id);
        $submission->update(['is_read' => true]);
        return response()->json($submission);
    }

    public function respond(Request $request, $id)
    {
        $request->validate([
            'response_message' => 'required|string',
        ]);

        $submission = ContactSubmission::findOrFail($id);

        $submission->update([
            'response_message' => $request->response_message,
            'responded_at' => now(),
        ]);

        // TODO: Send Email Notification to $submission->email

        return response()->json(['message' => 'Response recorded', 'data' => $submission]);
    }
}
