<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        $settings = SiteSetting::current();

        return view('admin.general-settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'login_url' => ['required', 'string', 'max:255'],
            'register_url' => ['required', 'string', 'max:255'],
            'book_demo_url' => ['required', 'string', 'max:255'],
            'start_trial_url' => ['required', 'string', 'max:255'],
            'support_email' => ['required', 'email', 'max:255'],
            'general_email' => ['required', 'email', 'max:255'],
            'phone_number' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:500'],
            'google_play_url' => ['nullable', 'string', 'max:255'],
            'facebook_url' => ['nullable', 'string', 'max:255'],
            'youtube_url' => ['nullable', 'string', 'max:255'],
            'instagram_url' => ['nullable', 'string', 'max:255'],
        ]);

        SiteSetting::current()->update($data);
        SiteSetting::flushCache();

        return back()->with('status', 'General details updated successfully.');
    }
}
