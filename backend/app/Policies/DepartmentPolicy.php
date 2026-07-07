<?php

namespace App\Policies;

use App\Models\Branch;
use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use App\Models\User;

class DepartmentPolicy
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
    public function view(User $user, Department $department, string $permission): bool
    {
        $user_roles = PolicyHelper::userRoles($user);
        $employee = Employee::where('user_id', $user->id)->firstOrFail();

        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $department->company_id, $permission);
        if ($authorize) {
            if (count($user_roles) === 1 && $user_roles[0] === 'USER') {
                return $department->id === $employee->department_id;
            } else {
                return true;
            }
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, $context): bool
    {
        if ($context instanceof Company) {
            $companyId = $context->id;
        } elseif ($context instanceof Branch) {
            $companyId = $context->company_id;
        } else {
            return false;
        }
        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $companyId, 'create_department');

        return $authorize;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Department $department): bool
    {
        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $department->company_id, 'update_department');

        return $authorize;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Department $department): bool
    {
        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $department->company_id, 'delete_department');

        return $authorize;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Department $department): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Department $department): bool
    {
        return false;
    }
}
