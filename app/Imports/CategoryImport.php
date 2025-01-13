<?php

namespace App\Imports;

use App\Category;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CategoryImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new Category([
            'id' => $row['#'],
            'name' => $row['Name'],
            'parent' => $row['Categorystatus'],
            'type' => $row['Categorytype'],
            'description' => $row['Description'],
        ]);
    }
}
