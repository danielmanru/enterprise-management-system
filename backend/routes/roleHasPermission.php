<?php

use App\Http\Controllers\RoleHasPermissionController;
use App\Models\Role;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('role-permissions')->group(function () {
    Route::post('/{role}', [RoleHasPermissionController::class, 'storeRolePermission'])
        ->middleware('can:create,'.Role::class.',role');
    Route::put('/{role}', [RoleHasPermissionController::class, 'updateRolePermissions'])
        ->middleware('can:update,'.Role::class.',role');
});
