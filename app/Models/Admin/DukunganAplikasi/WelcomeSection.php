<?php

namespace App\Models\Admin\DukunganAplikasi;

use Illuminate\Database\Eloquent\Model;

class WelcomeSection extends Model
{
    protected $table = 'welcome_sections';

    protected $fillable = ['section_key', 'section_name', 'section_file', 'nav_title', 'show_in_nav', 'is_active', 'orders'];

    protected $casts = [
        'show_in_nav' => 'boolean',
        'is_active' => 'boolean',
        'orders' => 'integer',
    ];

    public static function orderedForWelcome()
    {
        return static::query()->orderBy('orders')->orderBy('id')->get();
    }
}
