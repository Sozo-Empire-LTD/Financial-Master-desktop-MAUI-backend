<?php

namespace App\Imports;

use App\Helpers\CurrencyConverter;
use App\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new Product([
            'id' => $row['#'],
            'name' => $row['Name'],
            'price' => CurrencyConverter::invert($row['Price']),
            'quantity' => $row['Quantity'],
            'category_id' => $row['Category_id'],
            'image' => $row['Image'],
        ]);
    }
}
