<?php

namespace Database\Seeders;

use App\BusinessReport;
use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReportSettings extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        if (BusinessReport::count() > 0) {
            return;
        }

        $faker = Factory::create();
        $date = new \DateTime();
        foreach (config('constants.FREQUENCY') as $interval) {
            DB::table('business_report')->insert([
                'name' => $interval,
                'created_at' => $faker->date('Y-m-d h:i:s', 'now'),
                'updated_at' => $faker->date('Y-m-d h:i:s', 'now'),
            ]);
        }
    }
}
