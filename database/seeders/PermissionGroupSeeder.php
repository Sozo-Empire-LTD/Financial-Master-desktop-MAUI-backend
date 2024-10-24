<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionGroupSeeder extends Seeder
{
    public function run()
    {
        // Check if there are already entries in the table
        if (\App\PermissionGroup::count() > 0) {
            return;
        }

        // Loop through the permission groups defined in the config file
        foreach (config('constants.PERMISSION_GROUPS') as $group) {
            DB::table('permission_group')->updateOrInsert(
                ['id' => $group['id']], // Match the row by ID
                [
                    'name' => $group['name'],
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );
        }
        
    }
}
