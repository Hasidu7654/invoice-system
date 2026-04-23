<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('auth.contact');
    }

    public function send(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Email send කරන්න තියෙන code එක
        // Mail::to('admin@example.com')->send(new ContactMail($request->all()));

        return back()->with('success', 'Thank you for contacting us! We\'ll get back to you soon.');
    }
}
