<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAllowCompaniesColumnInBusinessAllowTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('business_allow', function (Blueprint $table) {
            $table->enum('allow_companies_debts', ['YES', 'NO'])->default('NO')->after('stock_borrow');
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
            $table->dropColumn('allow_companies_debts');
        });
    }
}
