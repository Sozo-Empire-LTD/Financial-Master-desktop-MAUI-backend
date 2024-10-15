<?php

namespace App\Http\Resources;

use App\Helpers\CurrencyConverter;
use Illuminate\Http\Resources\Json\JsonResource;

class Services extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'image' => $this->image ? route('image.render', $this->image) : url('/image/product.png'),
            'description' => $this->description,
            'quantity' => 0,
            'locations' => json_decode($this->locations),  
            'durations' => json_decode($this->durations),
            'price' => json_decode($this->price),
            // 'price' => CurrencyConverter::convert($this->price),
            'promotions' => null,
        ];
    }
}
