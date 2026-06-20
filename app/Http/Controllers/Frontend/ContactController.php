<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\ContactMail;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('frontend.contact.index');
    }

    public function submit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $contact = ContactMessage::create($request->only(['name', 'email', 'phone', 'subject', 'message']));

        try {
            Mail::to(config('mail.from.address'))->send(new ContactMail($request->all()));
        } catch (\Exception $e) {
            //
        }

        return redirect()->route('contact')->with('success', 'Thank you for your message. We will get back to you soon.');
    }
}
