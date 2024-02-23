<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InventoryCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            ['name' => 'Taxes', 'slug' => 'tax', 'description' => 'Taxes', 'type' => 'liability'],
            ['name' => 'Wages', 'slug' => 'wages', 'description' => 'Wages', 'type' => 'liability'],
            ['name' => 'Long term Debts', 'slug' => 'l_debts', 'description' => 'Long term Debts', 'type' => 'liability'],
            ['name' => 'Short term Debts', 'slug' => 's_debts', 'description' => 'Short term Debts', 'type' => 'liability'],
            ['name' => 'Operating Expenses', 'slug' => 'v_liabilities', 'description' => 'Operating Expenses', 'type' => 'liability'],
            ['name' => 'Others', 'slug' => 'others', 'description' => 'Others', 'type' => 'liability'],

            ['name' => 'Prepaid Expenses', 'slug' => 'prepaid', 'description' => 'Prepaid Expenses', 'type' => 'asset'],
            ['name' => 'Property, Plant, Equipment', 'slug' => 'pp$e', 'description' => 'Property, Plant, Equipment', 'type' => 'asset'],
            ['name' => 'Long term Investment', 'slug' => 'l_investment', 'description' => 'Long term Investment', 'type' => 'asset'],
            ['name' => 'Short term Investment', 'slug' => 's_investment', 'description' => 'Short term Investment', 'type' => 'asset'],
            ['name' => 'Intangible Assets', 'slug' => 'v_assets', 'description' => 'Intangible Assets', 'type' => 'asset'],
        ];

        // Loop through the categories and insert them into the database
        foreach ($categories as $category) {
            DB::table('inventory_categories')->insert($category);
        }
    }
}
