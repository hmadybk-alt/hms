<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['branch_id', 'doctor_id', 'name', 'email', 'password', 'is_super_admin'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, RecordsActivity;

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class)->withoutGlobalScope(BranchScope::class);
    }

    public function effectiveBranchId(): ?int
    {
        if ($this->branch_id !== null) {
            return (int) $this->branch_id;
        }

        return $this->doctor?->branch_id !== null ? (int) $this->doctor->branch_id : null;
    }

    public function canAccessBranch(int $branchId): bool
    {
        return $this->isSuperAdmin() || $this->effectiveBranchId() === $branchId;
    }

    public function scopeForBranch(Builder $query, int $branchId): Builder
    {
        return $query->where(function ($query) use ($branchId): void {
            $query->where('branch_id', $branchId)
                ->orWhereHas('doctor', fn ($query) => $query->where('branch_id', $branchId));
        });
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    public function isSuperAdmin(): bool
    {
        return (bool) $this->is_super_admin;
    }

    public function hasRole(string $role): bool
    {
        return $this->isSuperAdmin()
            || $this->roles()->where('name', $role)->exists();
    }

    public function hasPermission(string $permission): bool
    {
        return $this->isSuperAdmin()
            || $this->roles()
                ->whereHas('permissions', fn ($query) => $query->where('name', $permission))
                ->exists();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_super_admin' => 'boolean',
        ];
    }
}
