<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateIncomeExpensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("ALTER TABLE expenses ADD title VARCHAR(200) ;");
        DB::statement("ALTER TABLE income ADD title VARCHAR(200);");
        DB::statement('ALTER TABLE expenses MODIFY comment TEXT NULL;');
        DB::statement('ALTER TABLE income MODIFY comment TEXT NULL;');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("ALTER TABLE expenses DROP COLUMN title ;");
        DB::statement("ALTER TABLE income DROP COLUMN title ;");
        DB::statement('ALTER TABLE expenses MODIFY comment INTEGER UNSIGNED NOT NULL;');
        DB::statement('ALTER TABLE income MODIFY comment INTEGER UNSIGNED NOT NULL;');
    }
}
