<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUnitsToPurchaseProductTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_product', function (Blueprint $table) {
            $table->string('base_unit')->default('pcs')->after('price');
            $table->decimal('kg_unit', 8, 2)->default(1.00)->after('base_unit');
            $table->decimal('box_unit', 8, 2)->default(1.00)->after('kg_unit');
            $table->decimal('pcs_unit', 8, 2)->default(1.00)->after('box_unit');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchase_product', function (Blueprint $table) {
            $table->dropColumn(['base_unit', 'kg_unit', 'box_unit', 'pcs_unit']);
        });
    }
}
