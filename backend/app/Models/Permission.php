<?php

namespace App\Models;

use App\Policies\PermissionPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[UsePolicy(PermissionPolicy::class)]
class Permission extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'name',
        'module',
    ];

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permissions')
            ->using(RolePermission::class)
            ->withTimestamps();
    }

    public function role_permissions()
    {
        return $this->hasMany(RolePermission::class);
    }
}
