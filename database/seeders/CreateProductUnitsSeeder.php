<?php

namespace Database\Seeders;

use App\Product;
use App\ProductUnit;
use Illuminate\Database\Seeder;

class CreateProductUnitsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get all existing products
        $products = Product::all();

        // Loop through each product
        foreach ($products as $product) {
            // Check if a ProductUnit record already exists for this product
            $productUnitExists = ProductUnit::where('product_id', $product->id)->exists();

            // If no ProductUnit record exists, create one
            if (!$productUnitExists) {
                ProductUnit::create([
                    'product_id' => $product->id,
                    'base_unit' => 'pcs', // Default base unit
                    'kg_unit' => 1, // Default kg unit
                    'box_unit' => 1, // Default box unit
                    'pcs_unit' => 1, // Default pcs unit
                ]);
            }
        }
    }
}
