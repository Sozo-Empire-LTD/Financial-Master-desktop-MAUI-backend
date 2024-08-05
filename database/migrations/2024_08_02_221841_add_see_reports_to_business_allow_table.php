<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSeeReportsToBusinessAllowTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('business_allow', function (Blueprint $table) {
            $table->enum('see_reports', ['YES', 'NO'])->default('NO')->after('stock_borrow');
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
            $table->dropColumn('see_reports');
        });
    }
}
