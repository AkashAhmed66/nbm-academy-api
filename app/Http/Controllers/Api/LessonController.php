<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Section;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LessonController extends Controller
{
    // Get all lessons of a section
    public function index($sectionId)
    {
        $lessons = Lesson::where('section_id', $sectionId)
            ->orderBy('order')
            ->get();

        return response()->json($lessons);
    }

    // Get single lesson
    public function show($id)
    {
        $lesson = Lesson::with('section.course')->findOrFail($id);
        return response()->json($lesson);
    }

    // Create lesson (Instructor only - own courses)
    public function store(Request $request)
    {
        $request->validate([
            'section_id' => 'required|exists:sections,id',
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'type' => 'required|in:video,article,quiz',
            'video_url' => 'nullable|string',
            'duration' => 'required|integer|min:0',
            'order' => 'required|integer',
            'is_preview' => 'boolean',
        ]);

        // Verify course ownership through section
        $section = Section::findOrFail($request->section_id);
        $course = Course::where('id', $section->course_id)
            ->where('instructor_id', Auth::id())
            ->firstOrFail();

        $lesson = Lesson::create([
            'section_id' => $request->section_id,
            'title' => $request->title,
            'content' => $request->content,
            'type' => $request->type,
            'video_url' => $request->video_url,
            'duration' => $request->duration,
            'order' => $request->order,
            'is_preview' => $request->is_preview ?? false,
        ]);

        return response()->json($lesson, 201);
    }

    // Update lesson (Instructor only - own courses)
    public function update(Request $request, $id)
    {
        $lesson = Lesson::findOrFail($id);

        // Verify course ownership
        $section = Section::findOrFail($lesson->section_id);
        $course = Course::where('id', $section->course_id)
            ->where('instructor_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'type' => 'required|in:video,article,quiz',
            'video_url' => 'nullable|string',
            'duration' => 'required|integer|min:0',
            'order' => 'required|integer',
            'is_preview' => 'boolean',
        ]);

        $lesson->update([
            'title' => $request->title,
            'content' => $request->content,
            'type' => $request->type,
            'video_url' => $request->video_url,
            'duration' => $request->duration,
            'order' => $request->order,
            'is_preview' => $request->is_preview ?? $lesson->is_preview,
        ]);

        return response()->json($lesson);
    }

    // Delete lesson (Instructor only - own courses)
    public function destroy($id)
    {
        $lesson = Lesson::findOrFail($id);

        // Verify course ownership
        $section = Section::findOrFail($lesson->section_id);
        $course = Course::where('id', $section->course_id)
            ->where('instructor_id', Auth::id())
            ->firstOrFail();

        $lesson->delete();

        return response()->json(['message' => 'Lesson deleted successfully']);
    }
}
