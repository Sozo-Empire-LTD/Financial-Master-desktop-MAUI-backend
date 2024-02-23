<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLiabilitiesTable extends Migration
{
    public function up()
    {
        Schema::create('liabilities', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('description');
            $table->decimal('amount', 10, 2); // Adjust precision and scale as needed
            $table->foreignId('business_id')->constrained('business')->onDelete('cascade');
            $table->date('date_added');
            $table->timestamps();
        });
    }


    public function down()
    {
        Schema::dropIfExists('liabilities');
    }
}
