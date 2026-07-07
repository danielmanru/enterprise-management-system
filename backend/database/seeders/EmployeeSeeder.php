<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        Company::all()->each(function (Company $company) {

    $company->departments()
        ->whereNull('branch_id')
        ->whereNull('main_department_id')
        ->with('subDepartments.positions')
        ->each(function ($mainDepartment) use ($company) {

            if ($mainDepartment->subDepartments->isNotEmpty()) {
                $mainDepartment->subDepartments->each(function ($subDepartment) use ($company) {
                    $this->seedEmployees(
                        $company,
                        null,
                        $subDepartment
                    );
                });
            }


            $this->seedEmployees(
                $company,
                null,
                $mainDepartment
            );
        });

    $company->branches()->each(function ($branch) use ($company) {

        $branch->departments()
            ->whereNull('main_department_id')
            ->with('subDepartments.positions')
            ->each(function ($mainDepartment) use ($company, $branch) {


                if ($mainDepartment->subDepartments->isNotEmpty()) {
                    $mainDepartment->subDepartments->each(function ($subDepartment) use ($company, $branch) {
                        $this->seedEmployees(
                            $company,
                            $branch->id,
                            $subDepartment
                        );
                    });
                }

  
                $this->seedEmployees(
                    $company,
                    $branch->id,
                    $mainDepartment
                );
            });
    });
});

    }

    private function seedEmployees($company, $branchId, $department): void
    {
        $department->positions()->each(function ($position) use ($company, $branchId, $department) {
            $user = User::factory()->create();

            Employee::factory()->create([
                'user_id' => $user->id,
                'company_id' => $company->id,
                'branch_id' => $branchId,
                'department_id' => $department->id,
                'position_id' => $position->id,

            ]);
        });
    }
}
