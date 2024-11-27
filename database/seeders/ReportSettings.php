<?php

namespace Database\Seeders;

use App\ScheduledReport;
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
        if (ScheduledReport::count() > 0) {
            return;
        }

        $faker = Factory::create();
        $date = new \DateTime();
        foreach (config('constants.FREQUENCY') as $interval) {
            DB::table('scheduled_report')->insert([
                'name' => $interval,
                'created_at' => $faker->date('Y-m-d h:i:s', 'now'),
                'updated_at' => $faker->date('Y-m-d h:i:s', 'now'),
            ]);
        }
    }
}
