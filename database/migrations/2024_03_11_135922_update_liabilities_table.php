<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateLiabilitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Schema::table('liabilities', function (Blueprint $table) {
        //     // Drop the foreign key constraint
        //     $table->dropForeign(['business_id']);

        //     // Make other column changes
        //     $table->float('amount', 8, 2)->change();
        //     $table->integer('category')->change();
        //     $table->text('description')->change();
        //     $table->integer('logged_by')->change();
        //     $table->string('title', 200)->change();

        //     // Delete the "inventory_category" column
        //     $table->dropColumn('date_added');
        //     $table->dropColumn('inventory_category');
        // });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('liabilities', function (Blueprint $table) {
            // Add back the foreign key constraint
            $table->foreign('business_id')->references('id')->on('businesses')->onDelete('cascade');

            // Revert other column changes
            $table->decimal('amount', 10, 2)->change();
            $table->bigInteger('category')->change();
            $table->string('description', 191)->change();
            $table->bigInteger('business_id')->change();
            $table->string('logged_by', 191)->change();
            $table->string('title', 191)->change();

            // Add back the "inventory_category" column
            $table->dateTime('date_added')->nullable();
            $table->integer('inventory_category')->nullable();
        });
    }
}
