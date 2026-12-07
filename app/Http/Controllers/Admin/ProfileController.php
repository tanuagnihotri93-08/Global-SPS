<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PasswordUpdateRequest;
use App\Http\Requests\Admin\ProfileUpdateRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show(): View
    {
        return view('admin.profile.index', ['user' => request()->user()]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated())->save();

        return back()->with('status', 'Profile information updated successfully.');
    }

    public function updatePassword(PasswordUpdateRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        // AuthenticateSession compares session password hashes on subsequent admin requests.
        Auth::logoutOtherDevices($validated['current_password']);
        $request->user()->forceFill(['password' => Hash::make($validated['password'])])->save();

        return back()->with('status', 'Password updated. Other admin sessions will be asked to sign in again.');
    }
}
