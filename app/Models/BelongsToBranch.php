<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

trait BelongsToBranch
{
    public static function bootBelongsToBranch(): void
    {
        static::addGlobalScope(new BranchScope);

        static::creating(function (Model $model): void {
            $user = Auth::user();

            if ($model->getAttribute('branch_id') === null && $user instanceof User && ! $user->isSuperAdmin()) {
                $model->setAttribute('branch_id', $user->effectiveBranchId());
            }
        });
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function scopeForBranch(Builder $query, int $branchId): Builder
    {
        return $query->withoutGlobalScope(BranchScope::class)
            ->where($this->qualifyColumn('branch_id'), $branchId);
    }
}
