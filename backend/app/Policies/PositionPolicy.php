<?php

namespace App\Policies;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\User;

class PositionPolicy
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
    public function view(User $user, Position $position, string $permission): bool
    {
        $user_roles = PolicyHelper::userRoles($user);
        $employee = Employee::where('user_id', $user->id)->firstOrFail();

        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $position->department->company_id, $permission);
        if ($authorize) {
            if (count($user_roles) === 1 && $user_roles[0] === 'USER') {
                return $position->id === $employee->position_id;
            } else {
                return true;
            }
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Department $department): bool
    {
        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $department->company_id, 'create_position');

        return $authorize;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Position $position): bool
    {
        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $position->department->company_id, 'update_position');

        return $authorize;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Position $position): bool
    {
        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $position->department->company_id, 'delete_position');

        return $authorize;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Position $position): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Position $position): bool
    {
        return false;
    }
}
