<?php

namespace App\Models;

use Database\Factories\AppointmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'patient_id',
    'doctor_id',
    'branch_id',
    'starts_at',
    'duration_minutes',
    'booking_fee',
    'paid_amount',
    'payment_status',
    'payment_method',
    'payment_reference',
    'type',
    'status',
    'reason',
    'notes',
])]
class Appointment extends Model
{
    /** @use HasFactory<AppointmentFactory> */
    use BelongsToBranch, HasFactory, RecordsActivity;

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function visit()
    {
        return $this->hasOne(Visit::class);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('starts_at', today());
    }

    public function balance(): float
    {
        return max(0, (float) $this->booking_fee - (float) $this->paid_amount);
    }

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'booking_fee' => 'decimal:2',
            'paid_amount' => 'decimal:2',
        ];
    }
}
