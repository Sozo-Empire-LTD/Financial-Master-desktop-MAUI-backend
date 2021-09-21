<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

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
            $table->integer('amount');
            $table->integer('seller_id')->nullable();
            $table->enum('signal', [21, 14, 5, 3, 1])->nullable();
            $table->string('expires_on')->nullable();
            $table->integer('min')->nullable();
            $table->string('supplier')->default('Default Supplier');
            $table->enum('status', config('constants.SALES_STATUS'))->default('paid');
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
