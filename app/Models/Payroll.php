<?php

namespace App\Models;

use Database\Factories\PayrollFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'branch_id',
    'employee_id',
    'period_month',
    'basic_salary',
    'allowances',
    'deductions',
    'paid_amount',
    'payment_method',
    'status',
    'paid_at',
    'paid_by',
    'notes',
])]
class Payroll extends Model
{
    /** @use HasFactory<PayrollFactory> */
    use BelongsToBranch, HasFactory, RecordsActivity;

    protected $attributes = [
        'allowances' => 0,
        'deductions' => 0,
        'paid_amount' => 0,
        'status' => 'pending',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function payer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    public function netSalary(): float
    {
        return max(0, (float) $this->basic_salary + (float) $this->allowances - (float) $this->deductions);
    }

    public function balance(): float
    {
        return max(0, $this->netSalary() - (float) $this->paid_amount);
    }

    protected function casts(): array
    {
        return [
            'period_month' => 'date',
            'basic_salary' => 'decimal:2',
            'allowances' => 'decimal:2',
            'deductions' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }
}
