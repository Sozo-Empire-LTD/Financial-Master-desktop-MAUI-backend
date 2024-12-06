<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBudgetingTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('budgeting', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->unsignedBigInteger('budget_group_id'); // Foreign key for budget groups
            $table->unsignedBigInteger('category_id'); // Foreign key for categories
            $table->decimal('budget', 15, 2); // Budget amount with precision
            $table->text('description')->nullable(); // Description of the budget
            $table->date('start_date'); // Start date of the budget
            $table->date('end_date'); // End date of the budget
            $table->year('year'); // Year of the budget
            $table->timestamps(); // created_at and updated_at

            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budgeting');
    }
}
