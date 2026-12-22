@extends('layouts.admin')

@section('title', 'CRM Webhook API - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h1 class="text-[22px] font-bold text-brand-navy">CRM Webhook API</h1>
            <p class="text-xs text-brand-navy-muted mt-0.5">
                Automatically push every Contact Form &amp; Promo Popup inquiry to your external CRM API endpoint using a custom JSON Body template.
            </p>
        </div>
        @if ($settings->crm_webhook_enabled && filled($settings->crm_webhook_url))
            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#e9f8ef] px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-brand-dark-green border border-brand-green/40">
                <span class="h-1.5 w-1.5 rounded-full bg-brand-dark-green"></span>
                Auto-Sync Active
            </span>
        @else
            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#f2f5f6] px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-brand-navy-muted border border-brand-border">
                Disabled
            </span>
        @endif
    </div>

    @if (session('crm_test_result'))
        @php $tr = session('crm_test_result'); @endphp
        <div class="mb-5 max-w-4xl rounded-xl border px-4 py-3 text-[13px] {{ $tr['ok'] ? 'border-brand-green/50 bg-[#eefaf3] text-brand-navy' : 'border-red-200 bg-red-50 text-red-700' }}">
            <p class="font-bold">{{ $tr['ok'] ? 'Test Lead Sent Successfully' : 'Test Lead Failed' }}</p>
            <p class="mt-0.5 font-mono text-[12px] break-all">{{ $tr['summary'] }}</p>
        </div>
    @endif

    <div class="max-w-4xl space-y-5">
        <form
            method="POST"
            action="{{ route('admin.crm-webhook.update') }}"
            class="rounded-2xl border border-brand-border bg-white p-6 shadow-[0_2px_12px_rgba(0,59,82,0.03)] space-y-6"
        >
            @csrf
            @method('PUT')

            {{-- Enable Toggle --}}
            <label class="flex items-center justify-between gap-4 rounded-xl border border-brand-border bg-[#f8fbf9] px-4 py-3.5 cursor-pointer">
                <div>
                    <p class="text-[13.5px] font-bold text-brand-navy">Enable Auto Inquiry Sync</p>
                    <p class="text-[12px] text-brand-navy-muted mt-0.5">
                        When ON, every new lead is saved locally first and then automatically sent to the Endpoint URL below.
                    </p>
                </div>
                <input
                    type="checkbox"
                    name="crm_webhook_enabled"
                    value="1"
                    {{ old('crm_webhook_enabled', $settings->crm_webhook_enabled) ? 'checked' : '' }}
                    class="h-5 w-5 shrink-0 rounded accent-brand-dark-green cursor-pointer"
                >
            </label>

            {{-- Endpoint URL --}}
            <div>
                <label for="crm_webhook_url" class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-2">
                    Endpoint URL
                </label>
                <div class="flex items-center overflow-hidden rounded-xl border border-brand-border bg-[#f8fafb] focus-within:border-brand-dark-green focus-within:bg-white transition-colors">
                    <span class="shrink-0 bg-brand-dark-green px-3 py-2.5 text-[11px] font-bold uppercase tracking-wider text-white">
                        POST
                    </span>
                    <input
                        id="crm_webhook_url"
                        type="url"
                        name="crm_webhook_url"
                        value="{{ old('crm_webhook_url', $settings->crm_webhook_url) }}"
                        placeholder="https://crm.247marketing.in/api/v1/forms/xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx/submit"
                        class="w-full min-w-0 bg-transparent px-3.5 py-2.5 font-mono text-[13px] text-brand-navy placeholder:text-brand-navy-muted/60 focus:outline-none"
                    >
                </div>
                @error('crm_webhook_url')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- JSON Body Template --}}
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                    <label for="crm_webhook_body_template" class="block text-xs font-bold uppercase tracking-wide text-brand-navy">
                        JSON Body Template
                    </label>
                    <span class="text-[11px] font-medium text-brand-navy-muted">Click a placeholder below to insert/copy</span>
                </div>

                <textarea
                    id="crm_webhook_body_template"
                    name="crm_webhook_body_template"
                    rows="11"
                    spellcheck="false"
                    class="w-full rounded-xl border border-[#1d2d3d] bg-[#0f172a] p-4 font-mono text-[13px] leading-relaxed text-[#e2e8f0] focus:border-brand-green focus:outline-none"
                >{{ old('crm_webhook_body_template', $settings->crm_webhook_body_template) }}</textarea>
                @error('crm_webhook_body_template')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror

                <div class="mt-3 flex flex-wrap gap-1.5">
                    @foreach (['@{{name}}', '@{{phone}}', '@{{email}}', '@{{message}}', '@{{topic}}', '@{{company_name}}', '@{{ip_address}}', '@{{source}}'] as $tag)
                        @php $cleanTag = ltrim($tag, '@'); @endphp
                        <button
                            type="button"
                            onclick="navigator.clipboard?.writeText('{{ $cleanTag }}'); this.classList.add('bg-brand-dark-green','text-white'); setTimeout(() => this.classList.remove('bg-brand-dark-green','text-white'), 700);"
                            title="Copy {{ $cleanTag }}"
                            class="rounded-md border border-brand-border bg-[#f4fbf7] px-2.5 py-1 font-mono text-[11.5px] font-semibold text-brand-dark-green hover:bg-brand-mint transition-colors cursor-pointer"
                        >
                            {{ $cleanTag }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Optional Custom Headers --}}
            <div>
                <label for="crm_webhook_headers" class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-2">
                    Custom Headers (Optional JSON)
                </label>
                <textarea
                    id="crm_webhook_headers"
                    name="crm_webhook_headers"
                    rows="3"
                    spellcheck="false"
                    placeholder='{"Authorization": "Bearer YOUR_API_KEY"}'
                    class="w-full rounded-xl border border-brand-border bg-[#f8fafb] px-3.5 py-2.5 font-mono text-[12.5px] text-brand-navy focus:border-brand-dark-green focus:bg-white focus:outline-none"
                >{{ old('crm_webhook_headers', $settings->crm_webhook_headers) }}</textarea>
                @error('crm_webhook_headers')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-brand-border">
                <button
                    type="submit"
                    class="rounded-xl bg-brand-dark-green px-6 py-2.5 text-[13.5px] font-semibold text-white hover:bg-[#056d39] shadow-xs transition-colors cursor-pointer"
                >
                    Save API Settings
                </button>
                <span class="text-[12px] text-brand-navy-muted">
                    Timeout: 8s &middot; Local inquiry is always saved even if CRM fails.
                </span>
            </div>
        </form>

        {{-- Send Test Lead Card --}}
        <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-brand-border bg-white p-5 shadow-[0_2px_12px_rgba(0,59,82,0.03)]">
            <div>
                <h2 class="text-[14px] font-bold text-brand-navy">Test Webhook Connection</h2>
                <p class="text-[12px] text-brand-navy-muted mt-0.5">
                    Sends a sample test lead using your <strong>saved</strong> Endpoint URL and JSON Body template.
                </p>
            </div>
            <form method="POST" action="{{ route('admin.crm-webhook.test') }}">
                @csrf
                <button
                    type="submit"
                    class="rounded-xl border border-brand-dark-green bg-[#eefaf3] px-5 py-2 text-[13px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors cursor-pointer"
                >
                    Send Test Lead &rarr;
                </button>
            </form>
        </div>
    </div>
@endsection
