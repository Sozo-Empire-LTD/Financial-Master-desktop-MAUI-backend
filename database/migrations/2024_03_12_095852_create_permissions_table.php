<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePermissionsTable extends Migration
{
    
    public function up()
    {
        // Insert data into the permission_group table
        $groupId = DB::table('permission_group')->insertGetId([
            'name' => 'Transactions',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Insert permissions associated with the "Transactions" group
        DB::table('permission')->insert([
            ['name' => 'See Transactions', 'slug' => 'see_transactions', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Create Transactions', 'slug' => 'create_transactions', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Update Transactions', 'slug' => 'update_transactions', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Delete Transactions', 'slug' => 'delete_transactions', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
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
        $groupId = DB::table('permission_group')->where('name', 'Transactions')->value('id');
        DB::table('permission')->where('permission_group_id', $groupId)->delete();
        DB::table('permission_group')->where('name', 'Transactions')->delete();
    }
}
