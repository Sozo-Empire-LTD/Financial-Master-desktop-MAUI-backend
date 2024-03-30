<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddDeletedToStatusColumnInBusinessTable extends Migration
{
    public function up()
    {
        DB::statement("ALTER TABLE business MODIFY COLUMN status ENUM('active', 'suspended', 'pending', 'deleted') DEFAULT 'pending'");
    }

    public function down()
    {
        DB::statement("ALTER TABLE business MODIFY COLUMN status ENUM('active', 'suspended', 'pending') DEFAULT 'pending'");
    }
}

