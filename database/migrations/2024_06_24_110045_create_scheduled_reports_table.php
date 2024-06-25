<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateScheduledReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('scheduled_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('business_id');
            $table->enum('valuation', ['YES', 'NO'])->default('YES');
            $table->enum('income', ['YES', 'NO'])->default('YES');
            $table->enum('expense', ['YES', 'NO'])->default('YES');
            $table->enum('sales', ['YES', 'NO'])->default('YES');
            $table->enum('transfers', ['YES', 'NO'])->default('YES');
            $table->enum('purchases', ['YES', 'NO'])->default('YES');
            $table->enum('general', ['YES', 'NO'])->default('YES');
            $table->enum('report_intervals', ['daily', 'weekly', 'monthly', 'quarterly', 'semiannually', 'annually'])->default('monthly');
            $table->timestamps();

            $table->foreign('business_id')->references('id')->on('business')->onDelete('cascade');
        });

        // Insert default values for existing businesses
        $existingBusinessIds = DB::table('business')->pluck('id');
        foreach ($existingBusinessIds as $businessId) {
            DB::table('scheduled_reports')->insert([
                'business_id' => $businessId,
                'valuation' => 'YES',
                'income' => 'YES',
                'expense' => 'YES',
                'sales' => 'YES',
                'transfers' => 'YES',
                'purchases' => 'YES',
                'general' => 'YES',
                'report_intervals' => 'monthly',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('scheduled_reports');
    }
}
