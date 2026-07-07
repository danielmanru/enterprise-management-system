<?php

use App\Http\Controllers\UserWorkExperienceController;
use App\Models\UserWorkExperience;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('work-experiences')->group(function () {
    Route::post('/users/{user}', [UserWorkExperienceController::class, 'storeUserWorkExperience'])
        ->middleware('can:create,'.UserWorkExperience::class.',user');
    Route::get('/users/{user}', [UserWorkExperienceController::class, 'getUserWorkExperiences'])
        ->middleware('can:view,'.UserWorkExperience::class.",user,'view_user_work_experiences'");
    Route::put('/{userWorkExperience}', [UserWorkExperienceController::class, 'updateUserWorkExperience'])
        ->middleware('can:update,'.UserWorkExperience::class.',userWorkExperience');
    Route::delete('/{userWorkExperience}', [UserWorkExperienceController::class, 'deleteUserWorkExperience'])
        ->middleware('can:delete,'.UserWorkExperience::class.',userWorkExperience');
});
