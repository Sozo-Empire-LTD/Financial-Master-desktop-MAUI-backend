<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class Customers extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        if($this->company){
            return [
                'id' => $this->id,
                'company'=>$this->company->name,
                'company_id'=>$this->company->id,
                'name' => htmlspecialchars($this->name),
                'percentage' => $this->percentage,
            ];
        }
        else {
            return [
                'id' => $this->id,
                'name' => htmlspecialchars($this->name),
                'percentage' => $this->percentage,
            ];
        }

        return parent::toArray($request);
    }
}
