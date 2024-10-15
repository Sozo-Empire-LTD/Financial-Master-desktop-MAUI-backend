<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDetailsToSalesServiceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales_service', function (Blueprint $table) {
            $table->string('location')->nullable(); // Adding location
            $table->string('duration')->nullable(); // Adding duration
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sales_service', function (Blueprint $table) {
            $table->dropColumn(['location', 'duration', 'start_date', 'end_date']);
        });
    }
}
