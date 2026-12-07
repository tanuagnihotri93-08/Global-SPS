<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\Enquiry;

class SparesController extends Controller
{
    public function index()
    {
        return view('pages.spares');
    }

    public function submit(Request $request): RedirectResponse
    {
        $request->validate([
            'material' => ['nullable', 'in:CRGO,CRNO,Other'],
            'machine_type' => ['nullable', 'in:Mitre Core,Rectangular,Toroidal,Wound Core,Amorphous,Other'],
            'monthly_target_tons' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'machine_timeline' => ['nullable', 'in:Immediate,3 Months,6 Months,Other'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'company_address' => ['nullable', 'string', 'max:500'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32'],
            'inquiry_details' => ['nullable', 'string', 'max:2000'],
            'website' => ['present', 'max:0'],
        ], [
            'first_name.required' => 'Please enter your first name.',
            'last_name.required' => 'Please enter your last name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'monthly_target_tons.numeric' => 'Enter the monthly target as a number.',
            'monthly_target_tons.min' => 'Monthly production cannot be negative.',
            'inquiry_details.max' => 'Inquiry details must be 2,000 characters or fewer.',
            '*.max' => 'This field is too long. Please shorten it and try again.',
            '*.in' => 'Please select one of the available options.',
        ]);

        Enquiry::create([
            'name' => $request->string('first_name')->toString().' '.$request->string('last_name')->toString(),
            'email' => $request->string('email')->toString(),
            'phone' => $request->input('phone'),
            'company' => $request->input('company_name'),
            'inquiry_type' => 'Accessories',
            'message' => $request->input('inquiry_details'),
            'status' => 'new',
            'details' => $request->only(['material', 'machine_type', 'monthly_target_tons', 'machine_timeline', 'company_address']),
        ]);

        return back()->with('form_status', 'Thank you. Your equipment inquiry has been received.');
    }
}
