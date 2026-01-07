<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed in correct order to maintain referential integrity
        $this->call([
            RolePermissionSeeder::class,
            UserSeeder::class,
            CategorySeeder::class,
            CourseSeeder::class,
            SectionSeeder::class,
            LessonSeeder::class,
            EnrollmentSeeder::class,
            ReviewSeeder::class,
            LessonProgressSeeder::class,
        ]);

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('');
        $this->command->info('📝 Test Users Created:');
        $this->command->info('  Superadmin: superadmin@nbm.com / password123');
        $this->command->info('  Admin: admin@nbm.com / password123');
        $this->command->info('  Instructor 1: john.instructor@nbm.com / password123');
        $this->command->info('  Instructor 2: sarah.instructor@nbm.com / password123');
        $this->command->info('  Instructor 3: michael.instructor@nbm.com / password123');
        $this->command->info('  Instructor 4: emily.instructor@nbm.com / password123');
        $this->command->info('  Student: alice@example.com / password123');
        $this->command->info('');
        $this->command->info('📚 Sample Data:');
        $this->command->info('  - 10 Categories');
        $this->command->info('  - 11 Courses (8 published, 1 pending, 1 draft, 1 rejected)');
        $this->command->info('  - Multiple sections per course');
        $this->command->info('  - Multiple lessons per section');
        $this->command->info('  - Student enrollments with progress');
        $this->command->info('  - Course reviews and ratings');
    }
}
