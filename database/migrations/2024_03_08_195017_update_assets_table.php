<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateAssetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      
        // Make column changes
        Schema::table('assets', function (Blueprint $table) {
            $table->dropForeign(['business_id']);
            // Change amount column type to double
            $table->float('amount', 8, 2)->change();

            // Change category column type
            $table->integer('category')->change();

            // Change description column type
            // $table->text('description')->change();

            // Change business_id column type
            // $table->integer('business_id')->change();

            // Change logged_by column type
            $table->integer('logged_by')->change();

            // Change title column type and length
            $table->string('title', 200)->change();

            // Delete date_added column
            $table->dropColumn('date_added');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert column changes
        Schema::table('assets', function (Blueprint $table) {
            $table->decimal('amount', 10, 2)->change();
            $table->bigInteger('category')->change();
            $table->string('description', 191)->change();
            $table->bigInteger('business_id')->change();
            $table->string('logged_by', 191)->change();
            $table->string('title', 191)->change();
            $table->dateTime('date_added')->nullable();
        });
    }
}
