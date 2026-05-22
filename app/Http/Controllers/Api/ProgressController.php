<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\LessonProgress;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Course;
use App\Services\CertificateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ProgressController extends Controller
{
    public function __construct(private readonly CertificateService $certificateService)
    {
    }

    private function transformCertificate(Certificate $certificate): array
    {
        return [
            'id' => $certificate->id,
            'user_id' => $certificate->user_id,
            'course_id' => $certificate->course_id,
            'certificate_number' => $certificate->certificate_number,
            'issued_at' => optional($certificate->issued_at)->toIso8601String(),
            'pdf_path' => $certificate->pdf_path,
            'pdf_url' => $certificate->pdf_url,
            'download_url' => url("/api/certificates/{$certificate->course_id}/download"),
            'user' => [
                'id' => $certificate->user->id,
                'name' => $certificate->user->name,
                'email' => $certificate->user->email,
            ],
            'course' => [
                'id' => $certificate->course->id,
                'title' => $certificate->course->title,
                'slug' => $certificate->course->slug,
                'instructor' => [
                    'id' => $certificate->course->instructor?->id,
                    'name' => $certificate->course->instructor?->name,
                ],
            ],
        ];
    }

    // Mark lesson as completed
    public function markLessonComplete(Request $request)
    {
        $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
        ]);

        $lesson = Lesson::findOrFail($request->lesson_id);
        $section = $lesson->section;
        $course = $section->course;

        // Check if user is enrolled
        $enrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment) {
            return response()->json(['message' => 'Not enrolled in this course'], 403);
        }

        // Mark lesson as complete
        $progress = LessonProgress::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'lesson_id' => $request->lesson_id,
            ],
            [
                'completed' => true,
                'completed_at' => now(),
            ]
        );

        // Update course progress
        $this->updateCourseProgress($enrollment, $course);

        $certificateData = null;

        if ((int) $enrollment->fresh()->progress >= 100) {
            try {
                Log::info("Attempting to generate certificate for course {$course->id} and user " . Auth::id());
                $certificate = $this->certificateService->ensureForCourse(Auth::user(), $course);
                $certificateData = $this->transformCertificate($certificate);
                Log::info("Certificate generated successfully for course {$course->id} and user " . Auth::id());
            } catch (\Exception $e) {
                Log::error("Certificate generation failed for course {$course->id} and user " . Auth::id() . ": " . $e->getMessage());
                // Don't throw - let the lesson completion succeed even if certificate generation fails
            }
        }

        return response()->json([
            'message' => 'Lesson marked as complete',
            'progress' => $progress,
            'course_progress' => $enrollment->fresh()->progress,
            'certificate' => $certificateData,
        ]);
    }

    // Get user's progress for a course
    public function getCourseProgress($courseId)
    {
        $enrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $courseId)
            ->firstOrFail();

        $course = Course::with(['sections.lessons'])->findOrFail($courseId);

        // Get all lesson IDs for this course
        $allLessonIds = [];
        foreach ($course->sections as $section) {
            foreach ($section->lessons as $lesson) {
                $allLessonIds[] = $lesson->id;
            }
        }

        // Get completed lessons
        $completedLessons = LessonProgress::where('user_id', Auth::id())
            ->whereIn('lesson_id', $allLessonIds)
            ->where('completed', true)
            ->pluck('lesson_id')
            ->toArray();

        return response()->json([
            'enrollment' => $enrollment,
            'total_lessons' => count($allLessonIds),
            'completed_lessons' => count($completedLessons),
            'progress_percentage' => $enrollment->progress,
            'completed_lesson_ids' => $completedLessons,
        ]);
    }

    // Get user's progress for all enrolled courses
    public function myProgress(Request $request)
    {
        $perPage = $request->input('per_page', 10);

        $enrollments = Enrollment::with('course')
            ->where('user_id', Auth::id())
            ->paginate($perPage);

        $progressData = [];
        foreach ($enrollments as $enrollment) {
            $course = $enrollment->course;

            // Count total lessons
            $totalLessons = DB::table('lessons')
                ->join('sections', 'lessons.section_id', '=', 'sections.id')
                ->where('sections.course_id', $course->id)
                ->count();

            // Count completed lessons
            $completedLessons = LessonProgress::where('user_id', Auth::id())
                ->whereHas('lesson.section', function($q) use ($course) {
                    $q->where('course_id', $course->id);
                })
                ->where('completed', true)
                ->count();

            $progressData[] = [
                'course' => $course,
                'enrollment' => $enrollment,
                'total_lessons' => $totalLessons,
                'completed_lessons' => $completedLessons,
                'progress_percentage' => $enrollment->progress,
            ];
        }

        return response()->json([
            'data' => $progressData,
            'pagination' => [
                'current_page' => $enrollments->currentPage(),
                'last_page' => $enrollments->lastPage(),
                'per_page' => $enrollments->perPage(),
                'total' => $enrollments->total(),
                'from' => $enrollments->firstItem(),
                'to' => $enrollments->lastItem(),
            ]
        ]);
    }

    // Helper: Update course progress percentage
    private function updateCourseProgress($enrollment, $course)
    {
        // Count total lessons
        $totalLessons = DB::table('lessons')
            ->join('sections', 'lessons.section_id', '=', 'sections.id')
            ->where('sections.course_id', $course->id)
            ->count();

        if ($totalLessons == 0) {
            return;
        }

        // Count completed lessons
        $completedLessons = LessonProgress::where('user_id', $enrollment->user_id)
            ->whereHas('lesson.section', function($q) use ($course) {
                $q->where('course_id', $course->id);
            })
            ->where('completed', true)
            ->count();

        $progress = round(($completedLessons / $totalLessons) * 100);

        $enrollment->update([
            'progress' => $progress,
            'completed_at' => $progress >= 100 ? now() : null,
        ]);

        if ($progress >= 100) {
            try {
                Log::info("Attempting to generate certificate in updateCourseProgress for course {$course->id} and user {$enrollment->user_id}");
                $this->certificateService->ensureForCourse($enrollment->user, $course);
                Log::info("Certificate generated successfully in updateCourseProgress for course {$course->id} and user {$enrollment->user_id}");
            } catch (\Exception $e) {
                Log::error("Certificate generation failed in updateCourseProgress for course {$course->id} and user {$enrollment->user_id}: " . $e->getMessage());
                // Don't throw - let the progress update succeed even if certificate generation fails
            }
        }
    }
}
