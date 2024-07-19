<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateQuantityColumnInSalesProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales_product', function (Blueprint $table) {
            // Change the 'quantity' column to handle decimal values
            $table->decimal('quantity', 8, 2)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sales_product', function (Blueprint $table) {
            // Revert the 'quantity' column back to its original type
            // Assuming it was an integer before
            $table->integer('quantity')->change();
        });
    }
}
