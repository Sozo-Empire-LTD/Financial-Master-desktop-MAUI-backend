<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id(); // Primary key for services
            $table->string('name'); // Service name
            $table->text('description')->nullable(); // Optional description
            $table->unsignedBigInteger('business_id'); // Business ID (no foreign key constraint)
            $table->decimal('cost', 10, 2)->nullable(); // Optional cost
            $table->decimal('price', 10, 2); // Service price
            $table->unsignedBigInteger('created_by'); // User who created the service (no foreign key constraint)
            $table->timestamps(); // Created and updated timestamps
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('services');
    }
}

