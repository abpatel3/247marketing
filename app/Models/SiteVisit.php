<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteVisit extends Model
{
    protected $fillable = [
        'visit_date',
        'visitor_hash',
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
}
