<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Http\Requests\ContactSubmitRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('pages.contact');
    }

    public function submit(ContactSubmitRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Enquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'company' => $validated['company'],
            'inquiry_type' => 'Contact',
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        return back()->with('form_status', 'Thank you. Your inquiry has been sent to Global SPS.');
    }
}