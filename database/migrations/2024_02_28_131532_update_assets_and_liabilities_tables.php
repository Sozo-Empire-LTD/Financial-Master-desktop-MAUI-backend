<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateAssetsAndLiabilitiesTables extends Migration
{
    public function up()
    {
        // Update the 'assets' table
        Schema::table('assets', function (Blueprint $table) {
            // Change the data type of the 'category' column
            $table->bigInteger('category')->unsigned()->nullable()->change();
        });

        // Update the 'liabilities' table
        Schema::table('liabilities', function (Blueprint $table) {
            // Change the data type of the 'category' column
            $table->bigInteger('category')->unsigned()->nullable()->change();
        });
    }

    public function down()
    {
        // Revert the changes in the 'assets' table
        Schema::table('assets', function (Blueprint $table) {
            // Change the data type of the 'category' column back to string
            $table->string('category')->change();
        });

        // Revert the changes in the 'liabilities' table
        Schema::table('liabilities', function (Blueprint $table) {
            // Change the data type of the 'category' column back to string
            $table->string('category')->change();
        });
    }
}
