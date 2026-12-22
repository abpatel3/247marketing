<?php

namespace App\Services;

use App\Models\ContactInquiry;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class CrmWebhookService
{
    /**
     * Send a ContactInquiry to the configured CRM Webhook API.
     * Never throws — records sync status & response on the inquiry safely.
     */
    public static function send(ContactInquiry $inquiry, string $source = 'Website Form'): void
    {
        $settings = SiteSetting::current();

        if (! $settings->crm_webhook_enabled || blank($settings->crm_webhook_url)) {
            $inquiry->update([
                'crm_status' => 'skipped',
                'crm_response' => 'CRM Webhook is disabled or URL not configured.',
            ]);

            return;
        }

        $placeholders = [
            '{{name}}' => (string) $inquiry->name,
            '{{phone}}' => (string) $inquiry->phone,
            '{{email}}' => (string) ($inquiry->email ?? ''),
            '{{message}}' => (string) ($inquiry->message ?? ''),
            '{{comments}}' => (string) ($inquiry->message ?? ''),
            '{{topic}}' => (string) ($inquiry->topic ?: 'WhatsApp'),
            '{{company_name}}' => '',
            '{{ip_address}}' => (string) ($inquiry->ip_address ?? ''),
            '{{source}}' => $source,
        ];

        $result = static::dispatch($settings, $placeholders);

        $inquiry->update([
            'crm_status' => $result['ok'] ? 'sent' : 'failed',
            'crm_response' => Str::limit($result['summary'], 500),
        ]);
    }

    /**
     * Send a sample test lead using the saved settings.
     *
     * @return array{ok: bool, status: int|null, summary: string}
     */
    public static function sendTest(SiteSetting $settings): array
    {
        if (blank($settings->crm_webhook_url)) {
            return [
                'ok' => false,
                'status' => null,
                'summary' => 'Please enter and save an Endpoint URL first.',
            ];
        }

        $placeholders = [
            '{{name}}' => 'Test Name',
            '{{phone}}' => '9876543210',
            '{{email}}' => 'test@24x7marketing.in',
            '{{message}}' => 'Test inquiry from 247Marketing Admin CRM Webhook.',
            '{{comments}}' => 'Test inquiry from 247Marketing Admin CRM Webhook.',
            '{{topic}}' => 'WhatsApp',
            '{{company_name}}' => 'Test Company Name',
            '{{ip_address}}' => request()->ip() ?? '127.0.0.1',
            '{{source}}' => 'Admin Test',
        ];

        return static::dispatch($settings, $placeholders);
    }

    /**
     * @param  array<string, string>  $placeholders
     * @return array{ok: bool, status: int|null, summary: string}
     */
    protected static function dispatch(SiteSetting $settings, array $placeholders): array
    {
        $template = trim((string) ($settings->crm_webhook_body_template ?: SiteSetting::DEFAULT_CRM_BODY_TEMPLATE));
        $decoded = json_decode($template, true);

        if (! is_array($decoded)) {
            return [
                'ok' => false,
                'status' => null,
                'summary' => 'Invalid JSON Body Template. Please fix JSON syntax.',
            ];
        }

        $payload = static::replaceRecursive($decoded, $placeholders);

        $headers = [];
        $rawHeaders = trim((string) ($settings->crm_webhook_headers ?? ''));
        if ($rawHeaders !== '') {
            $parsedHeaders = json_decode($rawHeaders, true);
            if (is_array($parsedHeaders)) {
                foreach ($parsedHeaders as $k => $v) {
                    if (is_string($k) && is_scalar($v)) {
                        $headers[$k] = (string) $v;
                    }
                }
            }
        }

        try {
            $request = Http::timeout(8)->acceptJson()->asJson();
            if (app()->isLocal()) {
                $request = $request->withoutVerifying();
            }
            if ($headers !== []) {
                $request = $request->withHeaders($headers);
            }

            $response = $request->post(trim((string) $settings->crm_webhook_url), $payload);

            if ($response->successful()) {
                return [
                    'ok' => true,
                    'status' => $response->status(),
                    'summary' => "HTTP {$response->status()} — " . Str::limit(trim($response->body()) ?: 'OK', 300),
                ];
            }

            Log::warning('CRM webhook returned non-2xx status', [
                'url' => $settings->crm_webhook_url,
                'status' => $response->status(),
                'body' => Str::limit($response->body(), 500),
            ]);

            return [
                'ok' => false,
                'status' => $response->status(),
                'summary' => "HTTP {$response->status()} — " . Str::limit(trim($response->body()) ?: 'Request rejected', 300),
            ];
        } catch (Throwable $e) {
            Log::warning('CRM webhook request failed', [
                'url' => $settings->crm_webhook_url,
                'error' => $e->getMessage(),
            ]);

            return [
                'ok' => false,
                'status' => null,
                'summary' => 'Connection error: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Recursively replace placeholder strings inside a decoded JSON array.
     *
     * @param  array<mixed>  $data
     * @param  array<string, string>  $placeholders
     * @return array<mixed>
     */
    protected static function replaceRecursive(array $data, array $placeholders): array
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = static::replaceRecursive($value, $placeholders);
            } elseif (is_string($value)) {
                $data[$key] = strtr($value, $placeholders);
            }
        }

        return $data;
    }
}
