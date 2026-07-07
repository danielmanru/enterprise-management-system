<?php

namespace App\Policies;

use App\Models\User;
use App\Models\UserEducation;

class UserEducationPolicy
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
    public function view(User $user, User $targetUser): bool
    {
        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $targetUser->employee->company_id, 'view_user_education');
        if ($authorize) {
            return true;
            // if (count($user_roles) === 1 && $user_roles[0] === 'USER') {
            //     return $user->id === $employee->user_id;
            // } else {
            //     return true;
            // }
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, User $targetUser): bool
    {
        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $targetUser->employee->company_id, 'create_user_education');
        if ($authorize) {
            return true;
            // if (count($user_roles) === 1 && $user_roles[0] === 'USER') {
            //     return $user->id === $employee->user_id;
            // } else {
            //     return true;
            // }
        }

        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, UserEducation $userEducation): bool
    {
        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $userEducation->user->employee->company_id, 'update_user_education');
        if ($authorize) {
            return true;
            // if (count($user_roles) === 1 && $user_roles[0] === 'USER') {
            //     return $user->id === $employee->user_id;
            // } else {
            //     return true;
            // }
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, UserEducation $userEducation): bool
    {
        $authorize = PolicyHelper::checkCompanyAccessAndPermission($user, $userEducation->user->employee->company_id, 'delete_user_education');
        if ($authorize) {
            return true;
            // if (count($user_roles) === 1 && $user_roles[0] === 'USER') {
            //     return $user->id === $employee->user_id;
            // } else {
            //     return true;
            // }
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, UserEducation $userEducation): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, UserEducation $userEducation): bool
    {
        return false;
    }
}
