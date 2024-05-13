<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesPermissionSeeder extends Seeder{

      public function run()
      {

          if (\App\RolePermission::count() > 0) {
              return;
          }

            $faker = Faker\Factory::create();
            $date = new \DateTime();
            foreach(\App\Permission::all() as $permission){
                DB::table('role_permission')->insert([
                   'role_id' => 1,
                   'permission_id'=>$permission->id,
                   'business_id'=>1
                ]);
            }
      }
}
