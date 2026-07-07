<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/login', fn () => response()->json(['message' => 'Please log in.'], 401))->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/check-authentication', [AuthController::class, 'checkAuthentication']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/checkEmail/{email}', [AuthController::class, 'checkEmail'])->middleware('guest');
Route::post('/resetPassword', [AuthController::class, 'resetPassword'])->middleware('guest');
Route::delete('/logout', [AuthController::class, 'logout'])->middleware('auth');
