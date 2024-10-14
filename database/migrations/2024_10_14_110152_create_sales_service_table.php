<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesServiceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sales_service', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sales_id');  // Reference to sales table
            $table->unsignedBigInteger('service_id'); // Reference to service table
            $table->decimal('price', 10, 2);         // Price column (decimal)
            $table->float('percentage');             // Percentage column (float)
            $table->string('offline', 191)->collation('utf8mb4_unicode_ci'); // Offline column (VARCHAR 191)
            $table->timestamps();                   // Created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sales_service');
    }
}
