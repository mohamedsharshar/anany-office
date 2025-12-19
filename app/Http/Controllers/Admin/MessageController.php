<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use App\Models\QuoteRequest;
use App\Models\InvestmentRequest;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'all');
        $status = $request->get('status', 'all');
        $search = $request->get('search');
        $perPage = 15;

        // Get all messages
        $contacts = ContactSubmission::query();
        $quotes = QuoteRequest::query();
        $investments = InvestmentRequest::query();

        // Apply search
        if ($search) {
            $contacts->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
            $quotes->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
            $investments->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        // Apply status filter
        if ($status === 'unread') {
            $contacts->unread();
            $quotes->unread();
            $investments->unread();
        } elseif ($status === 'read') {
            $contacts->read();
            $quotes->read();
            $investments->read();
        }

        // Get messages based on type
        $messages = collect();

        if ($type === 'all' || $type === 'contact') {
            $contactMessages = $contacts->get()->map(function ($item) {
                $item->message_type = 'contact';
                return $item;
            });
            $messages = $messages->merge($contactMessages);
        }

        if ($type === 'all' || $type === 'quote') {
            $quoteMessages = $quotes->get()->map(function ($item) {
                $item->message_type = 'quote';
                return $item;
            });
            $messages = $messages->merge($quoteMessages);
        }

        if ($type === 'all' || $type === 'investment') {
            $investmentMessages = $investments->get()->map(function ($item) {
                $item->message_type = 'investment';
                return $item;
            });
            $messages = $messages->merge($investmentMessages);
        }

        // Sort by created_at desc
        $messages = $messages->sortByDesc('created_at')->values();

        // Manual pagination for collection
        $page = $request->get('page', 1);
        $total = $messages->count();
        $messages = new \Illuminate\Pagination\LengthAwarePaginator(
            $messages->forPage($page, $perPage),
            $total,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // Stats
        $stats = [
            'total' => ContactSubmission::count() + QuoteRequest::count() + InvestmentRequest::count(),
            'unread' => ContactSubmission::unread()->count() + QuoteRequest::unread()->count() + InvestmentRequest::unread()->count(),
            'contacts' => ContactSubmission::count(),
            'quotes' => QuoteRequest::count(),
            'investments' => InvestmentRequest::count(),
        ];

        return view('admin.messages.index', compact('messages', 'stats', 'type', 'status', 'search'));
    }

    public function show(Request $request, $type, $id)
    {
        $message = $this->getMessageByType($type, $id);

        // Mark as read
        if (!$message->is_read) {
            $message->update(['is_read' => true]);
        }

        return view('admin.messages.show', compact('message', 'type'));
    }

    public function toggleRead(Request $request, $type, $id)
    {
        $message = $this->getMessageByType($type, $id);
        $message->update(['is_read' => !$message->is_read]);

        return response()->json([
            'success' => true,
            'is_read' => $message->is_read,
            'message' => $message->is_read ? __('admin.marked_as_read') : __('admin.marked_as_unread')
        ]);
    }

    public function destroy(Request $request, $type, $id)
    {
        $message = $this->getMessageByType($type, $id);
        $message->delete();

        return redirect()->route('admin.messages.index')
            ->with('success', __('admin.message_deleted'));
    }

    public function markAllRead(Request $request)
    {
        ContactSubmission::unread()->update(['is_read' => true]);
        QuoteRequest::unread()->update(['is_read' => true]);
        InvestmentRequest::unread()->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'message' => __('admin.all_marked_read')
        ]);
    }

    public function deleteAll(Request $request)
    {
        $type = $request->get('type', 'all');

        if ($type === 'all' || $type === 'contact') {
            ContactSubmission::truncate();
        }

        if ($type === 'all' || $type === 'quote') {
            QuoteRequest::truncate();
        }

        if ($type === 'all' || $type === 'investment') {
            InvestmentRequest::truncate();
        }

        return redirect()->route('admin.messages.index')
            ->with('success', __('admin.all_messages_deleted'));
    }

    public function getUnreadCount()
    {
        $count = ContactSubmission::unread()->count() + QuoteRequest::unread()->count() + InvestmentRequest::unread()->count();

        return response()->json([
            'count' => $count
        ]);
    }

    public function getLatestMessages()
    {
        $contacts = ContactSubmission::unread()->latest()->take(5)->get()->map(function ($item) {
            $item->message_type = 'contact';
            return $item;
        });

        $quotes = QuoteRequest::unread()->latest()->take(5)->get()->map(function ($item) {
            $item->message_type = 'quote';
            return $item;
        });

        $investments = InvestmentRequest::unread()->latest()->take(5)->get()->map(function ($item) {
            $item->message_type = 'investment';
            return $item;
        });

        $messages = $contacts->merge($quotes)->merge($investments)
            ->sortByDesc('created_at')
            ->take(5)
            ->values();

        return response()->json([
            'messages' => $messages,
            'count' => ContactSubmission::unread()->count() + QuoteRequest::unread()->count() + InvestmentRequest::unread()->count()
        ]);
    }

    private function getMessageByType($type, $id)
    {
        return match ($type) {
            'contact' => ContactSubmission::findOrFail($id),
            'quote' => QuoteRequest::findOrFail($id),
            'investment' => InvestmentRequest::findOrFail($id),
            default => abort(404),
        };
    }
}
