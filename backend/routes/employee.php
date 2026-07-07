<?php

use App\Http\Controllers\EmployeeController;
use App\Models\Employee;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('employees')->group(function () {
    Route::post('/', [EmployeeController::class, 'storeEmployee'])
        ->middleware('can:create,'.Employee::class);
    Route::get('/employee/{user}', [EmployeeController::class, 'getUserEmployee']);
    Route::get('/{employee}/user', [EmployeeController::class, 'getEmployeeUser'])
        ->middleware('can:view,'.Employee::class.',employee');
    Route::get('/details/{user}', [EmployeeController::class, 'getEmployeeDetails'])
        ->middleware('can:view,'.Employee::class.',user');
    Route::get('/{employee}', [EmployeeController::class, 'getEmployeeById'])
        ->middleware('can:view,'.Employee::class.',employee');
    Route::get('/{employee}/company', [EmployeeController::class, 'getEmployeeCompany'])
        ->middleware('can:view,'.Employee::class.',employee');
    Route::get('/{employee}/branch', [EmployeeController::class, 'getEmployeeBranch'])
        ->middleware('can:view,'.Employee::class.',employee');
    Route::get('/{employee}/department', [EmployeeController::class, 'getEmployeeDepartment'])
        ->middleware('can:view,'.Employee::class.',employee');
    Route::put('/{employee}', [EmployeeController::class, 'updateEmployee'])
        ->middleware('can:update,'.Employee::class.',employee');
    Route::delete('/{employee}', [EmployeeController::class, 'deleteEmployee'])
        ->middleware('can:delete,'.Employee::class.',employee');

});
