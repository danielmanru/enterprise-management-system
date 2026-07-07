<?php

use App\Http\Controllers\UserPersonalInformationController;
use App\Models\UserPersonalInformation;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('personal-informations')->group(function () {
    Route::post('/users/{user}', [UserPersonalInformationController::class, 'storeUserPersonalInformation'])
        ->middleware('can:create,'.UserPersonalInformation::class.',user');
    Route::get('/users/{user}', [UserPersonalInformationController::class, 'getUserPersonalInformation'])
        ->middleware('can:view,'.UserPersonalInformation::class.",user,'view_user_personal_information'");
    Route::put('/user/{user}', [UserPersonalInformationController::class, 'updateUserPersonalInformation'])
        ->middleware('can:update,'.UserPersonalInformation::class.",user,'update_user_personal_information'");
});
