<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteNotificationController extends Controller
{
    public function edit(): View
    {
        $notification = SiteNotification::current();

        return view('admin.notification.edit', compact('notification'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:danger,warning,maintenance,info'],
            'badge_text' => ['required', 'string', 'max:60'],
            'message' => ['required', 'string', 'max:1000'],
            'link_text' => ['nullable', 'string', 'max:80'],
            'link_url' => ['nullable', 'string', 'max:255'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        SiteNotification::current()->update($data);

        return back()->with('status', $data['is_active']
            ? 'Site marquee notification is now ON and visible on the website.'
            : 'Site marquee notification is now OFF.');
    }
}
