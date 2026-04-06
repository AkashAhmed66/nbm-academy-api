<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Auth::user()
            ->favoriteCourses()
            ->with(['instructor', 'category'])
            ->where('status', 'published')
            ->latest('favorites.created_at')
            ->get();

        $favorites->each(function ($course) {
            $course->is_favorited = true;
            $course->average_rating = $course->averageRating();
            $course->total_students = $course->totalStudents();
        });

        return response()->json($favorites);
    }

    public function store($courseId)
    {
        $course = Course::where('id', $courseId)
            ->where('status', 'published')
            ->firstOrFail();

        Auth::user()->favoriteCourses()->syncWithoutDetaching([$course->id]);

        return response()->json([
            'message' => 'Course added to favorites',
            'is_favorited' => true,
        ]);
    }

    public function destroy($courseId)
    {
        Auth::user()->favoriteCourses()->detach($courseId);

        return response()->json([
            'message' => 'Course removed from favorites',
            'is_favorited' => false,
        ]);
    }
}
