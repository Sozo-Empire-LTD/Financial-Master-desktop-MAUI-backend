<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UserPermissionSeeder extends Seeder{

      public function run()
      {

          if (\App\UserPermission::count() > 0) {
             return;
          }

            $faker = Faker\Factory::create();
            $date = new \DateTime();
            foreach(\App\Permission::all() as $permission){
                DB::table('users_permissions')->insert([
                   'user_id' => 1,
                   'permission_id'=>$permission->id,
                   'business_id'=>1
                ]);
            }
      }
}
