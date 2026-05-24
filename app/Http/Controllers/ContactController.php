<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string',
            'email'   => 'required|email',
            'subject' => 'nullable|string',
            'message' => 'required|string',
        ]);

        // Store in DB
        Contact::create($request->all());

        // Send email WITHOUT SMTP (using PHP mail())
        $to = "your_email@example.com";   // <-- change to your email
        $subject = "New Contact Message: " . ($request->subject ?? 'No Subject');

        $body = "
Name: {$request->name}
Email: {$request->email}
Subject: {$request->subject}

Message:
{$request->message}
        ";

        @mail($to, $subject, $body);

        return back()->with('success', 'Your message was sent successfully!');
    }
}

