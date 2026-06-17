<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $accessData = json_decode(
            file_get_contents(database_path('data/access.json')),
            true
        );

        $allPermissions = collect();

        foreach ($accessData as $entry) {
            foreach ($entry['permissions'] as $permission) {
                $allPermissions->push($permission);
            }
        }

        $allPermissions->unique()->each(function ($name) {
            Permission::findOrCreate($name, 'web');
        });

        foreach ($accessData as $entry) {
            $role = Role::findOrCreate($entry['role'], 'web');

            $permissions = Permission::whereIn('name', $entry['permissions'])->get();
            $role->syncPermissions($permissions);
        }
    }
}
