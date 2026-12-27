<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'slug', 'category', 'name_ar', 'name_en',
        'short_desc_ar', 'short_desc_en', 'full_desc_ar', 'full_desc_en',
        'duration_ar', 'duration_en', 'visits_ar', 'visits_en',
        'starting_price_egp', 'image_url', 'steps_ar', 'steps_en',
        'faqs_ar', 'faqs_en', 'lead_doctor_id', 'is_featured', 'sort_order',
    ];

    protected $casts = [
        'steps_ar' => 'array',
        'steps_en' => 'array',
        'faqs_ar' => 'array',
        'faqs_en' => 'array',
        'is_featured' => 'boolean',
    ];

    public function leadDoctor()
    {
        return $this->belongsTo(Doctor::class, 'lead_doctor_id');
    }
}
