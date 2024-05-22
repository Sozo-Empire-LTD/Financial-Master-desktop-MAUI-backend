<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Categories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('name');
            $table->text('name_fr')->nullable();
            $table->text('description_fr')->nullable();
            $table->text('business_id');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->integer('category_id')->nullable();
            $table->enum('type', ['income', 'expense', 'product']);
            $table->string('image_name')->nullable();
            $table->integer('logged_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('categories');
    }
}
