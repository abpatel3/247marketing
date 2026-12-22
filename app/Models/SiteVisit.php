<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class SiteVisit extends Model
{
    protected $fillable = [
        'visit_date',
        'visitor_hash',
        'ip_address',
        'country',
        'city',
        'path',
        'referrer',
        'device_type',
    ];

    protected $casts = [
        'visit_date' => 'date',
    ];

    public static function isBotUserAgent(?string $ua): bool
    {
        if (! $ua || strlen(trim($ua)) < 12) {
            return true;
        }

        return (bool) preg_match(
            '/bot|crawl|spider|slurp|mediapartners|headless|phantom|selenium|playwright|puppeteer|lighthouse|pagespeed|gtmetrix|pingdom|uptimerobot|curl|wget|python|postman|insomnia|httpie|axios|node-fetch|go-http|java\/|php\/|ruby|semrush|ahrefs|mj12bot|dotbot|petalbot|bytespider|facebookexternalhit|twitterbot|linkedinbot|whatsapp|telegrambot|discordbot|applebot|bingpreview|yandex|baidu|duckduckbot/i',
            $ua
        );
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
