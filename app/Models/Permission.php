<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'display_name', 'group', 'description'])]
class Permission extends Model
{
    use RecordsActivity;

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }
}
