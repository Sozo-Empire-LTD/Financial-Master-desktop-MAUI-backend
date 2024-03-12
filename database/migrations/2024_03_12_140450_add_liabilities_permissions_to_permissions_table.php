<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLiabilitiesPermissionsToPermissionsTable extends Migration
{
    public function up(){
        // Insert data into the permission_group table
        $groupId = DB::table('permission_group')->insertGetId([
            'name' => 'Liabilities',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Insert permissions associated with the "Liabilities" group
        DB::table('permission')->insert([
            ['name' => 'See Liabilities', 'slug' => 'see_liabilities', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Create Liabilities', 'slug' => 'create_liabilities', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Update Liabilities', 'slug' => 'update_liabilities', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Delete Liabilities', 'slug' => 'delete_liabilities', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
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
        $groupId = DB::table('permission_group')->where('name', 'Liabilities')->value('id');
        DB::table('permission')->where('permission_group_id', $groupId)->delete();
        DB::table('permission_group')->where('name', 'Liabilities')->delete();
    }
}
