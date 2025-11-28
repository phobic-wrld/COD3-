<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail; // 1. Import Mail Facade
use App\Mail\ContactFormSubmitted;   // 2. Import your Mailable

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Validate
        $request->validate([
            'email' => 'required|email|unique:contacts,email'
        ]);

        // Save
        $contact = Contact::create([
            'email' => $request->email
        ]);

        // 3. Send the Email
        // Replace 'admin@example.com' with the email address that should RECEIVE the notification
        Mail::to('admin@example.com')->send(new ContactFormSubmitted($contact));

        // Redirect with success message
        return back()->with('success', 'Thanks for subscribing! We will be in touch.');
    }
}