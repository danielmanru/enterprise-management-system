<?php

use App\Http\Controllers\UserCompanyAccessController;
use App\Models\UserCompanyAccess;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('user-access')->group(function () {
    Route::post('/{user}', [UserCompanyAccessController::class, 'storeUserCompanyAccess'])
        ->middleware('can:create,'.UserCompanyAccess::class.',user');
    Route::get('/{user}/companies', [UserCompanyAccessController::class, 'getUserCompanyAccess'])
        ->middleware('can:view,'.UserCompanyAccess::class.',user');
    Route::get('/{company}/users', [UserCompanyAccessController::class, 'getUsersWithAccessToCompany'])
        ->middleware('can:view,'.UserCompanyAccess::class.',company');
    Route::delete('/users/{user}/companies/{company}', [UserCompanyAccessController::class, 'deleteUserCompanyAccess'])
        ->middleware('can:delete,'.UserCompanyAccess::class.',user');
});
