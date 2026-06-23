<?php

namespace App\Models;

use Database\Factories\MedicineFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'branch_id',
    'name',
    'code',
    'form',
    'strength',
    'quantity',
    'reorder_level',
    'expires_at',
    'purchase_price',
    'sale_price',
    'status',
    'notes',
])]
class Medicine extends Model
{
    /** @use HasFactory<MedicineFactory> */
    use BelongsToBranch, HasFactory, RecordsActivity;

    protected $attributes = [
        'quantity' => 0,
        'reorder_level' => 10,
        'purchase_price' => 0,
        'sale_price' => 0,
        'status' => 'active',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function prescriptionItems()
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function isLowStock(): bool
    {
        return $this->quantity <= $this->reorder_level;
    }

    protected function casts(): array
    {
        return [
            'expires_at' => 'date',
            'purchase_price' => 'decimal:2',
            'sale_price' => 'decimal:2',
        ];
    }
}
