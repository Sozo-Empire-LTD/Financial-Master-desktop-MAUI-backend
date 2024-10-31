<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('sales_service', function (Blueprint $table) {
            $table->integer('duration_value')->after('duration')->nullable()->comment('Number of units for duration');
        });
    }

    public function down()
    {
        Schema::table('sales_service', function (Blueprint $table) {
            $table->dropColumn('duration_value');
        });
    }

};
