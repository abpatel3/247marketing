@extends('layouts.admin')

@section('title', 'Promotional Popup - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h1 class="text-[22px] font-bold text-brand-navy">Promotional Popup</h1>
            <p class="text-xs text-brand-navy-muted mt-0.5">
                Upload a promotional image. When a visitor clicks it, a Name / Phone / Message form opens; if closed without submitting, it reappears after 3 minutes (cached for 1 day).
            </p>
        </div>
        <span class="inline-flex items-center gap-2 rounded-full px-3.5 py-1 text-xs font-bold {{ $popup->is_active && $popup->image_path ? 'bg-[#e9f8ef] text-brand-dark-green' : 'bg-gray-100 text-gray-600' }}">
            <span class="h-2 w-2 rounded-full {{ $popup->is_active && $popup->image_path ? 'bg-brand-dark-green' : 'bg-gray-400' }}"></span>
            {{ $popup->is_active && $popup->image_path ? 'Currently LIVE on site' : 'Currently OFF' }}
        </span>
    </div>

    <form
        method="POST"
        action="{{ route('admin.promo-popup.update') }}"
        enctype="multipart/form-data"
        class="max-w-3xl rounded-2xl border border-brand-border bg-white p-6 shadow-[0_2px_12px_rgba(0,59,82,0.03)] space-y-5"
    >
        @csrf
        @method('PUT')

        {{-- Master ON/OFF Toggle --}}
        <div class="flex items-center justify-between rounded-xl border border-brand-border bg-[#f6fbf9] px-4 py-3.5">
            <div>
                <p class="text-sm font-bold text-brand-navy">Enable Promotional Popup</p>
                <p class="text-xs text-brand-navy-muted">Turn this ON after uploading an image to show the popup on the website.</p>
            </div>
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $popup->is_active) ? 'checked' : '' }} class="sr-only peer">
                <div class="w-12 h-6.5 bg-gray-300 peer-focus:outline-none rounded-full peer peer-checked:bg-brand-dark-green after:content-[''] after:absolute after:top-0.75 after:left-0.75 after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-5.5"></div>
            </label>
        </div>

        {{-- Promotional Image Upload --}}
        <div>
            <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">
                Promotional Image {{ $popup->image_path ? '(upload a new one to replace)' : '' }}
            </label>
            @if ($popup->image_url)
                <div class="mb-3">
                    <img src="{{ $popup->image_url }}" alt="Promotional Popup Preview" class="max-h-64 rounded-xl border border-brand-border object-contain bg-[#f8fafb]">
                </div>
            @endif
            <input type="file" name="image" accept="image/*" class="block w-full text-sm text-brand-navy file:mr-3 file:rounded-lg file:border-0 file:bg-[#eefaf3] file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-brand-dark-green hover:file:bg-[#d7f3e3]">
            @error('image')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Form Heading</label>
                <input type="text" name="form_title" value="{{ old('form_title', $popup->form_title) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                @error('form_title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Form Subtitle</label>
                <input type="text" name="form_subtitle" value="{{ old('form_subtitle', $popup->form_subtitle) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                @error('form_subtitle')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Thank You Heading</label>
                <input type="text" name="thank_you_title" value="{{ old('thank_you_title', $popup->thank_you_title) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                @error('thank_you_title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Thank You Message</label>
                <input type="text" name="thank_you_message" value="{{ old('thank_you_message', $popup->thank_you_message) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                @error('thank_you_message')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit" class="rounded-xl bg-brand-dark-green px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#056d39] transition-colors cursor-pointer">
                Save Popup Settings
            </button>
            <a href="{{ route('admin.inquiries.index') }}" class="text-xs font-semibold text-brand-dark-green hover:underline">
                View Submitted Leads in Inquiries &rarr;
            </a>
        </div>
    </form>
@endsection
