<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserWorkExperience>
 */
class UserWorkExperienceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startYear = $this->faker->numberBetween(2000, now()->year - 2);
        $endYear = $this->faker->numberBetween($startYear + 1, now()->year);

        return [
            'user_id' => User::factory(),
            'position' => $this->faker->jobTitle(),
            'company' => $this->faker->company(),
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
            'letter_of_employment_public_id' => 'employment-dummy',
        ];
    }
}
