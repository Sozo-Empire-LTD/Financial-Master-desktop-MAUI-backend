<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;


class AddRowToPermissionTable extends Migration
{
    public function up()
    {
        // Check if the 'permissions' table exists
        if (Schema::hasTable('permission')) {
            $lastId = DB::table('permission')->max('id');

            // Insert a new record for the 'Change Sales Price' permission with auto-incremented ID
            DB::table('permission')->insert([
                'id' => $lastId + 1,
                'name' => 'Change Sales Price',
                'slug' => 'change_sales_price',
                'permission_group_id' => 5,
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
        // Check if the 'permissions' table exists
        if (Schema::hasTable('permissions')) {
            // Delete the record for the 'Change Sales Price' permission
            DB::table('permissions')->where('slug', 'change_sales_price')->delete();
        }
    }
}
