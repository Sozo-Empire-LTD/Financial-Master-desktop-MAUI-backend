<?php

namespace Database\Seeders;

use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserPermissionSeeder extends Seeder
{
    public function run()
    {

        if (\App\UserPermission::count() > 0) {
            return;
        }

        $faker = Factory::create();
        $date = new \DateTime();
        foreach (\App\Permission::all() as $permission) {
            DB::table('users_permissions')->insert([
               'user_id' => 1,
               'permission_id'=>$permission->id,
               'business_id'=>1,
            ]);
        }
    }
}
