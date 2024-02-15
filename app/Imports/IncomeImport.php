<?php

namespace App\Imports;

use App\Income;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use App\Helpers\CurrencyConverter;

class IncomeImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Income([
            'id' => $row['#'],
            'title' => $row['Category'],
            'amount' => CurrencyConverter::impinvert($row['Amount']),
            'comment' => $row['Comment'],
            // 'created_at' => $row['Date'],
        ]);
    }
}
