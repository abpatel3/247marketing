<?php

namespace App\Models;

use App\Models\Concerns\HasEncryptedRouteKey;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasEncryptedRouteKey;
    protected $fillable = [
        'category',
        'question',
        'answer',
        'sort_order',
        'show_on_home',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'show_on_home' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeHome(Builder $query): Builder
    {
        return $query->where('show_on_home', true);
    }
}
