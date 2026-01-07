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

        // Create permissions for categories
        Permission::create(['name' => 'view categories']);
        Permission::create(['name' => 'create categories']);
        Permission::create(['name' => 'edit categories']);
        Permission::create(['name' => 'delete categories']);

        // Create permissions for courses
        Permission::create(['name' => 'view all courses']);
        Permission::create(['name' => 'view own courses']);
        Permission::create(['name' => 'create courses']);
        Permission::create(['name' => 'edit courses']);
        Permission::create(['name' => 'delete courses']);
        Permission::create(['name' => 'approve courses']);
        Permission::create(['name' => 'reject courses']);

        // Create permissions for sections and lessons
        Permission::create(['name' => 'create sections']);
        Permission::create(['name' => 'edit sections']);
        Permission::create(['name' => 'delete sections']);
        Permission::create(['name' => 'create lessons']);
        Permission::create(['name' => 'edit lessons']);
        Permission::create(['name' => 'delete lessons']);

        // Create permissions for enrollments
        Permission::create(['name' => 'enroll courses']);
        Permission::create(['name' => 'view enrollments']);

        // Create permissions for reviews
        Permission::create(['name' => 'create reviews']);
        Permission::create(['name' => 'edit reviews']);
        Permission::create(['name' => 'delete reviews']);

        // Create permissions for users
        Permission::create(['name' => 'view users']);
        Permission::create(['name' => 'create users']);
        Permission::create(['name' => 'edit users']);
        Permission::create(['name' => 'delete users']);

        // Create roles
        $superadmin = Role::create(['name' => 'superadmin']);
        $admin = Role::create(['name' => 'admin']);
        $instructor = Role::create(['name' => 'instructor']);
        $user = Role::create(['name' => 'user']);

        // Superadmin gets all permissions
        $superadmin->givePermissionTo(Permission::all());

        // Admin permissions
        $admin->givePermissionTo([
            'view categories',
            'create categories',
            'edit categories',
            'delete categories',
            'view all courses',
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
            'view enrollments',
            'create reviews',
            'edit reviews',
        ]);
    }
}
