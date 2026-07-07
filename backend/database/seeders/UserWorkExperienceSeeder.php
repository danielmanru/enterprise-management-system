<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserWorkExperience;
use Illuminate\Database\Seeder;

class UserWorkExperienceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::all()->each(function (User $user) {

            $existingCount = UserWorkExperience::where('user_id', $user->id)->count();

            if ($existingCount >= 5) {
                return;
            }

            $toCreate = rand(1, 5 - $existingCount);

            UserWorkExperience::factory()
                ->count($toCreate)
                ->create([
                    'user_id' => $user->id,
                ]);
        });
    }
}
