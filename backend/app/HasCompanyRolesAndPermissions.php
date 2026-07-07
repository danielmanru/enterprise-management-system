<?php

namespace App;

trait HasCompanyRolesAndPermissions
{
    public function hasCompanyRole($role_name, $company_id)
    {
        return $this->user_company_accesses()
            ->where('company_id', $company_id)
            ->first()
            ->roles()
            ->where('name', $role_name)
            ->exists();
    }

    public function hasCompanyPermission($permission_name, $company_id)
    {
        $company_access = $this->companies()
            ->where('company_id', $company_id)
            ->first()
            ->pivot;

        $roles = $company_access->roles;

        foreach ($roles as $role) {
            if ($role->permissions()->where('name', $permission_name)->exists()) {
                return true;
            }
        }

        return false;

    }
}
