<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder{

      public function run()
      {
          if (\App\User::count() > 0) {
                return;
            }

          $faker = Faker\Factory::create();
          $date = new \DateTime();
          DB::table('users')->insert([
             'first_name' => 'John',
             'last_name' => 'Doe',
             'email' => 'sozoempire@financialmaster.app',
             'phone' => '67777777',
             'photo' => 'default.png',
             'address' => 'NY 12345, Street 7',
             'root'=> 's_admin',
             'slug' => Hash::make('john'.$date->format('Y-m-d H:i:s')),
             'password' => Hash::make('12345678'),
             'status'=>'active',
              'created_at' => $faker->date('Y-m-d h:i:s', 'now'),
              'updated_at' => $faker->date('Y-m-d h:i:s', 'now')
          ]);
      }
}
