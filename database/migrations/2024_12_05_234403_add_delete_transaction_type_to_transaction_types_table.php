<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class AddDeleteTransactionTypeToTransactionTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('transaction_types')->insert([
           
            'name' => 'Budget',    // Adjust based on your table schema
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('transaction_types')->where([
            'name' => 'Delete Delete',
            'type_code' => 9,
        ])->delete();
    }
}

