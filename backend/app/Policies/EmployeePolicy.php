<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\User;

class EmployeePolicy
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
    public function view(User $user, $context): bool
    {
        $user_roles = PolicyHelper::userRoles($user);
        if ($context instanceof Employee) {
            $companyId = $context->company_id;
            $userId = $context->user_id;
        } elseif ($context instanceof User) {
            $companyId = $context->employee->company_id;
            $userId = $context->id;
        } else {
            return false;
        }
        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $companyId, 'view_employee');
        if ($authorize) {
            if (count($user_roles) === 1 && $user_roles[0] === 'USER') {
                return $user->id === $userId;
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
        $companyId = request()->input('employment.company_id');
        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $companyId, 'create_employee');

        if ($authorize) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Employee $employee): bool
    {
        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $employee->company_id, 'update_employee');

        return $authorize;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Employee $employee): bool
    {
        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $employee->company_id, 'delete_employee');

        return $authorize;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Employee $employee): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Employee $employee): bool
    {
        return false;
    }
}
