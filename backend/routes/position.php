<?php

use App\Http\Controllers\PositionController;
use App\Models\Position;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('positions')->group(function () {
    Route::post('/departments/{department}/positions', [PositionController::class, 'storePosition'])
        ->middleware('can:create,'.Position::class.',department');
    Route::get('/{position}', [PositionController::class, 'getPositionById'])
        ->middleware('can:view,'.Position::class.",position,'view_position'");
    Route::get('/{position}/department', [PositionController::class, 'getPositionDepartment'])
        ->middleware('can:view,'.Position::class.",position,'view_position'");
    Route::get('/{position}/employees', [PositionController::class, 'getPositionEmployees'])
        ->middleware('can:view,'.Position::class.",position,'view_position_employees'");
    Route::put('/{position}', [PositionController::class, 'updatePosition'])
        ->middleware('can:update,'.Position::class.',position');
    Route::delete('/{position}', [PositionController::class, 'deletePosition'])
        ->middleware('can:delete,'.Position::class.',position');
});
