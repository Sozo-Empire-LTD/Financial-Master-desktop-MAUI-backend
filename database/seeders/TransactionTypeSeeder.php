<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class TransactionTypeSeeder extends Seeder{

      public function run()
      {
          if (\App\TransactionType::count() > 0) {
              DB::statement("TRUNCATE transaction_types;");
          }

          $faker = Faker\Factory::create();
          foreach(config('constants.TRANSACTION_TYPE') as $type){
                DB::table('transaction_types')->insert([
                    'name' => $type,
                    'created_at' => $faker->date('Y-m-d h:i:s', 'now'),
                    'updated_at' => $faker->date('Y-m-d h:i:s', 'now')
                ]);
          }
      }
}
