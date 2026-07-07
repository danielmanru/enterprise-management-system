<?php

use App\Http\Controllers\PermissionController;
use App\Models\Permission;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('permissions')->group(function () {
    Route::post('/', [PermissionController::class, 'storePermission'])
        ->middleware('can:create,'.Permission::class);
    Route::get('/', [PermissionController::class, 'getAllPermissions'])
        ->middleware('can:view,'.Permission::class);
    Route::get('/{permission}', [PermissionController::class, 'getPermissionById'])
        ->middleware('can:view,'.Permission::class.',permission');
    Route::get('/{permission}/roles', [PermissionController::class, 'getPermissionRoles'])
        ->middleware('can:view,'.Permission::class.',permission');
    Route::put('/{permission}', [PermissionController::class, 'updatePermission'])
        ->middleware('can:update,'.Permission::class.',permission');
    Route::delete('/{permission}', [PermissionController::class, 'deletePermission'])
        ->middleware('can:delete,'.Permission::class.',permission');
});
