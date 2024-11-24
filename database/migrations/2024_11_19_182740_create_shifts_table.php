<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShiftsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('shifts', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->unsignedBigInteger('business_id'); // Foreign key to businesses table

            // Morning Shift
            $table->time('morning_start')->nullable(); // Start time for morning shift
            $table->time('morning_end')->nullable();   // End time for morning shift

            // Afternoon Shift
            $table->time('afternoon_start')->nullable(); // Start time for afternoon shift
            $table->time('afternoon_end')->nullable();   // End time for afternoon shift

            // Night Shift
            $table->time('night_start')->nullable(); // Start time for night shift
            $table->time('night_end')->nullable();   // End time for night shift

            $table->timestamps(); // Created at and updated at timestamps

           
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('shifts');
    }
}
