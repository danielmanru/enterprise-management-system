<?php

namespace Database\Seeders;

use App\Data\DepartmentData;
use App\Models\Department;
use App\Models\Position;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $departmentData = collect(DepartmentData::get());

        Department::all()->each(function (Department $department) use ($departmentData) {

            $mainDeptData = $departmentData->firstWhere('code', $department->code)
                ?? $departmentData->first(function ($dept) use ($department) {
                    return collect($dept->sub_departments ?? [])
                        ->pluck('code')
                        ->contains($department->code);
                });

            if (! $mainDeptData) {
                return;
            }

            if (is_null($department->main_department_id)) {
                foreach ($mainDeptData->positions as $position) {
                    Position::factory()->create([
                        'department_id' => $department->id,
                        'name' => $position,
                    ]);
                }

                return;
            }

            $subDeptData = collect($mainDeptData->sub_departments ?? [])
                ->firstWhere('code', $department->code);

            if (! $subDeptData) {
                return;
            }

            foreach ($subDeptData->positions as $position) {
                Position::factory()->create([
                    'department_id' => $department->id,
                    'name' => $position,
                ]);
            }
        });
    }
}
