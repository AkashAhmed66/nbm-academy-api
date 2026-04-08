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
            Permission::firstOrCreate(['name' => $permissionName, 'guard_name' => 'api']);
        }

        $apiPermissions = Permission::where('guard_name', 'api')->get()->keyBy('name');

        // Create roles
        $superadmin = Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'api']);
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'api']);
        $instructor = Role::firstOrCreate(['name' => 'instructor', 'guard_name' => 'api']);
        $user = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'api']);

        // Superadmin gets all permissions
        $superadmin->syncPermissions($apiPermissions->values());

        // Admin permissions
        $admin->syncPermissions(array_values(array_filter([
            $apiPermissions->get('view categories'),
            $apiPermissions->get('create categories'),
            $apiPermissions->get('edit categories'),
            $apiPermissions->get('delete categories'),
            $apiPermissions->get('view all courses'),
            $apiPermissions->get('view course analytics'),
            $apiPermissions->get('admin enroll users'),
            $apiPermissions->get('view enroll requests'),
            $apiPermissions->get('manage enroll requests'),
            $apiPermissions->get('approve courses'),
            $apiPermissions->get('reject courses'),
            $apiPermissions->get('view enrollments'),
            $apiPermissions->get('view users'),
            $apiPermissions->get('edit users'),
            $apiPermissions->get('delete reviews'),
        ])));

        // Instructor permissions
        $instructor->syncPermissions(array_values(array_filter([
            $apiPermissions->get('view categories'),
            $apiPermissions->get('view own courses'),
            $apiPermissions->get('view course analytics'),
            $apiPermissions->get('create courses'),
            $apiPermissions->get('edit courses'),
            $apiPermissions->get('delete courses'),
            $apiPermissions->get('create sections'),
            $apiPermissions->get('edit sections'),
            $apiPermissions->get('delete sections'),
            $apiPermissions->get('create lessons'),
            $apiPermissions->get('edit lessons'),
            $apiPermissions->get('delete lessons'),
            $apiPermissions->get('view enrollments'),
        ])));

        // User permissions
        $user->syncPermissions(array_values(array_filter([
            $apiPermissions->get('view categories'),
            $apiPermissions->get('enroll courses'),
            $apiPermissions->get('create enroll requests'),
            $apiPermissions->get('view own enroll requests'),
            $apiPermissions->get('view enrollments'),
            $apiPermissions->get('create reviews'),
            $apiPermissions->get('edit reviews'),
        ])));
    }
}
