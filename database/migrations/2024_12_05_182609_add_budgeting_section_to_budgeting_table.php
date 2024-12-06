<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBudgetingSectionToBudgetingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('budgeting', function (Blueprint $table) {
            $table->string('budgeting_section')->nullable()->after('slug'); // Replace 'existing_column' with the column after which you want to add this.
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('budgeting', function (Blueprint $table) {
            $table->dropColumn('budgeting_section');
        });
    }
}
