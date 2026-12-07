<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\Enquiry;

class CoreLinkController extends Controller
{
    public function index(): View
    {
        return view('pages.corelink');
    }

    public function submit(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
            'website' => ['present', 'max:0'],
        ], [
            'name.required' => 'Please enter your name.',
            'email.required' => 'Please enter your work email address.',
            'email.email' => 'Please enter a valid email address.',
            'message.required' => 'Please tell us what you would like to discuss.',
            '*.max' => 'This field is too long. Please shorten it and try again.',
        ]);

        Enquiry::create([
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->toString(),
            'inquiry_type' => 'CoreLINK',
            'message' => $request->string('message')->toString(),
            'status' => 'new',
        ]);

        return back()->with('form_status', 'Thank you. Your CoreLINK inquiry has been received.');
    }
}
