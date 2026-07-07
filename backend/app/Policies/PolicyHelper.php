<?php

namespace App\Policies;

use App\Models\User;

class PolicyHelper
{
    public static function checkCompanyAccessAndPermission(User $user, string $company_id, string $permission): bool
    {
        $user_company_accesses = $user->user_company_accesses()
            ->where('company_id', $company_id)
            ->first();

        if ($user_company_accesses) {
            $roles = $user_company_accesses->roles;
            foreach ($roles as $role) {
                if ($role->permissions()->where('name', $permission)->exists()) {
                    return true;
                }
            }
        }

        return false;
    }

    public static function userRoles(User $user): array
    {
        return $user->user_company_accesses
            ->flatMap->roles
            ->unique('id')
            ->pluck('name')
            ->toArray();
    }

    public static function hasRole(User $user, string $role): bool
    {
        $user_roles = self::userRoles($user);

        return in_array($role, $user_roles);
    }
}
