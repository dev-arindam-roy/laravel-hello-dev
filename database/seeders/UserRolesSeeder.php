<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use DB;

class UserRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('roles')->delete();

        $now = now();

        $UserRoles = array(
            [
                'name' => 'Super-Admin', 
                'description' => 'The role: Super-Admin have full controll / access over the CRM or the System',
                'guard_name' => 'web',
                'is_crm_defined' => 1,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Admin', 
                'description' => 'The role: Admin have manager access through out the CRM',
                'guard_name' => 'web',
                'is_crm_defined' => 1,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'User', 
                'description' => 'The role: User have viewer access through out the CRM',
                'guard_name' => 'web',
                'is_crm_defined' => 1,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        );

        Role::insert($UserRoles);
    }
}
