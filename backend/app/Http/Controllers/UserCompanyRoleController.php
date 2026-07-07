<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserCompanyRole\UserCompanyRoleRequest;
use App\Http\Resources\UserResource;
use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use App\Models\UserCompanyAccess;
use Exception;

class UserCompanyRoleController extends Controller
{
    public function storeUserCompanyRole(UserCompanyRoleRequest $request, User $user)
    {
        try {
            $data = $request->validated();
            // $userCompanyAccess = $user->companies()
            //     ->where('company_id', $data['company_id'])
            //     ->firstOrFail()->pivot;

            $userCompanyAccess = UserCompanyAccess::where('user_id', $user->id)
                ->where('company_id', $data['company_id'])->firstOrFail();

            if ($userCompanyAccess->roles()->where('role_id', $data['role_id'])->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Role already assigned for this user-company.',
                ], 422);
            }

            $userCompanyAccess->roles()->attach($data['role_id']);
            $user->load('companies.roles');

            return response()->json([
                'success' => true,
                'message' => 'User company role stored successfully',
                'data' => new UserResource($user),
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function deleteUserCompanyRole(User $user, Company $company, Role $role)
    {
        try {
            $userCompanyAccess = UserCompanyAccess::where('user_id', $user->id)
                ->where('company_id', $company->id)->firstOrFail();

            $userCompanyAccess->roles()->detach($role->id);

            return response()->json([
                'success' => true,
                'message' => 'User company access deleted successfully',
                'data' => null,
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
