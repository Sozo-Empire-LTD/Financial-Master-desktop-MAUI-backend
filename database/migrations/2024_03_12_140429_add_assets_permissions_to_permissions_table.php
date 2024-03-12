<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAssetsPermissionsToPermissionsTable extends Migration
{
   
    public function up(){
        // Insert data into the permission_group table
        $groupId = DB::table('permission_group')->insertGetId([
            'name' => 'Assets',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Insert permissions associated with the "Assets" group
        DB::table('permission')->insert([
            ['name' => 'See Assets', 'slug' => 'see_assets', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Create Assets', 'slug' => 'create_assets', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Update Assets', 'slug' => 'update_assets', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Delete Assets', 'slug' => 'delete_assets', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Remove the inserted data if needed
        $groupId = DB::table('permission_group')->where('name', 'Assets')->value('id');
        DB::table('permission')->where('permission_group_id', $groupId)->delete();
        DB::table('permission_group')->where('name', 'Assets')->delete();
    }
}
