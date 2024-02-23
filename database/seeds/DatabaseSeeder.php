<?php

// use Database\Seeds\InventoryCategoriesSeeder;
// use Database\Seeds\TransactionTypesTableSeeder;
// use Database\Seeds\CurrencySeeder;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        //  $this->call(AdminSeeder::class);
        // $this->call(PermissionGroupSeeder::class);
        // $this->call(PermissionSeeder::class);
        // $this->call(CurrencySeeder::class);
        $this->call(InventoryCategoriesSeeder::class);   
        $this->call(TransactionTypesTableSeeder::class);
       
        //  $this->call(RolesSeeder::class);
        //  $this->call(BuisnessSeeder::class);
        //  $this->call(BuisnessTypeSeeder::class);
        //  $this->call(RolesPermissionSeeder::class);
        //  $this->call(BuisnessUserRole::class);
        //  $this->call(BuisnessUser::class);
        //  $this->call(UserPermissionSeeder::class);
        //  $this->call(TransactionTypeSeeder::class);
    }
}
