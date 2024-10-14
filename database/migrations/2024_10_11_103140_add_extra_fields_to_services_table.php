<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExtraFieldsToServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('price'); // Slug for SEO-friendly URLs
            $table->string('image')->nullable()->after('slug'); // Image path or URL
            $table->string('code')->nullable()->after('image'); // Unique code for the service
            $table->softDeletes()->after('code'); // Add soft deletes (deleted_at)
            $table->unsignedBigInteger('category_id')->nullable()->after('deleted_at'); // Optional category (no foreign key)
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('slug');
            $table->dropColumn('image');
            $table->dropColumn('code');
            $table->dropSoftDeletes(); // Removes deleted_at
            $table->dropColumn('category_id');
        });
    }
}
