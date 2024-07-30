<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEditedDateToSalesAndPurchases extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->timestamp('edited_date')->nullable()->after('updated_at');
        });

        Schema::table('purchases', function (Blueprint $table) {
            $table->timestamp('edited_date')->nullable()->after('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn('edited_date');
        });

        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn('edited_date');
        });
    }
}
