<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemovePriceLocationDurationsFromServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['price', 'location', 'locations', 'durations']);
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
            // You need to redefine the columns if you want to rollback
            $table->decimal('price', 8, 2)->nullable(); // Adjust precision as necessary
            $table->string('location')->nullable(); // Adjust type as necessary
            $table->string('locations')->nullable(); // Adjust type as necessary
            $table->string('durations')->nullable(); // Adjust type as necessary
        });
    }
}
