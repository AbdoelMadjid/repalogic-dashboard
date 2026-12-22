<?php

namespace App\Models\Admin\DukunganAplikasi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WelcomeFooterGroup extends Model
{
    protected $table = 'welcome_footer_groups';

    protected $fillable = ['group_key', 'title', 'type', 'orders', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'orders' => 'integer'];

    public function links(): HasMany
    {
        return $this->hasMany(WelcomeFooterLink::class, 'group_id')->orderBy('orders')->orderBy('id');
    }
}
