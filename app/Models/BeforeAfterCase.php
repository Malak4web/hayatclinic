<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BeforeAfterCase extends Model
{
    protected $fillable = [
        'service_id', 'doctor_id', 'category', 'title_ar', 'title_en',
        'summary_ar', 'summary_en', 'duration_ar', 'duration_en',
        'before_image_url', 'after_image_url', 'is_featured', 'sort_order',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
