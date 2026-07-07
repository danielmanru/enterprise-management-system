<?php

use App\Http\Controllers\UserCompanyRoleController;
use App\Models\UserCompanyRole;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('user-roles')->group(function () {
    Route::post('/{user}', [UserCompanyRoleController::class, 'storeUserCompanyRole'])
        ->middleware('can:create,'.UserCompanyRole::class.',user');
    Route::delete('/users/{user}/companies/{company}/roles/{role}', [UserCompanyRoleController::class, 'deleteUserCompanyRole'])
        ->middleware('can:update,'.UserCompanyRole::class.',user');
});
