<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use DB;

class UserPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('permissions')->delete();

        $now = now();

        $UserPermissions = array(
            [
                'name' => 'add-user', 
                'description' => 'Can add a new user',
                'guard_name' => 'web',
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'edit-user', 
                'description' => 'Can edit or modify any user details or information',
                'guard_name' => 'web',
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'delete-user', 
                'description' => 'Can delete an user',
                'guard_name' => 'web',
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'view-user', 
                'description' => 'Can only view users',
                'guard_name' => 'web',
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        );

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        Permission::insert($UserPermissions);

    }
}
