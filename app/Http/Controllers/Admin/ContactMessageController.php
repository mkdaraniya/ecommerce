<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function index()
    {
        $messages = ContactMessage::latest()
            ->when(request('status') === 'unread', fn($q) => $q->unread())
            ->paginate(config('marketplace.pagination.admin_per_page'));

        return view('admin.contacts.index', compact('messages'));
    }

    public function show($id)
    {
        $message = ContactMessage::findOrFail($id);
        if (!$message->is_read) {
            $message->update(['is_read' => true]);
        }
        return view('admin.contacts.show', compact('message'));
    }

    public function reply(Request $request, $id)
    {
        $message = ContactMessage::findOrFail($id);

        $request->validate(['reply_message' => 'required|string|max:5000']);

        $message->update([
            'is_replied' => true,
            'replied_at' => now(),
            'replied_by' => auth()->id(),
            'reply_message' => $request->reply_message,
        ]);

        return back()->with('success', 'Reply sent successfully');
    }
}
