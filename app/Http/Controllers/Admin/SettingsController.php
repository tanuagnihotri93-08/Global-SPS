<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingsUpdateRequest;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SettingsController extends Controller
{
    private const KEYS = [
        'company_name', 'company_logo', 'contact_email', 'phone', 'address',
        'meta_title', 'meta_description', 'facebook_url', 'linkedin_url', 'youtube_url',
    ];

    public function edit(): View
    {
        $settings = Setting::query()->whereIn('key', self::KEYS)->pluck('value', 'key');

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(SettingsUpdateRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $logo = $data['logo'] ?? null;
        unset($data['logo']);
        $oldLogo = Setting::valueFor('company_logo');

        foreach ($data as $key => $value) {
            Setting::put($key, $value);
        }

        if ($logo) {
            $logoPath = $logo->store('settings', 'public');
            if (! $logoPath) {
                return back()->withInput()->withErrors(['logo' => 'The logo could not be stored. Please try again.']);
            }
            Setting::put('company_logo', $logoPath);
            if ($oldLogo && $oldLogo !== $logoPath) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($oldLogo);
            }
        }

        return back()->with('status', 'Application settings saved successfully.');
    }
}
