<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder{

      public function run()
      {

          if (\App\Permission::count() > 0) {
              DB::statement("TRUNCATE permission;");
          }

            $faker = Faker\Factory::create();
            $date = new \DateTime();
            foreach(config('constants.PERMISSION_GROUPS') as $group){
                if($group['id'] >= 7){
                    DB::table('permission')->insert([
                       'name' => 'See '.$group['name'],
                       'slug' =>  strtolower('see_'.$group['name']),
                       'permission_group_id' => $group['id'],
                    ]);

                    DB::table('permission')->insert([
                       'name' => 'Create '.$group['name'],
                       'slug' =>  strtolower('Create_'.$group['name']),
                       'permission_group_id' => $group['id'],
                    ]);
                    DB::table('permission')->insert([
                       'name' => 'Update '.$group['name'],
                       'slug' =>  strtolower('Update_'.$group['name']),
                       'permission_group_id' => $group['id'],
                    ]);
                    DB::table('permission')->insert([
                       'name' => 'Delete '.$group['name'],
                       'slug' =>  strtolower('Delete_'.$group['name']),
                       'permission_group_id' => $group['id'],
                    ]);

                }else{
                    foreach(config('constants.COMMON_PERMISSION') as $pem){
                        DB::table('permission')->insert([
                           'name' => $pem." ".$group['name'],
                           'slug' =>  strtolower($pem."_".$group['name']),
                           'permission_group_id' => $group['id'],
                        ]);
                    }
                }
            }

      }
}
