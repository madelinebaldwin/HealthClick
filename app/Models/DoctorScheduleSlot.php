<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorScheduleSlot extends Model
{
    protected $fillable = [
        'doctor_id',
        'date',
        'time',
        'is_available',
        'max_patients',
    ];

    protected $casts = [
        'date' => 'date',
        'is_available' => 'boolean',
        'max_patients' => 'integer',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
