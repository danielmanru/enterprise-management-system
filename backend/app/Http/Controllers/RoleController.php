<?php

namespace App\Http\Controllers;

use App\Http\Requests\Role\RoleRequest;
use App\Http\Resources\RoleResource;
use App\Models\Role;
use Exception;

class RoleController extends Controller
{
    public function storeRole(RoleRequest $request)
    {
        try {
            $data = $request->validated();
            $role = Role::Create([
                'name' => $data['name'],
                'guard_name' => 'web',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Role stored successfully',
                'data' => new RoleResource($role),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getRoleById(Role $role)
    {
        try {
            return response()->json([
                'success' => true,
                'message' => 'Success get role data',
                'data' => new RoleResource($role),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getAllRoles()
    {
        try {
            $roles = Role::all();

            return response()->json([
                'success' => true,
                'message' => 'Success get role data',
                'data' => RoleResource::collection($roles),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getUsersWithRole(Role $role)
    {
        try {
            $role->load('user_company_accesses')
                ->load([
                    'user_company_accesses.user',
                    'user_company_accesses.company',
                ]);

            return response()->json([
                'success' => true,
                'message' => "Success get users with role $role->name",
                'data' => new RoleResource($role),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getRolePermissions(Role $role)
    {
        try {
            $role->load('permissions');

            return response()->json([
                'success' => true,
                'message' => "Success get role's permissions",
                'data' => new RoleResource($role),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function updateRole(RoleRequest $request, Role $role)
    {
        try {
            $data = $request->validated();
            $role->update($data);
            $role->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Role updated successfully',
                'data' => new RoleResource($role),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function deleteRole(Role $role)
    {
        // dd($role);
        try {
            $role->delete();

            return response()->json([
                'success' => true,
                'message' => 'Success delete role',
                'data' => null,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
