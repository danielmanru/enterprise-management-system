<?php

namespace Database\Seeders;

use App\Data\DepartmentData;
use App\Models\Company;
use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departmentData = DepartmentData::get();

        Company::all()->each(function ($company) use ($departmentData) {

            foreach ($departmentData as $dept) {

                $mainDepartment = Department::factory()->create([
                    'company_id' => $company->id,
                    'branch_id' => null,
                    'name' => $dept->name,
                    'code' => $dept->code,
                    'main_department_id' => null,
                ]);

                if (! empty($dept->sub_departments)) {
                    foreach ($dept->sub_departments as $subDept) {
                        Department::factory()->create([
                            'company_id' => $company->id,
                            'branch_id' => null,
                            'name' => $subDept->name,
                            'code' => $subDept->code,
                            'main_department_id' => $mainDepartment->id,
                        ]);
                    }
                }
            }

            $company->branches()->each(function ($branch) use ($company, $departmentData) {

                foreach ($departmentData as $dept) {

                    if (! in_array($dept->code, ['HR', 'FIN', 'OPS', 'SAL'])) {
                        continue;
                    }

                    $mainDepartment = Department::factory()->create([
                        'company_id' => $company->id,
                        'branch_id' => $branch->id,
                        'name' => $dept->name,
                        'code' => $dept->code,
                        'main_department_id' => null,
                    ]);

                    if (! empty($dept->sub_departments)) {
                        foreach ($dept->sub_departments as $subDept) {
                            Department::factory()->create([
                                'company_id' => $company->id,
                                'branch_id' => $branch->id,
                                'name' => $subDept->name,
                                'code' => $subDept->code,
                                'main_department_id' => $mainDepartment->id,
                            ]);
                        }
                    }
                }
            });
        });
    }
}
