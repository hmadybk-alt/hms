<?php

namespace App\Models;

use Database\Factories\MedicalOrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'visit_id',
    'patient_id',
    'doctor_id',
    'branch_id',
    'number',
    'type',
    'service_name',
    'status',
    'instructions',
    'result_summary',
    'result_file_path',
    'requested_at',
    'resulted_at',
    'approved_by',
    'approved_at',
])]
class MedicalOrder extends Model
{
    /** @use HasFactory<MedicalOrderFactory> */
    use BelongsToBranch, HasFactory, RecordsActivity;

    protected $attributes = [
        'status' => 'requested',
    ];

    public function visit()
    {
        return $this->belongsTo(Visit::class);
    }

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

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    protected function casts(): array
    {
        return [
            'requested_at' => 'datetime',
            'resulted_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }
}
