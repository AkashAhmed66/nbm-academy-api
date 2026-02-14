<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SectionController extends Controller
{
    // Get all sections of a course
    public function index($courseId)
    {
        $sections = Section::where('course_id', $courseId)
            ->with('lessons')
            ->orderBy('order')
            ->get();

        return response()->json($sections);
    }

    // Get single section
    public function show($id)
    {
        $section = Section::with('lessons')->findOrFail($id);
        return response()->json($section);
    }

    // Create section (Instructor only - own courses)
    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'order' => 'required|integer',
        ]);

        // Verify course ownership
        $course = Course::where('id', $request->course_id)
            ->where('instructor_id', Auth::id())
            ->firstOrFail();

        $section = Section::create([
            'course_id' => $request->course_id,
            'title' => $request->title,
            'order' => $request->order,
        ]);

        return response()->json($section, 201);
    }

    // Update section (Instructor only - own courses)
    public function update(Request $request, $id)
    {
        $section = Section::findOrFail($id);

        // Verify course ownership
        $course = Course::where('id', $section->course_id)
            ->where('instructor_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'title' => 'required|string|max:255',
            'order' => 'required|integer',
        ]);

        $section->update([
            'title' => $request->title,
            'order' => $request->order,
        ]);

        return response()->json($section);
    }

    // Delete section (Instructor only - own courses)
    public function destroy($id)
    {
        $section = Section::findOrFail($id);

        // Verify course ownership
        $course = Course::where('id', $section->course_id)
            ->where('instructor_id', Auth::id())
            ->firstOrFail();

        $section->delete();

        return response()->json(['message' => 'Section deleted successfully']);
    }
}
