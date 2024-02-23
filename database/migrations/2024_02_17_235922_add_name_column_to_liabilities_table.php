<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNameColumnToLiabilitiesTable extends Migration
{
    public function up()
    {
        Schema::table('liabilities', function (Blueprint $table) {
            $table->string('title')->before('category');
        });
    }

    public function down()
    {
        Schema::table('liabilities', function (Blueprint $table) {
            $table->dropColumn('title'); 
        });
    }
}
