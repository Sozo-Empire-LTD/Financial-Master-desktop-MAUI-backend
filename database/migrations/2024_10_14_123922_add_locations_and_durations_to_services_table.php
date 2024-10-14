<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLocationsAndDurationsToServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('services', function (Blueprint $table) {
            // Add locations and durations columns, storing multiple strings in JSON format
            $table->json('locations')->nullable(); // Stores an array of strings in JSON format
            $table->json('durations')->nullable(); // Stores an array of strings in JSON format
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('services', function (Blueprint $table) {
            // Remove the locations and durations columns
            $table->dropColumn(['locations', 'durations']);
        });
    }
}
