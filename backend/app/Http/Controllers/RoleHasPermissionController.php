<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoleHasPermission\RoleHasPermissionRequest;
use App\Http\Resources\RoleHasPermissionResource;
use App\Models\Role;
use Exception;
use Illuminate\Http\Request;

class RoleHasPermissionController extends Controller
{
    public function storeRolePermission(RoleHasPermissionRequest $request, Role $role)
    {
        try {
            $data = $request->validated();
            $role->permissions()->attach($data->permission_ids);

            return response()->json([
                'success' => true,
                'message' => 'Role Permissions stored successfully',
                'data' => new RoleHasPermissionResource($role->load(['permissions'])),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function updateRolePermissions(RoleHasPermissionRequest $request, Role $role)
    {
        try {
            $data = $request->validated();
            $role->permissions->sync($data->permission_ids);
            $role->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Role permissions updated successfully',
                'data' => new RoleHasPermissionResource($role->load(['permissions'])),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // public function deleteRolePermissions(Request $request, Role $role)
    // {
    //     try {
    //         $permissions = $request->validate([
    //             'permissions' => ['required', 'array'],
    //             'permissions.*' => ['string', 'exists:permissions,name'],
    //         ]);

    //         foreach ($permissions as $permission) {
    //             $role->revokePermissionTo($permission);
    //         }

    //         $role->refresh();

    //         return response()->json([
    //             'success' => true,
    //             'message' => "Success delete role's permissions",
    //             'data' => new RoleHasPermissionResource($role->load(['permissions'])),
    //         ]);
    //     } catch (Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'An error occured',
    //             'error' => $e->getMessage(),
    //         ], 500);
    //     }
    // }
}
