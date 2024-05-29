<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CurrencySeeder extends Seeder
{
    public function run()
    {
        // Check if records already exist, and return if they do
        if (\App\Currency::count() > 0) {
            return;
        }

        // Seed data for the currency table
        $currencies = [
            ['name' => 'XAF', 'rate' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'NGN', 'rate' => 1.60, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'USD', 'rate' => 0.0017, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'EUR', 'rate' => 0.0015, 'created_at' => now(), 'updated_at' => now()],
        ];

        // Insert data into the currency table
        foreach ($currencies as $currency) {
            DB::table('currency')->insert($currency);
        }
    }
}
