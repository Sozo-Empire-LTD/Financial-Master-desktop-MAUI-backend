<?php

namespace App\Http\Resources;

use App\Helpers\CurrencyConverter;
use Illuminate\Http\Resources\Json\JsonResource;

class Products extends JsonResource
{
    public function toArray($request)
    {
        // Call and check for last purchase price and pass it
        $lastPurchase = $this->purchase->first();
        $lastPurchasePrice = $lastPurchase ? $lastPurchase->price : $this->price;

        // Pass the sales price to the purchase table
        $salesPrice = $this->price;
        $costPrice = $this->cost_price;

        return [
            'id' => $this->id,
            'name' => htmlspecialchars($this->name),
            'image' => $this->image ? route('image.render', $this->image) : url('/image/product.png'),
            'quantity' => $this->C_quantity(),
            // $lastPurchaseQuantity,
            'cost_price' => CurrencyConverter::convert($costPrice),
            'price' => CurrencyConverter::convert($lastPurchasePrice),
            'sale_price' => CurrencyConverter::convert($salesPrice),
            'promotions' => $this->promotions,
        ];
    }
}
