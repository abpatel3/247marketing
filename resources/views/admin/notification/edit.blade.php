@extends('layouts.admin')

@section('title', 'Site Notification Marquee - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h1 class="text-[22px] font-bold text-brand-navy">Site Notification Marquee</h1>
            <p class="text-xs text-brand-navy-muted mt-0.5">
                Show a scrolling alert banner at the top of the website during WhatsApp outages or scheduled maintenance.
            </p>
        </div>
        <span class="inline-flex items-center gap-2 rounded-full px-3.5 py-1 text-xs font-bold {{ $notification->is_active ? 'bg-[#e9f8ef] text-brand-dark-green' : 'bg-gray-100 text-gray-600' }}">
            <span class="h-2 w-2 rounded-full {{ $notification->is_active ? 'bg-brand-dark-green' : 'bg-gray-400' }}"></span>
            {{ $notification->is_active ? 'Currently LIVE on site' : 'Currently OFF' }}
        </span>
    </div>

    {{-- Quick Presets --}}
    <div class="mb-5 flex flex-wrap items-center gap-2">
        <span class="text-xs font-bold uppercase tracking-wide text-brand-navy-muted mr-1">Quick Presets:</span>
        <button type="button" onclick="applyNoticePreset('danger', 'WHATSAPP OUTAGE', 'Meta WhatsApp Business API is currently experiencing a service disruption. Message delivery may be delayed while Meta resolves the issue.')" class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100 transition-colors cursor-pointer">
            WhatsApp Down
        </button>
        <button type="button" onclick="applyNoticePreset('maintenance', 'MAINTENANCE', '247Marketing is undergoing scheduled software maintenance. Dashboard access and automations will resume shortly.')" class="rounded-lg border border-[#b7d3de] bg-[#eef5f8] px-3 py-1.5 text-xs font-semibold text-brand-navy hover:bg-[#dfedf3] transition-colors cursor-pointer">
            Software Maintenance
        </button>
        <button type="button" onclick="applyNoticePreset('warning', 'SERVICE NOTICE', 'Some WhatsApp template approvals or webhook updates are experiencing minor delays. Our team is monitoring closely.')" class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-100 transition-colors cursor-pointer">
            Service Delay
        </button>
    </div>

    <form
        method="POST"
        action="{{ route('admin.site-notification.update') }}"
        class="max-w-3xl rounded-2xl border border-brand-border bg-white p-6 shadow-[0_2px_12px_rgba(0,59,82,0.03)] space-y-5"
    >
        @csrf
        @method('PUT')

        {{-- Master ON/OFF Toggle --}}
        <div class="flex items-center justify-between rounded-xl border border-brand-border bg-[#f6fbf9] px-4 py-3.5">
            <div>
                <p class="text-sm font-bold text-brand-navy">Show Notification on Website</p>
                <p class="text-xs text-brand-navy-muted">Turn this ON to display the scrolling marquee banner across all pages.</p>
            </div>
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $notification->is_active) ? 'checked' : '' }} class="sr-only peer">
                <div class="w-12 h-6.5 bg-gray-300 peer-focus:outline-none rounded-full peer peer-checked:bg-brand-dark-green after:content-[''] after:absolute after:top-0.75 after:left-0.75 after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-5.5"></div>
            </label>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Alert Style / Color</label>
                <select id="notice-type" name="type" class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                    <option value="danger" {{ old('type', $notification->type) === 'danger' ? 'selected' : '' }}>Red — WhatsApp Down / Critical Outage</option>
                    <option value="warning" {{ old('type', $notification->type) === 'warning' ? 'selected' : '' }}>Amber — Service Warning / Delay</option>
                    <option value="maintenance" {{ old('type', $notification->type) === 'maintenance' ? 'selected' : '' }}>Navy — Scheduled Maintenance</option>
                    <option value="info" {{ old('type', $notification->type) === 'info' ? 'selected' : '' }}>Green — General Announcement</option>
                </select>
                @error('type')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Badge Label</label>
                <input id="notice-badge" type="text" name="badge_text" value="{{ old('badge_text', $notification->badge_text) }}" required placeholder="e.g. WHATSAPP OUTAGE" class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                @error('badge_text')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Marquee Message</label>
            <textarea id="notice-message" name="message" rows="3" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">{{ old('message', $notification->message) }}</textarea>
            @error('message')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Optional Link Text</label>
                <input type="text" name="link_text" value="{{ old('link_text', $notification->link_text) }}" placeholder="e.g. Contact Support" class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Optional Link URL</label>
                <input type="text" name="link_url" value="{{ old('link_url', $notification->link_url) }}" placeholder="e.g. /contact" class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
            </div>
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit" class="rounded-xl bg-brand-dark-green px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#056d39] transition-colors cursor-pointer">
                Save Notification Settings
            </button>
        </div>
    </form>

    <script>
        function applyNoticePreset(type, badge, message) {
            document.getElementById('notice-type').value = type;
            document.getElementById('notice-badge').value = badge;
            document.getElementById('notice-message').value = message;
        }
    </script>
@endsection
