<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_budget_sections_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBudgetSectionsTable extends Migration
{
    public function up()
    {
        Schema::create('budget_sections', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->unsignedBigInteger('business_id');
            $table->string('name');
            $table->enum('type', ['income', 'expense']);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('budget_sections');
    }
}
