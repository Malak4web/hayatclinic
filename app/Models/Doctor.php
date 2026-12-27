<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'slug', 'name_ar', 'name_en', 'title_ar', 'title_en',
        'specialty_ar', 'specialty_en', 'bio_ar', 'bio_en',
        'credentials', 'experience_years', 'avatar_url',
        'primary_branch_id', 'is_featured', 'sort_order',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'primary_branch_id');
    }
}
