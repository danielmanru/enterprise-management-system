<?php

namespace App\Http\Controllers;

use App\Http\Requests\Permission\PermissionRequest;
use App\Http\Resources\PermissionResource;
use App\Models\Permission;
use Exception;

class PermissionController extends Controller
{
    public function storePermission(PermissionRequest $request)
    {
        try {
            $data = $request->validated();
            $data['guard'] = 'web';
            $permission = Permission::create(
                $data
            );

            return response()->json([
                'success' => true,
                'message' => 'Permission stored successfully',
                'data' => new PermissionResource($permission),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getPermissionById(Permission $permission)
    {
        try {
            return response()->json([
                'success' => true,
                'message' => 'Success get permission data',
                'data' => new PermissionResource($permission),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getAllPermissions()
    {
        try {
            $permissions = Permission::all();

            return response()->json([
                'success' => true,
                'message' => 'Success get all permissions data',
                'data' => PermissionResource::collection($permissions),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getPermissionRoles(Permission $permission)
    {
        try {
            $permission->load('roles');

            return response()->json([
                'success' => true,
                'message' => "Success get permission's roles",
                'data' => new PermissionResource($permission),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function updatePermission(PermissionRequest $request, Permission $permission)
    {
        try {
            $data = $request->validated();
            $permission->update($data);
            $permission->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Permission updated successfully',
                'data' => new PermissionResource($permission),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function deletePermission(Permission $permission)
    {
        try {
            $permission->delete();

            return response()->json([
                'success' => true,
                'message' => 'Success delete permission',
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
