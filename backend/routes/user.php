<?php

use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('users')->group(function () {
    Route::get('/user', [UserController::class, 'getUser']);
    Route::get('/{user}', [UserController::class, 'getUserById'])
        ->middleware('can:view,'.User::class.',user');
    Route::get('/{user}/employee', [UserController::class, 'getUserEmployeeData'])
        ->middleware('can:view,'.User::class.',user');
    Route::post('/set-company/{company}', [UserController::class, 'setCompany']);
    Route::put('/{user}', [UserController::class, 'updatesUser'])
        ->middleware('can:update,'.User::class.',user');
    Route::delete('/{user}', [UserController::class, 'deleteUser'])
        ->middleware('can:delete,'.User::class.',user');
});
