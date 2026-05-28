<?php

namespace App\Http\Controllers;

use App\Models\ContactInquiry;
use App\Models\Service;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $services = Service::active()->pluck('title', 'id');
        return view('contact', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'phone'   => 'nullable|string|max:20',
            'service' => 'nullable|string|max:100',
            'message' => 'required|string|min:10|max:2000',
        ]);

        ContactInquiry::create($validated);

        return back()->with('success', 'Thank you! Your message has been sent. I\'ll get back to you within 24 hours.');
    }
}
