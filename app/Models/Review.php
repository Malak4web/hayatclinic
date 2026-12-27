<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'patient_name', 'rating', 'source',
        'branch_name_ar', 'branch_name_en',
        'comment_ar', 'comment_en', 'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];
}
