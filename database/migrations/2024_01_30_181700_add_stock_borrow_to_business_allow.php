<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStockBorrowToBusinessAllow extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('business_allow', function (Blueprint $table) {
            $table->enum('stock_borrow', ['YES', 'NO'])->default('NO')->after('rate_change');
            // Replace 'existing_column_name' with the column after which you want to add 'stock_borrow'
            // The default method is used to set the default value
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('business_allow', function (Blueprint $table) {
            $table->dropColumn('stock_borrow');
        });
    }
}
