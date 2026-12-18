<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'read_time',
        'published_at',
        'excerpt',
        'image',
        'intro',
        'sections',
        'cta_title',
        'cta_desc',
        'meta_title',
        'meta_description',
        'focus_keyword',
        'meta_keywords',
        'canonical_url',
        'robots',
        'is_featured',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
            'intro' => 'array',
            'sections' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return asset('assets/blog/featured-reengage.jpg');
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        if (str_starts_with($this->image, 'storage/')) {
            return asset($this->image);
        }

        return asset($this->image);
    }

    public function getFormattedDateAttribute(): string
    {
        return ($this->published_at ?? $this->created_at)?->format('d M Y') ?? '';
    }

    public function getEffectiveMetaTitleAttribute(): string
    {
        return $this->meta_title ?: ($this->title . ' | 247Marketing');
    }

    public function getEffectiveMetaDescriptionAttribute(): string
    {
        return $this->meta_description ?: $this->excerpt;
    }

    public function getEffectiveCanonicalUrlAttribute(): string
    {
        return $this->canonical_url ?: route('blog.show', $this->slug);
    }

    public function getWordCountAttribute(): int
    {
        $text = $this->title . ' ' . implode(' ', $this->intro ?? []);

        foreach ($this->sections ?? [] as $section) {
            $text .= ' ' . ($section['heading'] ?? '') . ' ' . implode(' ', $section['paragraphs'] ?? []);
        }

        return str_word_count(strip_tags($text));
    }
}
