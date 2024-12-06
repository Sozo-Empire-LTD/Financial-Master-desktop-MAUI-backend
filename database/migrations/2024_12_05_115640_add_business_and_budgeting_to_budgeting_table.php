<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('budgeting', function (Blueprint $table) {
            $table->unsignedBigInteger('business_id')->after('id'); // Add business_id column
            $table->string('budget_type', 50)->after('description'); // Add budget_type column with a max length of 50
            $table->string('slug')->after('budget_type'); // Add slug column, must be unique
            $table->string('budget_code', 100)->after('slug'); // Add budget_code column with a max length of 100, must be unique
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('budgeting', function (Blueprint $table) {
            $table->dropColumn(['business_id', 'budget_type', 'slug', 'budget_code']);
        });
    }
};
