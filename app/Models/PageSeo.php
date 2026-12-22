<?php

namespace App\Models;

use App\Models\Concerns\HasEncryptedRouteKey;
use App\Support\AssetUpload;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PageSeo extends Model
{
    use HasEncryptedRouteKey;
    public const SCHEMA_TYPES = [
        'WebPage' => 'WebPage (Default)',
        'AboutPage' => 'AboutPage',
        'ContactPage' => 'ContactPage',
        'CollectionPage' => 'CollectionPage (Listing / Hub)',
        'FAQPage' => 'FAQPage (AEO Q&A)',
        'SoftwareApplication' => 'SoftwareApplication (Product / Tool)',
        'TechArticle' => 'TechArticle (Guide / Docs)',
    ];

    protected $fillable = [
        'page_name',
        'group_name',
        'url_path',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'focus_keyword',
        'canonical_url',
        'robots',
        'og_image',
        'schema_type',
        'include_in_sitemap',
        'sitemap_priority',
        'is_active',
    ];

    protected $casts = [
        'include_in_sitemap' => 'boolean',
        'is_active' => 'boolean',
        'sitemap_priority' => 'decimal:1',
    ];

    public static function normalizePath(?string $path): string
    {
        $clean = trim((string) $path);
        // If user pasted a full URL, extract only its path
        if (str_starts_with($clean, 'http://') || str_starts_with($clean, 'https://')) {
            $parsed = parse_url($clean, PHP_URL_PATH);
            $clean = is_string($parsed) ? $parsed : '/';
        }

        $clean = trim(strtolower($clean), '/');

        return $clean === '' ? '/' : $clean;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public static function forPath(?string $path): ?self
    {
        $normalized = static::normalizePath($path);

        try {
            return static::active()->where('url_path', $normalized)->first();
        } catch (\Throwable) {
            return null;
        }
    }

    public function getFullUrlAttribute(): string
    {
        return $this->url_path === '/' ? url('/') : url('/' . $this->url_path);
    }

    public function getOgImageUrlAttribute(): ?string
    {
        if (! $this->og_image) {
            return null;
        }

        return AssetUpload::url($this->og_image);
    }
}
