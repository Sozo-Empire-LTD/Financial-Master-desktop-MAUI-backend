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
            ['name' => 'XAF', 'rate' => 1, 'date_created' => now(), 'date_edited' => now()],
            ['name' => 'NGN', 'rate' => 1.60, 'date_created' => now(), 'date_edited' => now()],
            ['name' => 'USD', 'rate' => 0.0017, 'date_created' => now(), 'date_edited' => now()],
            ['name' => 'EUR', 'rate' => 0.0015, 'date_created' => now(), 'date_edited' => now()],
        ];

        // Insert data into the currency table
        foreach ($currencies as $currency) {
            DB::table('currency')->insert($currency);
        }
    }
}
