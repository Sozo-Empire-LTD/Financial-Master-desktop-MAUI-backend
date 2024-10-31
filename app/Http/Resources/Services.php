<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\ServicePlansResource;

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
            'price' => json_decode($this->price),
            'service_plans' => $this->servicePlans,
            // 'price' => CurrencyConverter::convert($this->price),
            'promotions' => null,
            'locations' => $this->locations,
        ];
    }
}

