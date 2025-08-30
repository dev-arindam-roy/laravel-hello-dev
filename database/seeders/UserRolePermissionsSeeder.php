<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use DB;

class UserRolePermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('role_has_permissions')->delete();

        $now = now();

        //Super-Admin:: Permissions
        $superAdminRole = Role::where('name', 'Super-Admin')->where('guard_name', 'web')->first();
        if (!empty($superAdminRole)) {
            $superAdminRole->givePermissionTo(Permission::all());
        }

        //Admin:: Permissions
        $adminRole = Role::where('name', 'Admin')->where('guard_name', 'web')->first();
        if (!empty($adminRole)) {
            $adminRole->givePermissionTo(['add-user', 'edit-user', 'delete-user', 'view-user']);
        }

        //User:: Permissions
        $adminRole = Role::where('name', 'User')->where('guard_name', 'web')->first();
        if (!empty($adminRole)) {
            $adminRole->givePermissionTo(['view-user']);
        }

        Artisan::call('permission:cache-reset');
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        
    }
}
