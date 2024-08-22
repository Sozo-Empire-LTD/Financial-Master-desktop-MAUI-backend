<?php

use App\Product;
use App\ProductUnit;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductUnitsTableAndPopulate extends Migration
{
    public function up()
    {
        Schema::create('product_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('base_unit')->default('pcs');
            $table->decimal('kg_unit', 10, 4)->default(1);
            $table->decimal('box_unit', 10, 4)->default(1);
            $table->decimal('pcs_unit', 10, 4)->default(1);
            $table->timestamps();
        });

        // Get all existing products
        $products = Product::all();

        // Loop through each product and create a corresponding ProductUnit record
        foreach ($products as $product) {
            ProductUnit::create([
                'product_id' => $product->id,
                'base_unit' => 'pcs',
                'kg_unit' => 1,
                'box_unit' => 1,
                'pcs_unit' => 1,
            ]);
        }
    }

    public function down()
    {
        Schema::dropIfExists('product_units');
    }
}
