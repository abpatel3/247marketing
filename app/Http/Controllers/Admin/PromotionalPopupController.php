<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromotionalPopup;
use App\Support\AssetUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PromotionalPopupController extends Controller
{
    public function edit(): View
    {
        $popup = PromotionalPopup::current();

        return view('admin.promo-popup.edit', compact('popup'));
    }

    public function update(Request $request): RedirectResponse
    {
        $popup = PromotionalPopup::current();

        $data = $request->validate([
            'form_title' => ['required', 'string', 'max:255'],
            'form_subtitle' => ['required', 'string', 'max:255'],
            'thank_you_title' => ['required', 'string', 'max:255'],
            'thank_you_message' => ['required', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($request->hasFile('image')) {
            $oldPath = $popup->image_path;
            $data['image_path'] = AssetUpload::save($request->file('image'), 'popups');
            AssetUpload::delete($oldPath);
        }

        $data['is_active'] = $request->boolean('is_active');
        $popup->update($data);

        return back()->with('status', $data['is_active']
            ? 'Promotional popup is now ON and active on the website.'
            : 'Promotional popup settings saved (currently OFF).');
    }
}
