<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User Management Permissions
        $userPermissions = [
            'view users',
            'create users',
            'edit users',
            'delete users',
        ];

        // Blog Management Permissions
        $blogPermissions = [
            'view blogs',
            'create blogs',
            'edit blogs',
            'delete blogs',
            'publish blogs',
        ];

        // Create all permissions
        $allPermissions = array_merge($userPermissions, $blogPermissions);
        
        foreach ($allPermissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'web'],
                ['name' => $permission, 'guard_name' => 'web']
            );
        }

        // Assign permissions to roles
        $superAdmin = Role::where('name', 'super admin')->first();
        $manager = Role::where('name', 'manager')->first();
        $user = Role::where('name', 'user')->first();

        if ($superAdmin) {
            // Super admin gets all permissions
            $superAdmin->syncPermissions($allPermissions);
        }

        if ($manager) {
            // Manager gets user and blog management (except delete users and delete blogs)
            $manager->syncPermissions([
                'view users', 'create users', 'edit users',
                'view blogs', 'create blogs', 'edit blogs', 'publish blogs',
            ]);
        }

        if ($user) {
            // Regular user can only view blogs
            $user->syncPermissions(['view blogs']);
        }
    }
}
