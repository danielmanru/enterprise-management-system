<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserPersonalInformation>
 */
class UserPersonalInformationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'date_of_birth' => $this->faker->dateTimeBetween('-55 years', '-18 years')->format('Y-m-d'),
            'id_card_number' => $this->faker->unique()->numerify('################'),
            'marital_status' => $this->faker->randomElement(['single', 'married']),
            'address' => $this->faker->address(),
            'phone_number' => $this->faker->unique()->numerify('08##########'),
            'emergency_contact' => $this->faker->unique()->numerify('08##########'),
            'profile_picture_public_id' => 'avatar-dummy',
        ];
    }
}
