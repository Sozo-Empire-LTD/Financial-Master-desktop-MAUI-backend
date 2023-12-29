<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStartEndWeekToBusinessTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('business', function (Blueprint $table) {
            $table->unsignedInteger('startWeek')->default(1); // Default value is 1, assuming Monday is the start of the week
            $table->unsignedInteger('endWeek')->default(7); // Default value is 7, assuming Sunday is the end of the week
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('business', function (Blueprint $table) {
            $table->dropColumn('startWeek');
            $table->dropColumn('endWeek');
        });
    }
}
