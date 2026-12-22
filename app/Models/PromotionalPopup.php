<?php

namespace App\Models;

use App\Support\AssetUpload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PromotionalPopup extends Model
{
    protected $fillable = [
        'is_active',
        'image_path',
        'form_title',
        'form_subtitle',
        'thank_you_title',
        'thank_you_message',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static function current(): self
    {
        return static::firstOrCreate([], [
            'is_active' => false,
            'image_path' => null,
            'form_title' => 'Claim Your Offer',
            'form_subtitle' => 'Share your details and our team will reach out to you shortly.',
            'thank_you_title' => 'Thank You!',
            'thank_you_message' => 'We have received your details. Our team will contact you shortly.',
        ]);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        if (Str::startsWith($this->image_path, ['http://', 'https://', 'assets/', 'storage/'])) {
            return asset($this->image_path);
        }

        return AssetUpload::url($this->image_path);
    }
}
