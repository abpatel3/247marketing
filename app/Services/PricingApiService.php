<?php

namespace App\Services;

use App\Models\MetaConversationRate;
use App\Models\PricingPlan;
use App\Models\SiteSetting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class PricingApiService
{
    public const CACHE_KEY = 'pricing_api_payload_v1';
    public const DEFAULT_URL = 'https://clients.247marketing.in/api/v1/pricing';

    /**
     * Resolve plans and meta rates for the public /pricing page based on Admin toggle.
     *
     * @return array{source: string, plans: Collection, metaRates: object, apiError: string|null}
     */
    public static function resolve(bool $forceRefresh = false): array
    {
        $settings = SiteSetting::current();
        $url = $settings->pricing_api_url ?: self::DEFAULT_URL;
        $apiData = static::fetchFromApi($url, $forceRefresh);

        if ($apiData !== null && $apiData['plans']->isNotEmpty()) {
            return [
                'source' => 'api',
                'plans' => $apiData['plans'],
                'metaRates' => $apiData['metaRates'],
                'apiError' => null,
            ];
        }

        // Safe fallback if the remote API is temporarily unreachable
        return [
            'source' => 'api_error',
            'plans' => PricingPlan::active()->orderBy('sort_order')->orderBy('id')->get(),
            'metaRates' => MetaConversationRate::current(),
            'apiError' => 'Could not reach the Pricing API right now. Showing last saved fallback data.',
        ];
    }

    /**
     * Clear cached API payload so the next request fetches fresh data.
     */
    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * @return array{plans: Collection, metaRates: object}|null
     */
    public static function fetchFromApi(string $url, bool $forceRefresh = false): ?array
    {
        if ($forceRefresh) {
            static::flushCache();
        }

        $raw = Cache::remember(self::CACHE_KEY, now()->addMinutes(10), function () use ($url) {
            try {
                $request = Http::timeout(8)->acceptJson();
                if (app()->isLocal()) {
                    $request = $request->withoutVerifying();
                }

                $response = $request->get(trim($url));

                if (! $response->successful()) {
                    Log::warning('Pricing API returned non-2xx', ['url' => $url, 'status' => $response->status()]);

                    return null;
                }

                $json = $response->json();

                return is_array($json) ? $json : null;
            } catch (Throwable $e) {
                Log::warning('Pricing API fetch failed', ['url' => $url, 'error' => $e->getMessage()]);

                return null;
            }
        });

        if (! is_array($raw) || empty($raw['data']['plans']) || ! is_array($raw['data']['plans'])) {
            return null;
        }

        $plans = collect($raw['data']['plans'])
            ->map(function (array $item) {
                $symbol = (string) ($item['currency_symbol'] ?? '₹');
                $amount = (float) ($item['amount'] ?? 0);
                $freq = strtolower((string) ($item['billing_frequency'] ?? 'month'));
                $isAnnual = $freq === 'year' || ! empty($item['is_yearly']);
                $description = trim((string) ($item['description'] ?? ''));

                $features = collect((array) ($item['features'] ?? []))
                    ->map(fn ($line) => trim((string) $line))
                    ->filter(fn ($line) => $line !== '' && $line !== $description)
                    ->values();

                $validityDays = (int) ($item['validity_days'] ?? 0);
                if ($validityDays > 0) {
                    $validityLine = "{$validityDays} days validity";
                    if (! $features->contains(fn ($f) => str_contains(strtolower($f), 'validity'))) {
                        $features->push($validityLine);
                    }
                }

                return (object) [
                    'id' => $item['id'] ?? null,
                    'name' => (string) ($item['name'] ?? 'Plan'),
                    'billing_cycle' => $isAnnual ? 'annual' : 'monthly',
                    'is_recommended' => (bool) ($item['is_popular'] ?? false),
                    'price' => $symbol . number_format($amount, fmod($amount, 1) > 0 ? 2 : 0),
                    'period' => '/ ' . ($isAnnual ? 'year' : 'month'),
                    'gst_note' => '+ ' . (int) ($item['gst_percent'] ?? 18) . '% GST applicable',
                    'description' => $description,
                    'features' => $features->all(),
                    'cta_text' => 'Get it now',
                    'cta_url' => (string) ($item['register_url'] ?? ''),
                ];
            })
            ->sortByDesc(fn ($p) => $p->is_recommended)
            ->values();

        $dbMeta = MetaConversationRate::current();
        $apiMeta = $raw['data']['meta_conversation_rates'] ?? [];
        $metaSymbol = (string) ($apiMeta['currency_symbol'] ?? '₹');

        $metaRates = (object) [
            'title' => $dbMeta->title,
            'subtitle' => $dbMeta->subtitle,
            'authentication_rate' => isset($apiMeta['authentication']) ? $metaSymbol . $apiMeta['authentication'] : $dbMeta->authentication_rate,
            'utility_rate' => isset($apiMeta['utility']) ? $metaSymbol . $apiMeta['utility'] : $dbMeta->utility_rate,
            'marketing_rate' => isset($apiMeta['marketing']) ? $metaSymbol . $apiMeta['marketing'] : $dbMeta->marketing_rate,
        ];

        return compact('plans', 'metaRates');
    }
}
