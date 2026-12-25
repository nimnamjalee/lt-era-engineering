<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    // Public Contact Form - Save Message
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:30',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        ContactMessage::create($validated);

        return redirect('/#contact')
            ->with('success', 'Thank you! Your message has been sent successfully.');
    }

    // Admin - View Inbox
    public function index()
    {
        $messages = ContactMessage::where('is_archived', false)
            ->latest()
            ->paginate(10);

        $unreadCount = ContactMessage::where('is_read', false)
            ->where('is_archived', false)
            ->count();

        return view('admin.contact-messages.index', compact(
            'messages',
            'unreadCount'
        ));
    }

    // Admin - View Message
    public function show(ContactMessage $contactMessage)
    {
        // Do not automatically change read status here.
        // Admin can control Read / Unread using buttons.

        return view('admin.contact-messages.show', compact(
            'contactMessage'
        ));
    }

    // Admin - Mark as Read
    public function markRead(ContactMessage $contactMessage)
    {
        $contactMessage->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return back()->with('success', 'Message marked as read.');
    }

    // Admin - Mark as Unread
    public function markUnread(ContactMessage $contactMessage)
    {
        $contactMessage->update([
            'is_read' => false,
            'read_at' => null,
        ]);

        return back()->with('success', 'Message marked as unread.');
    }

    // Admin - Archive Message
    public function archive(ContactMessage $contactMessage)
    {
        $contactMessage->update([
            'is_archived' => true,
        ]);

        return redirect()
            ->route('admin.contact-messages.index')
            ->with('success', 'Message archived successfully.');
    }

    // Admin - View Archived Messages
    public function archived()
    {
        $messages = ContactMessage::where('is_archived', true)
            ->latest()
            ->paginate(10);

        return view('admin.contact-messages.archived', compact(
            'messages'
        ));
    }

    // Admin - Restore Archived Message
    public function restore(ContactMessage $contactMessage)
    {
        $contactMessage->update([
            'is_archived' => false,
        ]);

        return back()->with('success', 'Message restored to inbox.');
    }

    // Admin - Permanently Delete Message
    public function destroy(ContactMessage $contactMessage)
    {
        $contactMessage->delete();

        return back()->with('success', 'Message deleted successfully.');
    }
}
