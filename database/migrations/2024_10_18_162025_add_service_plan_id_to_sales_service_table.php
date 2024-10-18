<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddServicePlanIdToSalesServiceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales_service', function (Blueprint $table) {
            $table->unsignedBigInteger('service_plan_id')->nullable()->after('service_id');

            // Optionally, you can add a foreign key constraint
            // $table->foreign('service_plan_id')->references('id')->on('service_plans')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sales_service', function (Blueprint $table) {
            $table->dropColumn('service_plan_id');
        });
    }
}
