<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = [
        'slug', 'badge_ar', 'badge_en', 'name_ar', 'name_en',
        'subtitle_ar', 'subtitle_en', 'price_label_ar', 'price_label_en',
        'starting_price_egp', 'features_ar', 'features_en',
        'is_popular', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'features_ar' => 'array',
        'features_en' => 'array',
        'is_popular' => 'boolean',
        'is_active' => 'boolean',
    ];
}
