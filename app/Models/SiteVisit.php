<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class SiteVisit extends Model
{
    /**
     * Internal / owner IPs excluded from real visitor counts and logs.
     *
     * @var list<string>
     */
    public const EXCLUDED_IPS = [
        '103.205.216.60',
        '182.237.13.152',
    ];

    protected $fillable = [
        'visit_date',
        'visitor_hash',
        'ip_address',
        'country',
        'city',
        'path',
        'referrer',
        'device_type',
        'visit_count',
    ];

    protected $casts = [
        'visit_date' => 'date',
        'visit_count' => 'integer',
    ];

    public static function isExcludedIp(?string $ip): bool
    {
        if (! $ip) {
            return false;
        }

        return in_array(trim($ip), self::EXCLUDED_IPS, true);
    }

    public function scopeExcludeInternal(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->whereNull('ip_address')
                ->orWhereNotIn('ip_address', self::EXCLUDED_IPS);
        });
    }

    public static function isBotUserAgent(?string $ua): bool
    {
        if (! $ua || strlen(trim($ua)) < 15) {
            return true;
        }

        return (bool) preg_match(
            '/(googlebot|bingbot|yandex|baiduspider|duckduckbot|slurp|sogou|exabot|facebot|facebookexternalhit|meta-externalagent|meta-externalfetcher|twitterbot|linkedinbot|whatsapp|telegrambot|discordbot|applebot|bingpreview|gptbot|chatgpt-user|oai-searchbot|claudebot|anthropic|perplexitybot|ccbot|google-extended|ahrefsbot|semrushbot|mj12bot|dotbot|petalbot|rogerbot|seznambot|screaming frog|mediapartners|headlesschrome|headless|phantomjs|phantom|puppeteer|playwright|selenium|webdriver|curl|wget|python|httpx|aiohttp|requests\/|urllib|scrapy|axios|node-fetch|undici|got\/|go-http|java\/|okhttp|apache-httpclient|php\/|guzzle|ruby|perl|libwww|postman|insomnia|httpie|uptimerobot|pingdom|statuscake|gtmetrix|lighthouse|pagespeed|speed insights|datadog|newrelic|site24x7|hetrixtools|checkly|k6\/|wrk|crawler|crawl|spider|scraper|archiver|feedfetcher|validator|\bbot\b)/i',
            $ua
        );
    }

    public static function isBotRequest(\Illuminate\Http\Request $request): bool
    {
        if ($request->boolean('webdriver')) {
            return true;
        }

        if (static::isBotUserAgent($request->userAgent())) {
            return true;
        }

        // Reject browser prefetch / preview requests
        $purpose = strtolower(
            (string) $request->header('Sec-Purpose', '')
            . ' ' . (string) $request->header('Purpose', '')
            . ' ' . (string) $request->header('X-Purpose', '')
        );
        if (str_contains($purpose, 'prefetch') || str_contains($purpose, 'preview')) {
            return true;
        }

        // Real browsers always send Accept-Language
        if (! $request->headers->has('Accept-Language') || trim((string) $request->header('Accept-Language')) === '') {
            return true;
        }

        return false;
    }

    public static function detectDevice(?string $ua): string
    {
        if (! $ua) {
            return 'desktop';
        }

        if (preg_match('/ipad|tablet|playbook|silk/i', $ua)) {
            return 'tablet';
        }

        if (preg_match('/mobile|iphone|ipod|android.*mobile|windows phone|blackberry/i', $ua)) {
            return 'mobile';
        }

        return 'desktop';
    }

    /**
     * @return array{country: ?string, city: ?string}
     */
    public static function lookupLocation(?string $ip): array
    {
        if (! $ip || ! filter_var($ip, FILTER_VALIDATE_IP)) {
            return ['country' => null, 'city' => null];
        }

        // Localhost / private LAN IP
        if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return ['country' => 'Localhost', 'city' => 'Local Network'];
        }

        return Cache::remember('geo_ip_' . $ip, now()->addDays(30), function () use ($ip): array {
            try {
                $response = Http::timeout(1.5)->get("http://ip-api.com/json/{$ip}", [
                    'fields' => 'status,country,city',
                ]);

                if ($response->ok() && $response->json('status') === 'success') {
                    return [
                        'country' => $response->json('country') ?: null,
                        'city' => $response->json('city') ?: null,
                    ];
                }
            } catch (\Throwable) {
                // Fail silently so visit tracking never blocks
            }

            return ['country' => null, 'city' => null];
        });
    }

    public function getLocationLabelAttribute(): string
    {
        $parts = array_filter([$this->city, $this->country]);

        return $parts ? implode(', ', $parts) : 'Unknown';
    }
}
