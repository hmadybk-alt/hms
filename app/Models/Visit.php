<?php

namespace App\Models;

use Database\Factories\VisitFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'branch_id',
    'patient_id',
    'doctor_id',
    'appointment_id',
    'visited_at',
    'chief_complaint',
    'diagnosis',
    'treatment_plan',
    'temperature',
    'pulse',
    'respiratory_rate',
    'blood_pressure',
    'oxygen_saturation',
    'weight',
    'height',
    'requested_tests',
    'notes',
    'follow_up_date',
])]
class Visit extends Model
{
    /** @use HasFactory<VisitFactory> */
    use BelongsToBranch, HasFactory, RecordsActivity;

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function medicalOrders()
    {
        return $this->hasMany(MedicalOrder::class);
    }

    protected function casts(): array
    {
        return [
            'visited_at' => 'datetime',
            'follow_up_date' => 'date',
            'temperature' => 'decimal:2',
            'oxygen_saturation' => 'decimal:2',
            'weight' => 'decimal:2',
            'height' => 'decimal:2',
        ];
    }
}
