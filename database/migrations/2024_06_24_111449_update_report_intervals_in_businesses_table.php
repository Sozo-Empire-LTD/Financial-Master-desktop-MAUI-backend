<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdateReportIntervalsInBusinessesTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop report_intervals column from business table if it exists
        Schema::table('business', function (Blueprint $table) {
            if (Schema::hasColumn('business', 'report_intervals')) {
                $table->dropColumn('report_intervals');
            }
        });

        // Drop business_reports table if it exists
        if (Schema::hasTable('business_reports')) {
            Schema::dropIfExists('business_reports');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       
    }
}
