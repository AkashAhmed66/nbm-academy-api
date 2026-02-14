<?php

namespace Database\Seeders;

use App\Models\LessonProgress;
use App\Models\Enrollment;
use App\Models\Lesson;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LessonProgressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $enrollments = Enrollment::with('course.sections.lessons')->get();

        foreach ($enrollments as $enrollment) {
            $allLessons = [];

            // Get all lessons for this course
            foreach ($enrollment->course->sections as $section) {
                foreach ($section->lessons as $lesson) {
                    $allLessons[] = $lesson;
                }
            }

            if (empty($allLessons)) {
                continue;
            }

            // Calculate how many lessons to mark as completed based on progress
            $totalLessons = count($allLessons);
            $completedCount = (int) (($enrollment->progress / 100) * $totalLessons);

            // Mark lessons as completed
            for ($i = 0; $i < $completedCount; $i++) {
                if (isset($allLessons[$i])) {
                    $daysAfterEnrollment = rand(1,
                        $enrollment->completed_at
                            ? $enrollment->enrolled_at->diffInDays($enrollment->completed_at)
                            : $enrollment->enrolled_at->diffInDays(now())
                    );

                    LessonProgress::create([
                        'user_id' => $enrollment->user_id,
                        'lesson_id' => $allLessons[$i]->id,
                        'completed' => true,
                        'completed_at' => $enrollment->enrolled_at->copy()->addDays($daysAfterEnrollment),
                    ]);
                }
            }
        }
    }
}
