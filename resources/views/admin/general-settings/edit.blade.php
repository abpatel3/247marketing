@extends('layouts.admin')

@section('title', 'General Details - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h1 class="text-[22px] font-bold text-brand-navy">General Details</h1>
            <p class="text-xs text-brand-navy-muted mt-0.5">
                Manage header Login/Register links, Book a Demo &amp; Start Free Trial links, and your public contact email, phone number, and address.
            </p>
        </div>
    </div>

    <form
        method="POST"
        action="{{ route('admin.general-settings.update') }}"
        class="max-w-3xl rounded-2xl border border-brand-border bg-white p-6 shadow-[0_2px_12px_rgba(0,59,82,0.03)] space-y-6"
    >
        @csrf
        @method('PUT')

        {{-- Header & CTA Links --}}
        <div>
            <h2 class="text-sm font-bold text-brand-navy mb-3 pb-2 border-b border-brand-border">Header &amp; Action Links</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Header Login Link</label>
                    <input type="text" name="login_url" value="{{ old('login_url', $settings->login_url) }}" required placeholder="https://app.24x7marketing.in/login" class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                    @error('login_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Header Register Link</label>
                    <input type="text" name="register_url" value="{{ old('register_url', $settings->register_url) }}" required placeholder="https://app.24x7marketing.in/register" class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                    @error('register_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Start Free Trial Link</label>
                    <input type="text" name="start_trial_url" value="{{ old('start_trial_url', $settings->start_trial_url) }}" required placeholder="/contact or https://..." class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                    @error('start_trial_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Book a Demo Link</label>
                    <input type="text" name="book_demo_url" value="{{ old('book_demo_url', $settings->book_demo_url) }}" required placeholder="/contact or https://..." class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                    @error('book_demo_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        {{-- Contact Info --}}
        <div>
            <h2 class="text-sm font-bold text-brand-navy mb-3 pb-2 border-b border-brand-border">Contact Details</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Support Email</label>
                    <input type="email" name="support_email" value="{{ old('support_email', $settings->support_email) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                    @error('support_email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">General / Legal Email</label>
                    <input type="email" name="general_email" value="{{ old('general_email', $settings->general_email) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                    @error('general_email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Phone Number</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number', $settings->phone_number) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                    @error('phone_number')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-4">
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Office Address</label>
                <textarea name="address" rows="2" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">{{ old('address', $settings->address) }}</textarea>
                @error('address')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Social Media & App Links --}}
        <div>
            <h2 class="text-sm font-bold text-brand-navy mb-3 pb-2 border-b border-brand-border">Social Media &amp; App Links</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Facebook URL</label>
                    <input type="text" name="facebook_url" value="{{ old('facebook_url', $settings->facebook_url) }}" placeholder="https://facebook.com/..." class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                    @error('facebook_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">YouTube URL</label>
                    <input type="text" name="youtube_url" value="{{ old('youtube_url', $settings->youtube_url) }}" placeholder="https://youtube.com/..." class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                    @error('youtube_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Instagram URL</label>
                    <input type="text" name="instagram_url" value="{{ old('instagram_url', $settings->instagram_url) }}" placeholder="https://instagram.com/..." class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                    @error('instagram_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Google Play Store URL</label>
                    <input type="text" name="google_play_url" value="{{ old('google_play_url', $settings->google_play_url) }}" placeholder="https://play.google.com/..." class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                    @error('google_play_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="pt-2">
            <button type="submit" class="rounded-xl bg-brand-dark-green px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#056d39] transition-colors cursor-pointer">
                Save General Details
            </button>
        </div>
    </form>
@endsection
