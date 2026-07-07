<?php

namespace App\Models;

use App\Policies\RolePolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[UsePolicy(RolePolicy::class)]
class Role extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'name',
    ];

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions')
            ->using(RolePermission::class)
            ->withTimestamps();
    }

    public function role_permissions()
    {
        return $this->hasMany(RolePermission::class);
    }

    public function user_company_accesses()
    {
        return $this->belongsToMany(UserCompanyAccess::class, 'user_company_roles', 'role_id', 'user_company_access_id')
            ->using(UserCompanyRole::class)
            ->withTimestamps();
    }

    public function user_company_role()
    {
        return $this->hasMany(UserCompanyRole::class);
    }
}
