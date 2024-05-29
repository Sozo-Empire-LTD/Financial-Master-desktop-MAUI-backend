<?php

namespace Database\Seeders;

use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class BuisnessSeeder extends Seeder
{
    public function run()
    {
        if (\App\Business::count() > 0) {
            return;
        }

        $faker = Factory::create();
        $date = new \DateTime();
        DB::table('business')->insert([
            'name' => env('APP_NAME', 'Laravel'),
            'short_name' => env('APP_NAME', 'Laravel'),
            'website'=>route('home'),
            'phone'=>'67777777',
            'email'=>'admin@gmail.com',
            'address'=>'Molyko Buea',
            'logo'=>url('assets') . '/images/logo-light.png',
            'logged_by'=>'1',
            'slug' => str_replace('/', '', Hash::make('john' . $date->format('Y-m-d H:i:s'))),
            'business_type'=>'1',
            'created_at' => $faker->date('Y-m-d h:i:s', 'now'),
            'updated_at' => $faker->date('Y-m-d h:i:s', 'now'),
        ]);
    }
}
