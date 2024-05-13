<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BuisnessUser extends Seeder{

      public function run()
      {
          if (\App\BusinessUser::count() > 0) {
              return;
          }

            $faker = Faker\Factory::create();
            DB::table('business_users')->insert([
               'user_id' => 1,
               'business_id'=>1,
               'status'=>"active",
               'logged_by'=>1,
                'created_at' => $faker->date('Y-m-d h:i:s', 'now'),
                'updated_at' => $faker->date('Y-m-d h:i:s', 'now')
            ]);
      }
}
