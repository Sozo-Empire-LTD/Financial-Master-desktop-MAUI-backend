<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ShopProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('code')->nullable();
            $table->float('price');
            $table->integer('category_id');
            $table->integer('quantity')->nullable();
            $table->text('description')->nullable();
            $table->text('location')->nullable();
            $table->string('slug');
            $table->integer('requires_stock')->default(0);
            $table->string('image')->nullable();
            $table->string('whole_sale_qty')->nullable();
            $table->string('whole_sale_price')->nullable();
            $table->integer('shop_id');
            $table->integer('logged_by');
            $table->enum('signal', [21, 10, 5, 3, 1])->nullable();
            $table->integer('min')->nullable();
            $table->integer('max')->nullable();
            $table->timestamp('deleted_at')->nullable();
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
        Schema::dropIfExists('shop_items');
    }
}
