<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductUnit extends Model
{
    // Define the table name if not using the plural form of the model name
    protected $table = 'product_units';

    // Define the fillable properties
    protected $fillable = [
        'product_id',
        'base_unit',
        'kg_unit',
        'box_unit',
        'pcs_unit',
    ];
    protected $casts = [
        
        'kg_unit' => 'float',
        'box_unit' => 'float',
        'pcs_unit' => 'float',
      
    ];

    // Define the relationship to the Product model
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
