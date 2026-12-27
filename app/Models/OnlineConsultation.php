<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineConsultation extends Model
{
    protected $fillable = [
        'reference_code', 'branch_id', 'service_id',
        'patient_name', 'patient_phone', 'concern_type',
        'patient_notes', 'xray_image_path', 'status',
        'doctor_plan_notes', 'estimated_cost_range',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
