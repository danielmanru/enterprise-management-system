<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserPersonalInformation;
use Illuminate\Database\Seeder;

class UserPersonalInformationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::doesntHave('user_personal_information')->each(function (User $user) {
            UserPersonalInformation::factory()->create([
                'user_id' => $user->id,
            ]);
        });
    }
}
