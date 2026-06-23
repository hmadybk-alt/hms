<?php

namespace App\Models;

use Database\Factories\PatientInsuranceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'branch_id',
    'patient_id',
    'insurance_company_id',
    'policy_number',
    'coverage_percentage',
    'starts_at',
    'expires_at',
    'status',
    'notes',
])]
class PatientInsurance extends Model
{
    /** @use HasFactory<PatientInsuranceFactory> */
    use BelongsToBranch, HasFactory, RecordsActivity;

    protected $attributes = [
        'coverage_percentage' => 0,
        'status' => 'active',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function insuranceCompany()
    {
        return $this->belongsTo(InsuranceCompany::class);
    }

    protected function casts(): array
    {
        return [
            'coverage_percentage' => 'decimal:2',
            'starts_at' => 'date',
            'expires_at' => 'date',
        ];
    }
}
