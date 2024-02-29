<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class UpdateInventoryCategories extends Migration
{
    public function up()
    {
        // Check if the index exists before trying to drop it
        $indexExists = DB::select("SHOW INDEX FROM inventory_categories WHERE Key_name = 'inventory_categories_slug_type_unique'");

        if (!empty($indexExists)) {
            Schema::table('inventory_categories', function (Blueprint $table) {
                // Drop the unique constraint on the slug and type columns
                $table->dropUnique('inventory_categories_slug_type_unique');
            });
        }

        // Remove the entries as per your requirements
        DB::table('inventory_categories')->where('slug', 'tax')->where('type', 'liability')->delete();
        DB::table('inventory_categories')->where('slug', 'salaries_bonuses')->where('type', 'expense')->delete();
        DB::table('inventory_categories')->where('slug', 'bad_debt_expenses')->where('type', 'expense')->delete();
        DB::table('inventory_categories')->where('slug', 'interest_income')->where('type', 'income')->delete();
        DB::table('inventory_categories')->where('slug', 'depreciation')->where('type', 'expense')->update(['type' => 'liability']);
        DB::table('inventory_categories')->where('slug', 'bad_debt_expenses')->where('type', 'expense')->delete();
        DB::table('inventory_categories')->where('slug', 'employee_benefits')->where('type', 'expense')->update(['type' => 'liability']);
    }

    public function down()
    {
        // Revert the changes if needed
    }
}
