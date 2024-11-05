<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->string('image')->nullable()->after('supplier'); // Replace 'last_column_name' with the name of the last column in your purchases table
        });
    }
    
    public function down()
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
    
};
