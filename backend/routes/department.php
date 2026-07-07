<?php

use App\Http\Controllers\DepartmentController;
use App\Models\Department;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('departments')->group(function () {
    Route::post('/company/{company}', [DepartmentController::class, 'storeCompanyDepartment'])
        ->middleware('can:create,'.Department::class.',company');
    Route::post('/branch/{branch}', [DepartmentController::class, 'storeBranchDepartment'])
        ->middleware('can:create,'.Department::class.',branch');
    Route::get('/{department}', [DepartmentController::class, 'getDepartmentById'])
        ->middleware('can:view,'.Department::class.",department, 'view_department'");
    Route::get('/{department}/employees/count', [DepartmentController::class, 'countDepartmentsEmployees'])
        ->middleware('can:view,'.Department::class.",department, 'view_department'");
    Route::get('/{department}/branch', [DepartmentController::class, 'getDepartmentBranch'])
        ->middleware('can:view,'.Department::class.",department, 'view_department'");
    Route::get('/{department}/company', [DepartmentController::class, 'getDepartmentCompany'])
        ->middleware('can:view,'.Department::class.",department, 'view_department'");
    Route::get('/{department}/employees', [DepartmentController::class, 'getDepartmentEmployees'])
        ->middleware('can:view,'.Department::class.",department, 'view_department_employees'");
    Route::get('/{department}/positions', [DepartmentController::class, 'getDepartmentPositions'])
        ->middleware('can:view,'.Department::class.",department, 'view_department_positions'");
    Route::put('/{department}', [DepartmentController::class, 'updateDepartment'])
        ->middleware('can:update,'.Department::class.',department');
    Route::delete('/{department}', [DepartmentController::class, 'deleteDepartment'])
        ->middleware('can:delete,'.Department::class.',department');
});
