<?php

use App\Http\Controllers\CompanyController;
use App\Models\Company;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('companies')->group(function () {
    Route::post('/', [CompanyController::class, 'storeCompany'])
        ->middleware('can:create,'.Company::class);
    Route::get('/{company}', [CompanyController::class, 'getCompanyById'])
        ->middleware('can:view,'.Company::class.",company,'view_company'");
    Route::get('/{company}/branches', [CompanyController::class, 'getCompanyBranches'])
        ->middleware('can:view,'.Company::class.",company,'view_company_branches'");
    Route::get('/{company}/branches/count', [CompanyController::class, 'countCompanyBranches'])
        ->middleware('can:view,'.Company::class.",company,'view_company_branches'");
    Route::get('/{company}/departments', [CompanyController::class, 'getCompanyDepartments'])
        ->middleware('can:view,'.Company::class.",company,'view_company_departments'");
    Route::get('/{company}/departments/count', [CompanyController::class, 'countCompanyDepartments'])
        ->middleware('can:view,'.Company::class.",company,'view_company_departments'");
    // Route::get('/{company}/employees', [CompanyController::class, 'getCompanyEmployees'])
    //     ->middleware('can:view,'.Company::class.",company,'view_company_employees'");
    Route::get('/{company}/employees', [CompanyController::class, 'getEmployeesByCompanyId'])
        ->middleware('can:view,'.Company::class.",company,'view_company_employees'");
    Route::get('/{company}/employees/count', [CompanyController::class, 'countCompanyEmployees'])
        ->middleware('can:view,'.Company::class.",company,'view_company_employees'");
    Route::get('/{company}/positions', [CompanyController::class, 'getCompanyPositions'])
        ->middleware('can:view,'.Company::class.",company,'view_company_positions'");
    Route::get('/{company}/positions/count', [CompanyController::class, 'countCompanyPositions'])
        ->middleware('can:view,'.Company::class.",company,'view_company_employees'");
    Route::put('/{company}', [CompanyController::class, 'updateCompany'])
        ->middleware('can:update,'.Company::class.'company');
    Route::delete('/{company}', [CompanyController::class, 'deleteCompany'])
        ->middleware('can:delete,'.Company::class.'company');
});
