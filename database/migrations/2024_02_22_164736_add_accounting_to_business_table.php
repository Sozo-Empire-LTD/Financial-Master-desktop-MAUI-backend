<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAccountingToBusinessTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('business_allow', function (Blueprint $table) {
            $table->enum('accounting', ['YES', 'NO'])->default('NO')->after('allow_companies_debts');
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
            $table->dropColumn('accounting');
        });
    }
}
