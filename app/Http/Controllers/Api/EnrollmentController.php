<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{
    // Get user's enrolled courses
    public function myCourses(Request $request)
    {
        $perPage = $request->input('per_page', 12);

        $enrollments = Enrollment::with(['course.instructor', 'course.category'])
            ->where('user_id', Auth::id())
            ->orderBy('enrolled_at', 'desc')
            ->paginate($perPage);

        return response()->json($enrollments);
    }

    // Enroll in a course
    public function enroll(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
        ]);

        $course = Course::where('id', $request->course_id)
            ->where('status', 'published')
            ->firstOrFail();

        // Check if already enrolled
        $existingEnrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $request->course_id)
            ->first();

        if ($existingEnrollment) {
            return response()->json(['message' => 'Already enrolled in this course'], 400);
        }

        $enrollment = Enrollment::create([
            'user_id' => Auth::id(),
            'course_id' => $request->course_id,
        ]);

        return response()->json([
            'message' => 'Successfully enrolled in course',
            'enrollment' => $enrollment->load('course')
        ], 201);
    }

    // Get enrollment details
    public function show($courseId)
    {
        $enrollment = Enrollment::with(['course.sections.lessons'])
            ->where('user_id', Auth::id())
            ->where('course_id', $courseId)
            ->firstOrFail();

        return response()->json($enrollment);
    }

    // Get course statistics for instructor
    public function courseStats($courseId)
    {
        $course = Course::where('id', $courseId)
            ->where('instructor_id', Auth::id())
            ->firstOrFail();

        $stats = [
            'total_enrollments' => $course->enrollments()->count(),
            'completed' => $course->enrollments()->whereNotNull('completed_at')->count(),
            'in_progress' => $course->enrollments()->whereNull('completed_at')->count(),
            'average_progress' => $course->enrollments()->avg('progress'),
            'revenue' => $course->enrollments()->count() * $course->price,
        ];

        return response()->json($stats);
    }

    // Admin: enroll any user to any course
    public function adminEnroll(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'course_id' => 'required|exists:courses,id',
        ]);

        $user = User::findOrFail($request->user_id);
        $course = Course::findOrFail($request->course_id);

        $existingEnrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        if ($existingEnrollment) {
            return response()->json([
                'message' => 'This user is already enrolled in the selected course.'
            ], 400);
        }

        $enrollment = Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
            'progress' => 0,
        ]);

        return response()->json([
            'message' => 'User enrolled successfully by admin.',
            'enrollment' => $enrollment->load(['user', 'course']),
        ], 201);
    }
}
