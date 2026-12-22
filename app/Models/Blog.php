<?php

namespace App\Models;

use App\Models\Concerns\HasEncryptedRouteKey;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasEncryptedRouteKey;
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
        if ($this->meta_title) {
            return \Illuminate\Support\Str::limit(trim($this->meta_title), 62, '...');
        }

        $suffix = ' | 247Marketing';
        $maxTitle = 65 - mb_strlen($suffix);
        $base = mb_strlen($this->title) > $maxTitle
            ? \Illuminate\Support\Str::limit(trim($this->title), $maxTitle - 3, '...')
            : trim($this->title);

        return $base . $suffix;
    }

    public function getEffectiveMetaDescriptionAttribute(): string
    {
        $raw = trim(strip_tags((string) ($this->meta_description ?: $this->excerpt)));

        return mb_strlen($raw) > 160
            ? \Illuminate\Support\Str::limit($raw, 157, '...')
            : $raw;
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
