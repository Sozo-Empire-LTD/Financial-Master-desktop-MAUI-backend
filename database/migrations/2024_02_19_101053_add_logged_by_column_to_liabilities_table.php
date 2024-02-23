<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLoggedByColumnToLiabilitiesTable extends Migration
{
    public function up()
    {
        Schema::table('liabilities', function (Blueprint $table) {
            $table->string('logged_by')->after('business_id'); 
        });
    }

    public function down()
    {
        Schema::table('liabilities', function (Blueprint $table) {
            $table->dropColumn('logged_by'); 
        });
    }
}
