<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuisnessTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('business', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('short_name')->nullable();
            $table->string('website')->nullable();
            $table->string('email');
            $table->string('phone');
            $table->string('phone2')->nullable();
            $table->string('address');
            $table->string('registration_number')->nullable();
            $table->string('tax_payers_no')->nullable();
            $table->string('logo');
            $table->string('slug');
            $table->text('about')->nullable();
            $table->integer('members_limit')->nullable();
            $table->integer('max_product')->default(1000);
            $table->string('country')->nullable();
            $table->string('state')->nullable();
            $table->string('town')->nullable();
            $table->enum('status', config('constants.STATUS'))->default('pending');
            $table->string('post_box')->nullable();
            $table->integer('business_type');
            $table->integer('logged_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('business');
    }
}
