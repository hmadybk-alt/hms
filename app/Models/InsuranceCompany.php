<?php

namespace App\Models;

use Database\Factories\InsuranceCompanyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'code',
    'phone',
    'email',
    'address',
    'default_coverage_percentage',
    'status',
    'notes',
])]
class InsuranceCompany extends Model
{
    /** @use HasFactory<InsuranceCompanyFactory> */
    use HasFactory, RecordsActivity;

    protected $attributes = [
        'default_coverage_percentage' => 0,
        'status' => 'active',
    ];

    public function patientInsurances()
    {
        return $this->hasMany(PatientInsurance::class);
    }

    protected function casts(): array
    {
        return [
            'default_coverage_percentage' => 'decimal:2',
        ];
    }
}
