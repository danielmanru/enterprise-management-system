<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserEducation>
 */
class UserEducationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startYear = $this->faker->numberBetween(2000, 2018);
        $endYear = $this->faker->numberBetween($startYear + 1, min($startYear + 6, now()->year));

        return [
            'user_id' => User::factory(),
            'school' => $this->faker->company().' University',
            'degree' => $this->faker->randomElement([
                'senior_high_school',
                'vocational_high_school',
                'bachelor’s_degree',
                'master’s_degree',
                'doctoral_degree',
            ]),
            'field_of_study' => $this->faker->randomElement([
                'Computer Science',
                'Business Administration',
                'Accounting',
                'Information Technology',
                'Management',
                'Engineering',
            ]),
            'start_month' => $this->faker->randomElement([
                'january', 'february', 'march', 'april', 'may', 'june',
                'july', 'august', 'september', 'october', 'november', 'december',
            ]),
            'start_year' => $startYear,
            'end_month' => $this->faker->randomElement([
                'january', 'february', 'march', 'april', 'may', 'june',
                'july', 'august', 'september', 'october', 'november', 'december',
            ]),
            'end_year' => $endYear,
            'grade' => $this->faker->randomFloat(2, 2.5, 4.0),
            'education_certificate_public_id' => 'ijazah-dummy',
        ];
    }
}
