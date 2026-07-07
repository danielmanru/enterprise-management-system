<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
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
    public function view(User $user, User $modelUser): bool
    {
        $user_roles = PolicyHelper::userRoles($user);
        if (in_array('HR_ADMIN', $user_roles)) {
            $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $modelUser->employee->company_id, 'view_user');
            if ($authorize) {
                return true;
            }
        }
        if (($user->id === $modelUser->id) || in_array('IT_ADMIN', $user_roles)) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $modelUser): bool
    {
        $user_roles = PolicyHelper::userRoles($user);
        if (in_array('HR_ADMIN', $user_roles)) {
            $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $modelUser->employee->company_id, 'update_user');
            if ($authorize) {
                return true;
            }
        }
        if (($user->id === $modelUser->id) || in_array('IT_ADMIN', $user_roles)) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $modelUser): bool
    {
        $user_roles = PolicyHelper::userRoles($user);
        if (in_array('HR_ADMIN', $user_roles)) {
            $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $modelUser->employee->company_id, 'delete_user');
            if ($authorize) {
                return true;
            }
        }

        return ($user->id === $modelUser->id) || in_array('IT_ADMIN', $user_roles);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, User $model): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, User $model): bool
    {
        return false;
    }
}
