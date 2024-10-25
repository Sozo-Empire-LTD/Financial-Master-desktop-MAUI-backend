<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('business', function (Blueprint $table) {
            $table->string('image_logo')->nullable()->after('phone2'); // Adjust the position if needed
        });
    }

    public function down()
    {
        Schema::table('business', function (Blueprint $table) {
            $table->dropColumn('image_logo');
        });
    }
};
