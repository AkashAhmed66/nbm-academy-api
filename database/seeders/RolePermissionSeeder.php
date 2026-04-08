<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissionNames = [
            'view categories',
            'create categories',
            'edit categories',
            'delete categories',
            'view all courses',
            'view own courses',
            'create courses',
            'edit courses',
            'delete courses',
            'approve courses',
            'reject courses',
            'create sections',
            'edit sections',
            'delete sections',
            'create lessons',
            'edit lessons',
            'delete lessons',
            'enroll courses',
            'create enroll requests',
            'view own enroll requests',
            'view enrollments',
            'view enroll requests',
            'manage enroll requests',
            'view course analytics',
            'admin enroll users',
            'create reviews',
            'edit reviews',
            'delete reviews',
            'view users',
            'create users',
            'edit users',
            'delete users',
        ];

        foreach ($permissionNames as $permissionName) {
            Permission::firstOrCreate(['name' => $permissionName]);
        }

        // Create roles
        $superadmin = Role::firstOrCreate(['name' => 'superadmin']);
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $instructor = Role::firstOrCreate(['name' => 'instructor']);
        $user = Role::firstOrCreate(['name' => 'user']);

        // Superadmin gets all permissions
        $superadmin->givePermissionTo(Permission::all());

        // Admin permissions
        $admin->givePermissionTo([
            'view categories',
            'create categories',
            'edit categories',
            'delete categories',
            'view all courses',
            'view course analytics',
            'admin enroll users',
            'view enroll requests',
            'manage enroll requests',
            'approve courses',
            'reject courses',
            'view enrollments',
            'view users',
            'edit users',
            'delete reviews',
        ]);

        // Instructor permissions
        $instructor->givePermissionTo([
            'view categories',
            'view own courses',
            'view course analytics',
            'create courses',
            'edit courses',
            'delete courses',
            'create sections',
            'edit sections',
            'delete sections',
            'create lessons',
            'edit lessons',
            'delete lessons',
            'view enrollments',
        ]);

        // User permissions
        $user->givePermissionTo([
            'view categories',
            'enroll courses',
            'create enroll requests',
            'view own enroll requests',
            'view enrollments',
            'create reviews',
            'edit reviews',
        ]);
    }
}
