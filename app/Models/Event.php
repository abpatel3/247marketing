<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Event extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'status_type',
        'is_featured',
        'badge',
        'event_date',
        'time_label',
        'location_meta',
        'location_short',
        'booth_label',
        'visitors_badge',
        'venue',
        'host_name',
        'host_note',
        'description',
        'overview',
        'show_takeaways',
        'takeaways_heading',
        'takeaways',
        'show_numbers',
        'numbers_heading',
        'numbers',
        'show_gallery',
        'gallery_heading',
        'gallery_images',
        'show_resources',
        'resources_heading',
        'resources_items',
        'sidebar_cta_title',
        'sidebar_cta_desc',
        'sidebar_cta_btn',
        'meta_title',
        'focus_keyword',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'robots',
        'image_path',
        'cta_text',
        'cta_url',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'event_date' => 'date',
        'is_featured' => 'boolean',
        'show_takeaways' => 'boolean',
        'takeaways' => 'array',
        'show_numbers' => 'boolean',
        'numbers' => 'array',
        'show_gallery' => 'boolean',
        'gallery_images' => 'array',
        'show_resources' => 'boolean',
        'resources_items' => 'array',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image_path) {
            return asset('assets/products/flow-maker/hero-flow-maker.jpg');
        }

        if (Str::startsWith($this->image_path, ['http://', 'https://', 'assets/', 'storage/'])) {
            return asset($this->image_path);
        }

        return asset('storage/' . ltrim($this->image_path, '/'));
    }

    public static function resolveAssetUrl(string $path): string
    {
        if (Str::startsWith($path, ['http://', 'https://', 'assets/', 'storage/'])) {
            return asset($path);
        }

        return asset('storage/' . ltrim($path, '/'));
    }
}
