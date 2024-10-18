<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServicePlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('service_plans', function (Blueprint $table) {
            $table->id(); // Automatically creates an auto-incrementing ID
            $table->string('name'); // Column for the service plan name
            $table->string('slug')->unique(); // Unique slug for the service plan
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade'); // Foreign key referencing services table
            $table->string('duration'); // Column for the duration
            $table->string('location'); // Column for the location
            $table->decimal('price', 10, 2); // Column for the price
            $table->timestamps(); // Automatically manages created_at and updated_at timestamps
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('service_plans');
    }
}

