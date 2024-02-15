<?php

namespace App\Imports;

use App\Expenses;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use App\Helpers\CurrencyConverter;

class ExpenseImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new Expenses([
            'id' => $row['#'],
            'title' => $row['Title'],
            'amount' => CurrencyConverter::impinvert($row['Amount']),
            'comment' => $row['Comment'],
            // 'created_at' => $row['Actual Date'],

        ]);
    }
}
