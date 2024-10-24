<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateServicesPermissionGroupOnTable extends Migration
{
    public function up()
    {
        // Insert the "Services" group into the permission_group table
        $groupId = DB::table('permission_group')->insertGetId([
            'name' => 'Services',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Insert permissions associated with the "Services" group
        DB::table('permission')->insert([
            ['name' => 'See Services', 'slug' => 'see_services', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Create Services', 'slug' => 'create_services', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Update Services', 'slug' => 'update_services', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Delete Services', 'slug' => 'delete_services', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'See Services Order', 'slug' => 'see_services_order', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Create Service Order', 'slug' => 'create_services_order', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Update Services Order', 'slug' => 'update_services_order', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Delete Services Order', 'slug' => 'delete_services_order', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down()
    {
        // Reverse the "Services" group and its permissions if needed
        $groupId = DB::table('permission_group')->where('name', 'Services')->value('id');
        DB::table('permission')->where('permission_group_id', $groupId)->delete();
        DB::table('permission_group')->where('name', 'Services')->delete();
    }
}
