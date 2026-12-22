<?php

namespace App\Models\Admin\DukunganAplikasi;

use Illuminate\Database\Eloquent\Model;

class WelcomeFooterLink extends Model
{
    protected $table = 'welcome_footer_links';

    protected $fillable = ['group_id', 'label', 'url', 'icon', 'orders', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'orders' => 'integer'];
}
