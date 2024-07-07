<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddNewTypeColumnToCategories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->enum('new_type', ['income', 'expense', 'product', 'location'])->nullable();
        });

        DB::statement("UPDATE categories SET new_type = type");

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->renameColumn('new_type', 'type');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->enum('old_type', ['income', 'expense', 'product'])->nullable();
        });

        DB::statement("UPDATE categories SET old_type = type");

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->renameColumn('old_type', 'type');
        });
    }
}
