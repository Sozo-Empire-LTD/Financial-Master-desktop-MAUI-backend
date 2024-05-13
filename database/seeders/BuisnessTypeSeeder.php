<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BuisnessTypeSeeder extends Seeder{

      public function run()
      {
          if (\App\BusinessType::count() > 0) {
              return;
          }

          $faker = Faker\Factory::create();
          $date = new \DateTime();
          foreach(config('constants.BUSINESS_TYPE') as $type){
                DB::table('business_types')->insert([
                    'name' => $type,
                    'logged_by' => 1,
                    'created_at' => $faker->date('Y-m-d h:i:s', 'now'),
                    'updated_at' => $faker->date('Y-m-d h:i:s', 'now')
                ]);
          }
      }
}
