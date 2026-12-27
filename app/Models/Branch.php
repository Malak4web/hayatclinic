<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = [
        'slug', 'name_ar', 'name_en', 'address_ar', 'address_en',
        'phone', 'whatsapp', 'working_hours_ar', 'working_hours_en',
        'map_url', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function doctors()
    {
        return $this->hasMany(Doctor::class, 'primary_branch_id');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
