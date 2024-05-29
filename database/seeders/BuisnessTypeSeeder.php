<?php

namespace Database\Seeders;

use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BuisnessTypeSeeder extends Seeder
{
    public function run()
    {
        if (\App\BusinessType::count() > 0) {
            return;
        }

        $faker = Factory::create();
        $date = new \DateTime();
        foreach (config('constants.BUSINESS_TYPE') as $type) {
            DB::table('business_types')->insert([
                'name' => $type,
                'logged_by' => 1,
                'created_at' => $faker->date('Y-m-d h:i:s', 'now'),
                'updated_at' => $faker->date('Y-m-d h:i:s', 'now'),
            ]);
        }
    }
}
