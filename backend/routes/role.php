<?php

use App\Http\Controllers\RoleController;
use App\Models\Role;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('roles')->group(function () {
    Route::post('/', [RoleController::class, 'storeRole'])
        ->middleware('can:create,'.Role::class);
    Route::get('/{role}', [RoleController::class, 'getRoleById'])
        ->middleware('can:view,'.Role::class.',role');
    Route::get('/', [RoleController::class, 'getAllRoles'])
        ->middleware('can:view,'.Role::class);
    Route::get('/{role}/users', [RoleController::class, 'getUsersWithRole'])
        ->middleware('can:view,'.Role::class.',role');
    Route::get('/{role}/permissions', [RoleController::class, 'getRolePermissions'])
        ->middleware('can:view,'.Role::class.',role');
    Route::put('/{role}', [RoleController::class, 'updateRole'])
        ->middleware('can:update,'.Role::class.',role');
    Route::delete('/{role}', [RoleController::class, 'deleteRole'])
        ->middleware('can:delete,'.Role::class.',role');
});
