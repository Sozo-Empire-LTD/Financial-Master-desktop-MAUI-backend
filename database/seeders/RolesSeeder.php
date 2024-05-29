<?php

namespace Database\Seeders;

use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
{
    public function run()
    {

        if (\App\Roles::count() > 0) {
            return;
        }

        $faker = Factory::create();
        $date = new \DateTime();
        foreach (config('constants.ROLES') as $role) {
            DB::table('roles')->insert([
               'name' => $role,
               'logged_by'=>1,
               'slug' => strtolower($role),
               'business_id'=>1,
            ]);
        }
    }
}
