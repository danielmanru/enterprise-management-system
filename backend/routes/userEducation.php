<?php

use App\Http\Controllers\UserEducationController;
use App\Models\UserEducation;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('educations')->group(function () {
    Route::post('/users/{user}', [UserEducationController::class, 'storeUserEducation'])
        ->middleware('can:create,'.UserEducation::class.',user');
    Route::get('/users/{user}', [UserEducationController::class, 'getUserEducations'])
        ->middleware('can:view,'.UserEducation::class.",user,'view_user_educations'");
    Route::put('/{userEducation}', [UserEducationController::class, 'updateUserEducation'])
        ->middleware('can:update,'.UserEducation::class.',userEducation');
    Route::delete('/{userEducation}', [UserEducationController::class, 'deleteUserEducation'])
        ->middleware('can:delete,'.UserEducation::class.',userEducation');
});
