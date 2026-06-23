<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'name',
    'code',
    'phone',
    'email',
    'address',
    'city',
    'status',
    'description',
])]
class Branch extends Model
{
    use RecordsActivity, SoftDeletes;

    /**
     * Relationships
     */
    public function sections()
    {
        return $this->hasMany(Section::class);
    }

    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function patients()
    {
        return $this->hasMany(Patient::class);
    }

    public function visits()
    {
        return $this->hasMany(Visit::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }

    public function medicines()
    {
        return $this->hasMany(Medicine::class);
    }

    public function medicalOrders()
    {
        return $this->hasMany(MedicalOrder::class);
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Business Methods
     */
    public function activate(): bool
    {
        return $this->update([
            'status' => 'active',
        ]);
    }

    public function deactivate(): bool
    {
        return $this->update([
            'status' => 'inactive',
        ]);
    }

    /**
     * Helpers
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }
}
