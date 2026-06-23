<?php

namespace App\Models;

use Database\Factories\InvoiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'branch_id',
    'patient_id',
    'visit_id',
    'number',
    'issued_at',
    'subtotal',
    'discount',
    'tax',
    'paid_amount',
    'total',
    'status',
    'notes',
])]
class Invoice extends Model
{
    /** @use HasFactory<InvoiceFactory> */
    use BelongsToBranch, HasFactory, RecordsActivity;

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function visit()
    {
        return $this->belongsTo(Visit::class);
    }

    public function balance(): float
    {
        return (float) $this->total - (float) $this->paid_amount;
    }

    protected function casts(): array
    {
        return [
            'issued_at' => 'date',
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'tax' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }
}
