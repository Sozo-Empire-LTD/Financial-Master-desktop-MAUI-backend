<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        // Drop the existing table if it exists
        Schema::dropIfExists('business_reports');

        // Create the new table
        Schema::create('business_reports', function (Blueprint $table) {
            $table->id();
            $table->integer('business_id');
            $table->string('interval');
            $table->timestamp('last_sent_at')->nullable();
            $table->integer('logged_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_reports');
    }
};
