<?php

namespace Database\Seeders;

use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionTypeSeeder extends Seeder
{
    public function run()
    {
        if (\App\TransactionType::count() > 0) {
            DB::statement('TRUNCATE transaction_types;');
        }

        $faker = Factory::create();
        foreach (config('constants.TRANSACTION_TYPE') as $type) {
            DB::table('transaction_types')->insert([
                'name' => $type,
                'created_at' => $faker->date('Y-m-d h:i:s', 'now'),
                'updated_at' => $faker->date('Y-m-d h:i:s', 'now'),
            ]);
        }
    }
}
