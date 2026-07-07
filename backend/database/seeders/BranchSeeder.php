<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Company::all()->each(function ($company) {
            Branch::factory(20)->create([
                'company_id' => $company->id,
                'name' => new Sequence(fn (Sequence $sequence) => $company->name.' '.$sequence->index + 1),
            ]);
        });
    }
}
