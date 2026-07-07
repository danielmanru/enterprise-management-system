<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserEducation;
use Illuminate\Database\Seeder;

class UserEducationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::all()->each(function (User $user) {

            $existingCount = UserEducation::where('user_id', $user->id)->count();

            if ($existingCount >= 5) {
                return;
            }

            $toCreate = rand(1, 5 - $existingCount);

            UserEducation::factory()
                ->count($toCreate)
                ->create([
                    'user_id' => $user->id,
                ]);
        });
    }
}
