<?php

use Illuminate\Database\Migrations\Migration;

class AddBudgetsPermissionsToPermissionsTable extends Migration
{
    public function up()
    {
        // Insert data into the permission_group table
        $groupId = DB::table('permission_group')->insertGetId([
            'name' => 'Budgets',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Insert permissions associated with the "Budgets" group
        DB::table('permission')->insert([
            ['name' => 'See Budgets', 'slug' => 'see_budgets', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Create Budgets', 'slug' => 'create_budgets', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Update Budgets', 'slug' => 'update_budgets', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Delete Budgets', 'slug' => 'delete_budgets', 'permission_group_id' => $groupId, 'created_at' => now(), 'updated_at' => now()],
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
        $groupId = DB::table('permission_group')->where('name', 'Budgets')->value('id');
        DB::table('permission')->where('permission_group_id', $groupId)->delete();
        DB::table('permission_group')->where('name', 'Budgets')->delete();
    }
}
