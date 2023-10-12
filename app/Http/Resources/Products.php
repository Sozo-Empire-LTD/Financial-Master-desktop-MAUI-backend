<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;


class Products extends JsonResource
{

    public function toArray($request)
    {
        $lastPurchase = $this->purchase->first();
        $lastPurchasePrice = $lastPurchase ? $lastPurchase->price : $this->C_quantity();
        $lastPurchaseQuantity = $lastPurchase ? $lastPurchase->quantity : $this->price;

        return [
            'id' => $this->id,
            'name' => htmlspecialchars($this->name),
            'image' => $this->image ? route('image.render', $this->image) : url('/image/product.png'),
            'quantity' => $lastPurchaseQuantity,
            'price' => $lastPurchasePrice,
            'promotions' => $this->promotions,
        ];
    }
}
