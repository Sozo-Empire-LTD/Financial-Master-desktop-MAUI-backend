<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExpensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->integer('expenses_category');
            $table->integer('amount');
            $table->string('comment');
            $table->string('title')->nullable();
            $table->integer('business_id');
            $table->integer('logged_by');
            $table->string('slug');
            $table->enum('status', config('constants.EXPENSES_STATUS'))->default('spent');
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
        Schema::dropIfExists('expenses');
    }
}
