<?php

namespace Database\Factories;

use App\Models\Role;
use App\Models\UserCompanyAccess;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserCompanyRole>
 */
class UserCompanyRoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // 'user_company_access_id' => UserCompanyAccess::factory(),
            // 'role_id' => Role::factory(),
        ];
    }
}
