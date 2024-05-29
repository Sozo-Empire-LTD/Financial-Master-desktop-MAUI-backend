<?php

namespace Database\Seeders;

use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionGroupSeeder extends Seeder
{
    public function run()
    {
        if (\App\PermissionGroup::count() > 0) {
            return;
        }

        $faker = Factory::create();
        $date = new \DateTime();
        foreach (config('constants.PERMISSION_GROUPS') as $group) {
            DB::table('permission_group')->insert([
               'id' => $group['id'],
               'name' => $group['name'],
            ]);
        }
    }
}
