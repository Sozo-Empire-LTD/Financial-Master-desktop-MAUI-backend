<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSlugColumnToLiabilitiesTable extends Migration
{
    public function up()
    {
        Schema::table('liabilities', function (Blueprint $table) {
            $table->string('slug')->after('id'); 
        });
    }

    public function down()
    {
        Schema::table('liabilities', function (Blueprint $table) {
            $table->dropColumn('slug'); 
        });
    }
}
