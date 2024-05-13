<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BuisnessUserRole extends Seeder{

      public function run()
      {
          if (\App\BusinessRole::count() > 0) {
             return;
          }

            DB::table('business_users_role')->insert([
               'user_id' => 1,
               'business_id'=>1,
               'role_id'=>1
            ]);
      }
}
