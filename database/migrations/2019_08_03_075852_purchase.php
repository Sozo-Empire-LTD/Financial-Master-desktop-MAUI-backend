<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Purchase extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('shop_id');
            $table->string('slug');
            $table->float('amount');
            $table->integer('seller_id')->nullable();
            $table->string('supplier')->default('Default Supplier');
            $table->enum('status', config('constants.SALES_STATUS'))->default('paid');
            $table->enum('type', config('constants.TYPES'))->default('NORMAL')->nullable();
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
        Schema::dropIfExists('purchases');
    }
}
