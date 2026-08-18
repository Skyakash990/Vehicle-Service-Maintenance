<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Reset cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions(); //Delete old cached permissions to avoid issues when seeding multiple times

        // Permissions
            Permission::firstOrCreate(['name' => 'manage vehicles']); //firstOrCreate to avoid duplicates when seeding multiple times
            Permission::firstOrCreate(['name' => 'manage services']);
            Permission::firstOrCreate(['name' => 'manage expenses']);
            Permission::firstOrCreate(['name' => 'manage reminders']);
        // Roles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $user = Role::firstOrCreate(['name' => 'user']);
        $manager = Role::firstOrCreate(['name' => 'service_manager']);

        // Assign Permissions
        $admin->givePermissionTo(Permission::all());
        $user->givePermissionTo([
            'manage vehicles',
            'manage reminders'
        ]);

        $manager->givePermissionTo([
            'manage services'
        ]);
    }
}
