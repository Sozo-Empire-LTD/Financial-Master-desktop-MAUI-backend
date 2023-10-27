<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class Sales extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('shop_id');
            $table->integer('agent_id');
            $table->string('slug');
            $table->integer('client_id')->nullable();
            $table->enum('type', config('constants.TYPES'))->default('NORMAL')->nullable();
            $table->string('client_name')->default('Default Client');
            $table->float('amount');
            $table->enum('status', config('constants.SALES_STATUS'))->default('awaiting approval');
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
        Schema::dropIfExists('sales');
    }
}
