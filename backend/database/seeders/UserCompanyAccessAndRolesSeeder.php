<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Role;
use App\Models\UserCompanyAccess;
use App\Models\UserCompanyRole;
use Illuminate\Database\Seeder;

class UserCompanyAccessAndRolesSeeder extends Seeder
{
    public function run(): void
    {
        $roles = Role::whereIn('name', [
            'USER',
            'HR_ADMIN',
            'IT_ADMIN',
        ])->get()->keyBy('name');

        Company::all()->each(function (Company $company) use ($roles) {

            $company->departments()
                ->whereNull('branch_id')
                ->whereNull('main_department_id') // MAIN department
                ->whereIn('code', ['HR', 'IT'])
                ->with('subDepartments.employees.position')
                ->each(function ($mainDepartment) use ($roles) {

                    $employees = $mainDepartment->subDepartments->isNotEmpty()
                        ? $mainDepartment->subDepartments->flatMap->employees
                        : $mainDepartment->employees;

                    $employees->each(function ($employee) use ($mainDepartment, $roles) {

                        Company::all()->each(function (Company $targetCompany) use (
                            $employee,
                            $mainDepartment,
                            $roles
                        ) {

                            $isDefault = $employee->company_id === $targetCompany->id;

                            if ($mainDepartment->code === 'HR') {
                                $this->attachAccessAndRoles(
                                    $employee,
                                    $targetCompany,
                                    $isDefault,
                                    [$roles['HR_ADMIN'], $roles['USER']]
                                );
                            }

                            if (
                                $mainDepartment->code === 'IT' &&
                                $employee->position?->name === 'IT Manager'
                            ) {
                                $this->attachAccessAndRoles(
                                    $employee,
                                    $targetCompany,
                                    $isDefault,
                                    [$roles['IT_ADMIN'], $roles['USER']]
                                );
                            }
                        });
                    });
                });
        });
    }

    private function attachAccessAndRoles(
        $employee,
        $company,
        bool $isDefault,
        array $roles
    ): void {
        $userCompanyAccess = UserCompanyAccess::factory()->create([
            'user_id' => $employee->user_id,
            'company_id' => $company->id,
            'is_default' => $isDefault,
        ]);

        foreach ($roles as $role) {

            if ($role->name === 'USER' && ! $isDefault) {
                continue;
            }

            UserCompanyRole::factory()->create([
                'user_company_access_id' => $userCompanyAccess->id,
                'role_id' => $role->id,
            ]);
        }
    }
}
