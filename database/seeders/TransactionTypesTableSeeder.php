<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionTypesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Insert 'asset' transaction type
        DB::table('transaction_types')->insert([
            'name' => 'asset',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Insert 'liability' transaction type
        DB::table('transaction_types')->insert([
            'name' => 'liability',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
