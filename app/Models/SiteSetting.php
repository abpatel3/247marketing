<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected static ?self $cached = null;

    protected $fillable = [
        'login_url',
        'register_url',
        'book_demo_url',
        'start_trial_url',
        'support_email',
        'general_email',
        'phone_number',
        'address',
        'google_play_url',
        'facebook_url',
        'youtube_url',
        'instagram_url',
        'crm_webhook_enabled',
        'crm_webhook_url',
        'crm_webhook_headers',
        'crm_webhook_body_template',
        'pricing_source',
        'pricing_api_url',
    ];

    protected $casts = [
        'crm_webhook_enabled' => 'boolean',
    ];

    public const DEFAULT_CRM_BODY_TEMPLATE = <<<'JSON'
{
    "name": "{{name}}",
    "phone": "{{phone}}",
    "company_name": "{{company_name}}",
    "email": "{{email}}",
    "comments": "{{message}}",
    "interested_in": [
        "{{topic}}"
    ]
}
JSON;

    public static function current(): self
    {
        if (static::$cached instanceof self) {
            return static::$cached;
        }

        return static::$cached = static::firstOrCreate([], [
            'login_url' => '#footer',
            'register_url' => '/contact',
            'book_demo_url' => '/contact',
            'start_trial_url' => '/contact',
            'support_email' => 'support@24x7marketing.in',
            'general_email' => 'contact@24x7marketing.in',
            'phone_number' => '+91 87993 13219',
            'address' => 'H-302, SG Business Hub, SG Highway, Near Gota Bridge, Ognaj, Ahmedabad - 380060, Gujarat, India.',
        ]);
    }

    public static function flushCache(): void
    {
        static::$cached = null;
    }

    public function getPhoneHrefAttribute(): string
    {
        return 'tel:' . preg_replace('/[^0-9+]/', '', (string) $this->phone_number);
    }
}
