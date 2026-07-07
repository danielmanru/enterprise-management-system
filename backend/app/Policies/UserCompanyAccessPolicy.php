<?php

namespace App\Policies;

use App\Models\User;
use App\Models\UserCompanyAccess;

class UserCompanyAccessPolicy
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
    public function view(User $user, ?User $modelUser = null): bool
    {
        $user_roles = PolicyHelper::userRoles($user);

        $model_user_role = $modelUser->id ?? '';

        return ($user->id === $model_user_role) || in_array('IT_ADMIN', $user_roles);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return PolicyHelper::hasRole($user, 'IT_ADMIN');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, UserCompanyAccess $userCompanyAccess): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user): bool
    {
        return PolicyHelper::hasRole($user, 'IT_ADMIN');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, UserCompanyAccess $userCompanyAccess): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, UserCompanyAccess $userCompanyAccess): bool
    {
        return false;
    }
}
