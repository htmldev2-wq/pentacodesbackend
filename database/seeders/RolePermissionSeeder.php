<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Spatie caches its permission/role lookups (findOrCreate/findByName read
        // from this cache, not the DB) — a stale cache from an earlier run causes
        // false "already exists" / "does not exist" errors, so start clean.
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissionNames = [
            'manage-users',
            'manage-settings',
            'manage-leads',
            'manage-content',
            'view-leads',
        ];

        // Use plain Eloquent firstOrCreate (direct DB query) instead of Spatie's
        // cache-aware findOrCreate, to sidestep the cache-staleness issue entirely.
        foreach ($permissionNames as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions($permissionNames);

        $editor = Role::firstOrCreate(['name' => 'editor', 'guard_name' => 'web']);
        $editor->syncPermissions(['manage-content', 'view-leads']);
    }
}
