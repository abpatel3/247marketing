<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetaConversationRate extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'authentication_rate',
        'utility_rate',
        'marketing_rate',
    ];

    public static function current(): self
    {
        return static::firstOrCreate([], [
            'title' => 'META CONVERSATION RATES',
            'subtitle' => 'Standard direct Meta billing rates apply per conversation',
            'authentication_rate' => '₹0.12',
            'utility_rate' => '₹0.12',
            'marketing_rate' => '₹0.87',
        ]);
    }
}
