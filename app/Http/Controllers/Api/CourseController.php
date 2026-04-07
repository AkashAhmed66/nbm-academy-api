<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    // Get all published courses (public)
    public function index(Request $request)
    {
        $query = Course::with(['instructor', 'category'])
            ->where('status', 'published');

        $user = Auth::guard('api')->user();

        // Filter by category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by level
        if ($request->has('level')) {
            $query->where('level', $request->level);
        }

        // Search by title or description
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $courses = $query->paginate(12);

        $favoriteCourseIds = [];
        if ($user) {
            $favoriteCourseIds = $user->favoriteCourses()->pluck('courses.id')->toArray();
        }

        $courses->getCollection()->transform(function ($course) use ($favoriteCourseIds) {
            $course->is_favorited = in_array($course->id, $favoriteCourseIds, true);
            return $course;
        });

        return response()->json($courses);
    }

    // Get single course with sections and lessons
    public function show($id)
    {
        $course = Course::with([
            'instructor',
            'category',
            'sections.lessons',
            'reviews.user'
        ])->findOrFail($id);

        // Calculate average rating
        $course->average_rating = $course->averageRating();
        $course->total_students = $course->totalStudents();

        $user = Auth::guard('api')->user();
        $course->is_favorited = $user
            ? $user->favoriteCourses()->where('course_id', $course->id)->exists()
            : false;

        return response()->json($course);
    }

    // Get instructor's courses
    public function myCourses(Request $request)
    {
        $perPage = $request->input('per_page', 15);
        $user = $request->user();

        $coursesQuery = Course::with(['category', 'instructor'])
            ->withCount('enrollments as total_students')
            ->orderBy('created_at', 'desc')
            ;

        if (!$user->hasAnyRole(['admin', 'superadmin'])) {
            $coursesQuery->where('instructor_id', Auth::id());
        }

        $courses = $coursesQuery->paginate($perPage);

        return response()->json([
            'data' => $courses->items(),
            'pagination' => [
                'current_page' => $courses->currentPage(),
                'last_page' => $courses->lastPage(),
                'per_page' => $courses->perPage(),
                'total' => $courses->total(),
                'from' => $courses->firstItem(),
                'to' => $courses->lastItem(),
            ],
        ]);
    }

    public function adminAnalytics($courseId)
    {
        $course = Course::with(['instructor', 'category'])
            ->withCount('enrollments as total_students')
            ->findOrFail($courseId);

        $enrollments = Enrollment::with(['user:id,name,email,phone,bio,avatar'])
            ->where('course_id', $course->id)
            ->orderByDesc('enrolled_at')
            ->get();

        $reviews = Review::with(['user:id,name,email,phone,bio,avatar'])
            ->where('course_id', $course->id)
            ->orderByDesc('created_at')
            ->get();

        $totalSales = $enrollments->count();
        $price = (float) $course->price;

        return response()->json([
            'course' => $course,
            'analytics' => [
                'total_sales' => $totalSales,
                'total_revenue' => round($totalSales * $price, 2),
                'average_rating' => (float) ($course->averageRating() ?? 0),
                'total_reviews' => $reviews->count(),
                'completed_enrollments' => $enrollments->whereNotNull('completed_at')->count(),
                'in_progress_enrollments' => $enrollments->whereNull('completed_at')->count(),
                'average_progress' => round((float) ($enrollments->avg('progress') ?? 0), 2),
            ],
            'enrolled_users' => $enrollments->map(function ($enrollment) {
                $avatar = $enrollment->user?->avatar;

                if ($avatar && !str_starts_with($avatar, 'http://') && !str_starts_with($avatar, 'https://')) {
                    $avatar = asset(Storage::url($avatar));
                }

                return [
                    'enrollment_id' => $enrollment->id,
                    'enrolled_at' => $enrollment->enrolled_at,
                    'progress' => $enrollment->progress,
                    'completed_at' => $enrollment->completed_at,
                    'user' => [
                        'id' => $enrollment->user?->id,
                        'name' => $enrollment->user?->name,
                        'email' => $enrollment->user?->email,
                        'phone' => $enrollment->user?->phone,
                        'bio' => $enrollment->user?->bio,
                        'avatar_url' => $avatar,
                    ],
                ];
            })->values(),
            'reviews' => $reviews->map(function ($review) {
                $avatar = $review->user?->avatar;

                if ($avatar && !str_starts_with($avatar, 'http://') && !str_starts_with($avatar, 'https://')) {
                    $avatar = asset(Storage::url($avatar));
                }

                return [
                    'id' => $review->id,
                    'rating' => $review->rating,
                    'comment' => $review->comment,
                    'created_at' => $review->created_at,
                    'user' => [
                        'id' => $review->user?->id,
                        'name' => $review->user?->name,
                        'email' => $review->user?->email,
                        'phone' => $review->user?->phone,
                        'bio' => $review->user?->bio,
                        'avatar_url' => $avatar,
                    ],
                ];
            })->values(),
        ]);
    }

    // Create course (Instructor only)
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'what_you_will_learn' => 'nullable|string',
            'requirements' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'level' => 'required|in:beginner,intermediate,advanced',
            'thumbnail' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'preview_video' => 'nullable|string',
        ]);

        $thumbnailPath = $request->file('thumbnail')->store('courses/thumbnails', 'public');

        $course = Course::create([
            'instructor_id' => Auth::id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(),
            'description' => $request->description,
            'what_you_will_learn' => $request->what_you_will_learn,
            'requirements' => $request->requirements,
            'price' => $request->price,
            'level' => $request->level,
            'status' => 'draft',
            'thumbnail' => $thumbnailPath,
            'preview_video' => $request->preview_video,
        ]);

        return response()->json($course, 201);
    }

    // Update course (Instructor only - own courses)
    public function update(Request $request, $id)
    {
        $course = Course::where('id', $id)
            ->where('instructor_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'what_you_will_learn' => 'nullable|string',
            'requirements' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'level' => 'required|in:beginner,intermediate,advanced',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'preview_video' => 'nullable|string',
        ]);

        $thumbnailPath = $course->getRawOriginal('thumbnail');
        if ($request->hasFile('thumbnail')) {
            if ($thumbnailPath && !str_starts_with($thumbnailPath, 'http://') && !str_starts_with($thumbnailPath, 'https://')) {
                Storage::disk('public')->delete($thumbnailPath);
            }

            $thumbnailPath = $request->file('thumbnail')->store('courses/thumbnails', 'public');
        }

        $course->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . $course->id,
            'description' => $request->description,
            'what_you_will_learn' => $request->what_you_will_learn,
            'requirements' => $request->requirements,
            'price' => $request->price,
            'level' => $request->level,
            'thumbnail' => $thumbnailPath,
            'preview_video' => $request->preview_video,
        ]);

        return response()->json($course);
    }

    // Submit course for approval
    public function submitForApproval($id)
    {
        $course = Course::where('id', $id)
            ->where('instructor_id', Auth::id())
            ->firstOrFail();

        if ($course->status !== 'draft') {
            return response()->json(['message' => 'Course already submitted'], 400);
        }

        $course->update(['status' => 'pending']);

        return response()->json(['message' => 'Course submitted for approval', 'course' => $course]);
    }

    // Approve course (Admin only)
    public function approve($id)
    {
        $course = Course::findOrFail($id);
        $course->update(['status' => 'published']);

        return response()->json(['message' => 'Course approved and published', 'course' => $course]);
    }

    // Reject course (Admin only)
    public function reject(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        $course->update(['status' => 'rejected']);

        return response()->json(['message' => 'Course rejected', 'course' => $course]);
    }

    // Delete course
    public function destroy($id)
    {
        $course = Course::where('id', $id)
            ->where('instructor_id', Auth::id())
            ->firstOrFail();

        $thumbnailPath = $course->getRawOriginal('thumbnail');
        if ($thumbnailPath && !str_starts_with($thumbnailPath, 'http://') && !str_starts_with($thumbnailPath, 'https://')) {
            Storage::disk('public')->delete($thumbnailPath);
        }

        $course->delete();

        return response()->json(['message' => 'Course deleted successfully']);
    }

    // Get all pending courses (Admin only)
    public function pending(Request $request)
    {
        $perPage = $request->input('per_page', 15);

        $courses = Course::with(['instructor', 'category'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json($courses);
    }
}
