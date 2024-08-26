<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('id_front')->nullable();  // For the front of the ID
            $table->string('id_back')->nullable();   // For the back of the ID
            $table->string('verify_photo')->nullable(); // For the verification photo
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('id_front');
            $table->dropColumn('id_back');
            $table->dropColumn('verify_photo');
        });
    }

};
