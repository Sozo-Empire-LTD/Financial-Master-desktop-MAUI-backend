<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductsResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'name' => $this->name,
            'purchase_price' => $this->purchase->pivot->purchase_price,
            'quantity' => $this->purchase->pivot->quantity,
            'promotions' => $this->promotions,
        ];
    }
}
