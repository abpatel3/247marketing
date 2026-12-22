<?php

namespace App\Models;

use App\Models\Concerns\HasEncryptedRouteKey;
use App\Support\AssetUpload;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Testimonial extends Model
{
    use HasEncryptedRouteKey;
    protected $fillable = [
        'name',
        'role',
        'quote',
        'image_path',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getImageUrlAttribute(): string
    {
        if (Str::startsWith($this->image_path, ['http://', 'https://', 'assets/', 'storage/'])) {
            return asset($this->image_path);
        }

        return AssetUpload::url($this->image_path);
    }
}
