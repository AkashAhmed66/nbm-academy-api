<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\EnrollmentRequest;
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
            'requested_email' => 'required|email|max:255',
            'country_code' => ['required', 'string', 'max:10', 'regex:/^\+[1-9][0-9]{0,8}$/'],
            'contact_number' => ['required', 'string', 'max:30', 'regex:/^[0-9]{6,20}$/'],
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

        $existingPendingRequest = EnrollmentRequest::where('user_id', Auth::id())
            ->where('course_id', $request->course_id)
            ->where('status', 'pending')
            ->first();

        if ($existingPendingRequest) {
            return response()->json(['message' => 'An enrollment request is already pending for this course.'], 409);
        }

        $enrollmentRequest = EnrollmentRequest::create([
            'user_id' => Auth::id(),
            'course_id' => $request->course_id,
            'requested_email' => $request->requested_email,
            'country_code' => $request->country_code,
            'contact_number' => $request->contact_number,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Enrollment request submitted successfully. It is pending admin approval.',
            'request' => $enrollmentRequest->load('course')
        ], 201);
    }

    // Get enrollment requests for the authenticated user
    public function myRequests(Request $request)
    {
        $perPage = (int) $request->input('per_page', 10);

        $requests = EnrollmentRequest::with(['course'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate($perPage);

        return response()->json($requests);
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

    // Admin: list enrollment requests
    public function adminRequests(Request $request)
    {
        $perPage = (int) $request->input('per_page', 15);
        $status = $request->input('status');
        $search = trim((string) $request->input('search', ''));

        $query = EnrollmentRequest::with(['user:id,name,email', 'course:id,title', 'reviewer:id,name'])
            ->latest();

        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('requested_email', 'like', "%{$search}%")
                    ->orWhere('contact_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('course', function ($courseQuery) use ($search) {
                        $courseQuery->where('title', 'like', "%{$search}%");
                    });
            });
        }

        return response()->json($query->paginate($perPage));
    }

    // Admin: approve or reject enrollment request
    public function reviewRequest(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $enrollmentRequest = EnrollmentRequest::with(['user', 'course'])->findOrFail($id);

        if ($enrollmentRequest->status !== 'pending') {
            return response()->json([
                'message' => 'Only pending requests can be reviewed.'
            ], 400);
        }

        if ($request->action === 'approve') {
            $existingEnrollment = Enrollment::where('user_id', $enrollmentRequest->user_id)
                ->where('course_id', $enrollmentRequest->course_id)
                ->first();

            if (!$existingEnrollment) {
                Enrollment::create([
                    'user_id' => $enrollmentRequest->user_id,
                    'course_id' => $enrollmentRequest->course_id,
                    'enrolled_at' => now(),
                    'progress' => 0,
                ]);
            }
        }

        $enrollmentRequest->status = $request->action === 'approve' ? 'approved' : 'rejected';
        $enrollmentRequest->admin_note = $request->admin_note;
        $enrollmentRequest->reviewed_by = Auth::id();
        $enrollmentRequest->reviewed_at = now();
        $enrollmentRequest->save();

        return response()->json([
            'message' => $request->action === 'approve'
                ? 'Enrollment request approved successfully.'
                : 'Enrollment request rejected successfully.',
            'request' => $enrollmentRequest->load(['user:id,name,email', 'course:id,title', 'reviewer:id,name']),
        ]);
    }
}
