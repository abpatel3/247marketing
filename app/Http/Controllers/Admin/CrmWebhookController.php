<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\CrmWebhookService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CrmWebhookController extends Controller
{
    public function edit(): View
    {
        $settings = SiteSetting::current();

        if (blank($settings->crm_webhook_body_template)) {
            $settings->crm_webhook_body_template = SiteSetting::DEFAULT_CRM_BODY_TEMPLATE;
        }

        return view('admin.crm-webhook.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'crm_webhook_enabled' => ['nullable', 'boolean'],
            'crm_webhook_url' => ['nullable', 'url', 'max:500'],
            'crm_webhook_headers' => ['nullable', 'string', 'max:2000'],
            'crm_webhook_body_template' => ['nullable', 'string', 'max:10000'],
        ]);

        if (filled($validated['crm_webhook_headers'] ?? null)) {
            $headersDecoded = json_decode($validated['crm_webhook_headers'], true);
            if (! is_array($headersDecoded)) {
                return back()
                    ->withInput()
                    ->withErrors(['crm_webhook_headers' => 'Custom headers must be valid JSON (e.g. {"Authorization": "Bearer TOKEN"}).']);
            }
        }

        if (filled($validated['crm_webhook_body_template'] ?? null)) {
            $bodyDecoded = json_decode($validated['crm_webhook_body_template'], true);
            if (! is_array($bodyDecoded)) {
                return back()
                    ->withInput()
                    ->withErrors(['crm_webhook_body_template' => 'JSON Body Template must be valid JSON.']);
            }
        }

        $settings = SiteSetting::current();
        $settings->update([
            'crm_webhook_enabled' => $request->boolean('crm_webhook_enabled'),
            'crm_webhook_url' => trim((string) ($validated['crm_webhook_url'] ?? '')) ?: null,
            'crm_webhook_headers' => trim((string) ($validated['crm_webhook_headers'] ?? '')) ?: null,
            'crm_webhook_body_template' => trim((string) ($validated['crm_webhook_body_template'] ?? '')) ?: SiteSetting::DEFAULT_CRM_BODY_TEMPLATE,
        ]);

        SiteSetting::flushCache();

        return redirect()
            ->route('admin.crm-webhook.edit')
            ->with('status', 'CRM Webhook API settings saved.');
    }

    public function test(): RedirectResponse
    {
        $settings = SiteSetting::current();
        $result = CrmWebhookService::sendTest($settings);

        return redirect()
            ->route('admin.crm-webhook.edit')
            ->with('status', $result['ok']
                ? 'Test lead sent successfully! ' . $result['summary']
                : 'Test lead failed: ' . $result['summary'])
            ->with('crm_test_result', $result);
    }
}
