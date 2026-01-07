<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\User;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class EnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = User::role('user')->get();
        $publishedCourses = Course::where('status', 'published')->get();

        // Create diverse enrollment scenarios
        $enrollmentData = [
            // Student 1: Active learner with multiple courses
            [
                'user' => $students[0],
                'courses' => [
                    ['course' => $publishedCourses[0], 'progress' => 65, 'enrolled_days_ago' => 30, 'completed' => false],
                    ['course' => $publishedCourses[2], 'progress' => 100, 'enrolled_days_ago' => 60, 'completed' => true],
                    ['course' => $publishedCourses[4], 'progress' => 25, 'enrolled_days_ago' => 10, 'completed' => false],
                ],
            ],
            // Student 2: Just started
            [
                'user' => $students[1],
                'courses' => [
                    ['course' => $publishedCourses[0], 'progress' => 10, 'enrolled_days_ago' => 5, 'completed' => false],
                    ['course' => $publishedCourses[1], 'progress' => 5, 'enrolled_days_ago' => 3, 'completed' => false],
                ],
            ],
            // Student 3: Completed multiple courses
            [
                'user' => $students[2],
                'courses' => [
                    ['course' => $publishedCourses[0], 'progress' => 100, 'enrolled_days_ago' => 90, 'completed' => true],
                    ['course' => $publishedCourses[3], 'progress' => 100, 'enrolled_days_ago' => 75, 'completed' => true],
                    ['course' => $publishedCourses[5], 'progress' => 80, 'enrolled_days_ago' => 20, 'completed' => false],
                ],
            ],
            // Student 4: Mid-progress in courses
            [
                'user' => $students[3],
                'courses' => [
                    ['course' => $publishedCourses[1], 'progress' => 45, 'enrolled_days_ago' => 25, 'completed' => false],
                    ['course' => $publishedCourses[6], 'progress' => 55, 'enrolled_days_ago' => 35, 'completed' => false],
                ],
            ],
            // Student 5: Multiple enrollments, varying progress
            [
                'user' => $students[4],
                'courses' => [
                    ['course' => $publishedCourses[0], 'progress' => 90, 'enrolled_days_ago' => 40, 'completed' => false],
                    ['course' => $publishedCourses[2], 'progress' => 70, 'enrolled_days_ago' => 30, 'completed' => false],
                    ['course' => $publishedCourses[7], 'progress' => 35, 'enrolled_days_ago' => 15, 'completed' => false],
                ],
            ],
            // Student 6: Recently enrolled
            [
                'user' => $students[5],
                'courses' => [
                    ['course' => $publishedCourses[3], 'progress' => 15, 'enrolled_days_ago' => 7, 'completed' => false],
                ],
            ],
            // Student 7: Power user with many enrollments
            [
                'user' => $students[6],
                'courses' => [
                    ['course' => $publishedCourses[0], 'progress' => 100, 'enrolled_days_ago' => 120, 'completed' => true],
                    ['course' => $publishedCourses[1], 'progress' => 100, 'enrolled_days_ago' => 100, 'completed' => true],
                    ['course' => $publishedCourses[4], 'progress' => 75, 'enrolled_days_ago' => 45, 'completed' => false],
                    ['course' => $publishedCourses[5], 'progress' => 50, 'enrolled_days_ago' => 30, 'completed' => false],
                ],
            ],
            // Student 8: Inactive user
            [
                'user' => $students[7],
                'courses' => [
                    ['course' => $publishedCourses[0], 'progress' => 5, 'enrolled_days_ago' => 60, 'completed' => false],
                ],
            ],
            // Student 9: Focused on one course
            [
                'user' => $students[8],
                'courses' => [
                    ['course' => $publishedCourses[6], 'progress' => 85, 'enrolled_days_ago' => 40, 'completed' => false],
                ],
            ],
            // Student 10: Multiple completed
            [
                'user' => $students[9],
                'courses' => [
                    ['course' => $publishedCourses[2], 'progress' => 100, 'enrolled_days_ago' => 80, 'completed' => true],
                    ['course' => $publishedCourses[7], 'progress' => 100, 'enrolled_days_ago' => 50, 'completed' => true],
                    ['course' => $publishedCourses[8], 'progress' => 40, 'enrolled_days_ago' => 20, 'completed' => false],
                ],
            ],
        ];

        foreach ($enrollmentData as $data) {
            foreach ($data['courses'] as $courseData) {
                $enrolledAt = Carbon::now()->subDays($courseData['enrolled_days_ago']);
                $completedAt = $courseData['completed']
                    ? $enrolledAt->copy()->addDays(rand(20, $courseData['enrolled_days_ago'] - 5))
                    : null;

                Enrollment::create([
                    'user_id' => $data['user']->id,
                    'course_id' => $courseData['course']->id,
                    'enrolled_at' => $enrolledAt,
                    'completed_at' => $completedAt,
                    'progress' => $courseData['progress'],
                ]);
            }
        }
    }
}
