<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Department;
use App\Models\Position;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => (string) $this->faker->unique()->numberBetween(10000000, 99999999),
            'user_id' => User::factory(),
            'company_id' => Company::factory(),
            'branch_id' => null,
            'department_id' => Department::factory(),
            'position_id' => Position::factory(),
            'employee_status' => $this->faker->randomElement([
                'permanent',
                'contract',
                'intern',
            ]),
            'start_date' => $this->faker->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
        ];
    }
}
