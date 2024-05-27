<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\BusinessReport;
use Faker\Factory;
use Illuminate\Support\Facades\DB;

class IntervalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        if (BusinessReport::count() > 0) {
            return;
        }

        $faker = Factory::create();
        $date = new \DateTime();
        foreach (config('constants.FREQUENCY') as $interval) {
            DB::table('business_reports')->insert([
                'name' => $interval,
                'created_at' => $faker->date('Y-m-d h:i:s', 'now'),
                'updated_at' => $faker->date('Y-m-d h:i:s', 'now')
            ]);
        }
    }
}
