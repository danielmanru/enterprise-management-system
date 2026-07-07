<?php

use App\Http\Controllers\BranchController;
use App\Models\Branch;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('branches')->group(function () {
    Route::post('/{company}', [BranchController::class, 'storeBranch'])
        ->middleware('can:create,'.Branch::class.',company');
    Route::get('/{branch}', [BranchController::class, 'getBranchById'])
        ->middleware('can:view,'.Branch::class.",branch,'view_branch'");
    Route::get('/{branch}/positions/count', [BranchController::class, 'countBranchPositions'])
        ->middleware('can:view,'.Branch::class.",branch,'view_branch'");
    Route::get('/{branch}/employees/count', [BranchController::class, 'countBranchEmployees'])
        ->middleware('can:view,'.Branch::class.",branch,'view_branch'");
    Route::get('/{branch}/company', [BranchController::class, 'getBranchCompany'])
        ->middleware('can:view,'.Branch::class.",branch,'view_branch'");
    Route::get('/{branch}/departments', [BranchController::class, 'getBranchDepartments'])
        ->middleware('can:view,'.Branch::class.",branch,'view_branch_departments'");
    Route::get('/{branch}/positions', [BranchController::class, 'getBranchPositions'])
        ->middleware('can:view,'.Branch::class.",branch,'view_branch_positions'");
    Route::get('/{branch}/employees', [BranchController::class, 'getBranchEmployees'])
        ->middleware('can:view,'.Branch::class.",branch,'view_branch_employees'");
    Route::put('/{branch}', [BranchController::class, 'updateBranch'])
        ->middleware('can:update,'.Branch::class.',branch');
    Route::delete('/{branch}', [BranchController::class, 'deleteBranch'])
        ->middleware('can:delete,'.Branch::class.',branch');
});
