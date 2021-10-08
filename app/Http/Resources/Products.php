<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class Products extends JsonResource
{

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => htmlspecialchars($this->name),
            'image' =>$this->image?route('image.render', $this->image): url('/image/product.png'),
            'quantity'=>$this->C_quantity(),
            'price' => $this->price,
            'promotions' => $this->promotions,
        ];
    }
}
