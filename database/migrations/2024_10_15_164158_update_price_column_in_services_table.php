<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdatePriceColumnInServicesTable extends Migration
{
    public function up()
    {
        Schema::table('services', function (Blueprint $table) {
            // Change the price column to LONGTEXT to hold multiple values
            $table->longText('price')->change();
            // If using JSON format, and your database supports JSON, you can also do:
            // $table->json('price')->change();
        });
    }

    public function down()
    {
        Schema::table('services', function (Blueprint $table) {
            // Revert back to original column type, for example, if it was a DECIMAL:
            $table->decimal('price', 8, 2)->change();
        });
    }
}
