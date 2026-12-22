<?php

namespace App\Models\Admin\DukunganAplikasi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class WelcomeSetting extends Model
{
    protected $table = 'welcome_settings';

    protected $fillable = [
        'header_logo_dark', 'header_logo_light', 'footer_logo_dark', 'footer_logo_light',
        'welcome_favicon', 'page_title', 'meta_description', 'meta_keywords', 'meta_author', 'language',
        'hero_eyebrow', 'hero_title', 'hero_description', 'hero_primary_label', 'hero_primary_url',
        'hero_secondary_label', 'hero_secondary_url',
        'hero_image', 'hero_image_alt',
    ];

    public function assetUrl(string $field, string $fallback): string
    {
        $path = $this->{$field};

        if ($path && Storage::disk('public')->exists($path)) {
            return asset('storage/' . $path);
        }

        if ($path && file_exists(public_path($path))) {
            return asset($path);
        }

        return asset($fallback);
    }
}
