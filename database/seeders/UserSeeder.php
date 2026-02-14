<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Superadmin
        $superadmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@nbm.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $superadmin->assignRole('superadmin');

        // Create Admin
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@nbm.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');

        // Create Instructors
        $instructor1 = User::create([
            'name' => 'John Smith',
            'email' => 'john.instructor@nbm.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $instructor1->assignRole('instructor');

        $instructor2 = User::create([
            'name' => 'Sarah Johnson',
            'email' => 'sarah.instructor@nbm.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $instructor2->assignRole('instructor');

        $instructor3 = User::create([
            'name' => 'Michael Brown',
            'email' => 'michael.instructor@nbm.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $instructor3->assignRole('instructor');

        $instructor4 = User::create([
            'name' => 'Emily Davis',
            'email' => 'emily.instructor@nbm.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $instructor4->assignRole('instructor');

        // Create Students
        $students = [
            ['name' => 'Alice Thompson', 'email' => 'alice@example.com'],
            ['name' => 'Bob Wilson', 'email' => 'bob@example.com'],
            ['name' => 'Charlie Martinez', 'email' => 'charlie@example.com'],
            ['name' => 'Diana Garcia', 'email' => 'diana@example.com'],
            ['name' => 'Ethan Rodriguez', 'email' => 'ethan@example.com'],
            ['name' => 'Fiona Lee', 'email' => 'fiona@example.com'],
            ['name' => 'George Anderson', 'email' => 'george@example.com'],
            ['name' => 'Hannah White', 'email' => 'hannah@example.com'],
            ['name' => 'Ian Taylor', 'email' => 'ian@example.com'],
            ['name' => 'Julia Moore', 'email' => 'julia@example.com'],
        ];

        foreach ($students as $studentData) {
            $student = User::create([
                'name' => $studentData['name'],
                'email' => $studentData['email'],
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]);
            $student->assignRole('user');
        }
    }
}
