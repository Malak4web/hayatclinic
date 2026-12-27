<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'booking_code', 'branch_id', 'service_id', 'doctor_id',
        'patient_name', 'patient_phone', 'patient_email',
        'appointment_date', 'time_slot', 'notes', 'status', 'admin_notes',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
