<?php

namespace App\Policies;

use App\Models\Branch;
use App\Models\Company;
use App\Models\Employee;
use App\Models\User;

class BranchPolicy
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
    public function view(User $user, Branch $branch, string $permission): bool
    {
        $user_roles = PolicyHelper::userRoles($user);
        $employee = Employee::where('user_id', $user->id)->firstOrFail();

        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $branch->company_id, $permission);
        if ($authorize) {
            if (count($user_roles) === 1 && $user_roles[0] === 'USER') {
                return $branch->id === $employee->branch_id;
            } else {
                return true;
            }
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Company $company): bool
    {
        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $company->id, 'create_branch');

        return $authorize;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Branch $branch): bool
    {
        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $branch->company_id, 'update_branch');

        return $authorize;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Branch $branch): bool
    {
        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $branch->company_id, 'delete_branch');

        return $authorize;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Branch $branch): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Branch $branch): bool
    {
        return false;
    }
}
