<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteNotification extends Model
{
    protected $fillable = [
        'is_active',
        'type',
        'badge_text',
        'message',
        'link_text',
        'link_url',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static function current(): self
    {
        return static::firstOrCreate([], [
            'is_active' => false,
            'type' => 'warning',
            'badge_text' => 'SYSTEM NOTICE',
            'message' => 'Scheduled maintenance is currently in progress. Some WhatsApp API actions may experience brief delays.',
            'link_text' => null,
            'link_url' => null,
        ]);
    }
}
