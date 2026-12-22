<?php

namespace App\Models;

use App\Models\Concerns\HasEncryptedRouteKey;
use App\Support\AssetUpload;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CaseStudy extends Model
{
    use HasEncryptedRouteKey;
    protected $fillable = [
        'slug',
        'badge',
        'title',
        'subtitle',
        'hero_image',
        'intro',
        'content',
        'sections',
        'workflows_heading',
        'workflows_intro',
        'workflows',
        'cta_title',
        'cta_description',
        'faq_heading',
        'faq_subtitle',
        'faq_box_title',
        'faq_box_desc',
        'faqs',
        'meta_title',
        'meta_description',
        'focus_keyword',
        'meta_keywords',
        'canonical_url',
        'robots',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sections' => 'array',
        'workflows' => 'array',
        'faqs' => 'array',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getHeroImageUrlAttribute(): string
    {
        if (! $this->hero_image) {
            return asset('assets/solutions/real-estate/hero-real-estate.jpg');
        }

        if (Str::startsWith($this->hero_image, ['http://', 'https://', 'assets/', 'storage/'])) {
            return asset($this->hero_image);
        }

        return AssetUpload::url($this->hero_image);
    }
}
