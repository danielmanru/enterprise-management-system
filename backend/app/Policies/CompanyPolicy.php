<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\Employee;
use App\Models\User;

class CompanyPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Company $company): bool
    {
        $user_roles = PolicyHelper::userRoles($user);
        $employee = Employee::where('user_id', $user->id)->firstOrFail();

        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $company->id, 'view_company');
        if ($authorize) {
            if (count($user_roles) === 1 && $user_roles[0] === 'USER') {
                return $company->id === $employee->company_id;
            } else {
                return true;
            }
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        $user_company_accesses = $user->user_company_accesses;
        foreach ($user_company_accesses as $user_company_access) {
            $user_company_roles = $user_company_access->roles;
            foreach ($user_company_roles as $role) {
                if ($role->name === 'IT_ADMIN') {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Company $company): bool
    {
        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $company->id, 'update_company');

        return $authorize;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Company $company): bool
    {
        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $company->id, 'delete_company');

        return $authorize;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Company $company): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Company $company): bool
    {
        return false;
    }
}
