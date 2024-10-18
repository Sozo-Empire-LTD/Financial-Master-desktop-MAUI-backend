<?php


namespace Database\Seeders;

use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BuisnessTypeSeeder extends Seeder
{
    public function run()
    {
        $faker = Factory::create();

        foreach (config('constants.BUSINESS_TYPE') as $type) {
            DB::table('business_types')->updateOrInsert(
                ['name' => $type], // Check if the type already exists
                [
                    'logged_by' => 1,
                    'updated_at' => $faker->date('Y-m-d h:i:s', 'now'),
                    'created_at' => now(), // If a new entry is inserted, set the created_at
                ]
            );
        }
    }
}

