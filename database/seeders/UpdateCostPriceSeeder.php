<?php

namespace Database\Seeders;

use App\Product;
use App\PurchaseProduct;
use Illuminate\Database\Seeder;

class UpdateCostPriceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $products = Product::all();

        foreach ($products as $product) {
            // Get the last purchase price for the product
            $lastPurchase = PurchaseProduct::where('product_id', $product->id)
                                ->orderBy('created_at', 'desc')
                                ->first();

            if ($lastPurchase) {
                // Update the cost_price with the last purchase price
                $product->cost_price = $lastPurchase->price;
                $product->save();
            }
        }
    }
}
