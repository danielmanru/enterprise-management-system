<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // UserSeeder::class,
            CompanySeeder::class,
            BranchSeeder::class,
            DepartmentSeeder::class,
            PositionSeeder::class,
            EmployeeSeeder::class,
            RoleSeeder::class,
            UserCompanyAccessAndRolesSeeder::class,
            UserSeeder::class,
            UserPersonalInformationSeeder::class,
            UserEducationSeeder::class,
            UserWorkExperienceSeeder::class,
        ]);
    }
}
