<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // create permissions if needed, for now we just need roles for panel access
        // Permission::create(['name' => 'edit articles']);

        // create roles and assign created permissions
        $role = Role::create(['name' => 'admin']);
        // $role->givePermissionTo('edit articles');

        $role = Role::create(['name' => 'user']);
    }
}
