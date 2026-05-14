<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Section;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class LessonController extends Controller
{
    private function clearLessonFiles(Lesson $lesson): void
    {
        if ($lesson->video_file_path) {
            Storage::disk('public')->delete($lesson->video_file_path);
        }
        if ($lesson->pdf_file_path) {
            Storage::disk('public')->delete($lesson->pdf_file_path);
        }
        if ($lesson->attachment_file_path) {
            Storage::disk('public')->delete($lesson->attachment_file_path);
        }
        if ($lesson->pptx_file_path) {
            Storage::disk('public')->delete($lesson->pptx_file_path);
        }
    }

    private function parseQuizQuestions(Request $request): ?array
    {
        $quizQuestions = $request->input('quiz_questions');

        if (is_array($quizQuestions)) {
            return $quizQuestions;
        }

        if (is_string($quizQuestions) && trim($quizQuestions) !== '') {
            $decoded = json_decode($quizQuestions, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw ValidationException::withMessages([
                    'quiz_questions' => 'Quiz questions must be valid JSON.',
                ]);
            }

            return $decoded;
        }

        return null;
    }

    private function normalizeQuizQuestions(?array $quizQuestions): array
    {
        if (!$quizQuestions) {
            return [];
        }

        $normalizedQuestions = [];

        foreach ($quizQuestions as $index => $question) {
            if (!is_array($question)) {
                throw ValidationException::withMessages([
                    'quiz_questions' => 'Each quiz question must be an object.',
                ]);
            }

            $questionText = trim((string) ($question['question'] ?? ''));
            if ($questionText === '') {
                throw ValidationException::withMessages([
                    'quiz_questions' => 'Each quiz question requires question text.',
                ]);
            }

            $questionType = $question['questionType'] ?? $question['question_type'] ?? null;
            $questionType = is_string($questionType) ? strtolower(trim($questionType)) : '';

            $legacyCorrectAnswer = $question['correctAnswer'] ?? null;
            $correctAnswers = $question['correctAnswers'] ?? $question['correct_answers'] ?? null;

            if ($questionType === '') {
                $questionType = is_array($correctAnswers) && count($correctAnswers) > 1
                    ? 'multiple_answer'
                    : 'single_answer';
            }

            if (!in_array($questionType, ['yes_no', 'single_answer', 'multiple_answer'], true)) {
                throw ValidationException::withMessages([
                    'quiz_questions' => 'Quiz questions must use yes_no, single_answer, or multiple_answer.',
                ]);
            }

            $options = $questionType === 'yes_no'
                ? ['Yes', 'No']
                : (isset($question['options']) && is_array($question['options'])
                    ? array_values(array_map(fn ($option) => trim((string) $option), $question['options']))
                    : []);

            if ($questionType !== 'yes_no') {
                $options = array_values(array_filter($options, fn (string $option): bool => $option !== ''));

                if (count($options) < 2) {
                    throw ValidationException::withMessages([
                        'quiz_questions' => 'Quiz questions must include at least two options.',
                    ]);
                }
            }

            if ($correctAnswers === null) {
                $correctAnswers = $legacyCorrectAnswer !== null && $legacyCorrectAnswer !== '' ? [$legacyCorrectAnswer] : [];
            }

            if (!is_array($correctAnswers)) {
                $correctAnswers = [$correctAnswers];
            }

            $correctAnswers = array_values(array_unique(array_map('intval', $correctAnswers)));

            if ($questionType === 'single_answer' || $questionType === 'yes_no') {
                if (count($correctAnswers) !== 1) {
                    throw ValidationException::withMessages([
                        'quiz_questions' => 'Single answer and yes/no questions must have exactly one correct answer.',
                    ]);
                }
            }

            if ($questionType === 'multiple_answer' && count($correctAnswers) < 1) {
                throw ValidationException::withMessages([
                    'quiz_questions' => 'Multiple answer questions must have at least one correct answer.',
                ]);
            }

            foreach ($correctAnswers as $correctAnswer) {
                if ($correctAnswer < 0 || $correctAnswer >= count($options)) {
                    throw ValidationException::withMessages([
                        'quiz_questions' => 'Quiz question correct answers must match the available options.',
                    ]);
                }
            }

            $normalizedQuestions[] = [
                'question' => $questionText,
                'questionType' => $questionType,
                'options' => array_values($options),
                'correctAnswers' => $correctAnswers,
                'correctAnswer' => $correctAnswers[0] ?? null,
            ];
        }

        return $normalizedQuestions;
    }

    private function storeLessonFile(Request $request, string $fieldName, string $directory): ?string
    {
        if (!$request->hasFile($fieldName)) {
            return null;
        }

        return $request->file($fieldName)->store($directory, 'public');
    }

    private function validateLessonTypePayload(Request $request, ?Lesson $lesson = null): array
    {
        $type = $request->input('type');
        $resourceType = $request->input('resource_type');
        $quizQuestions = $this->parseQuizQuestions($request);
        $normalizedQuizQuestions = [];

        if ($type === 'article' && blank($request->input('content'))) {
            throw ValidationException::withMessages([
                'content' => 'Article lessons require content.',
            ]);
        }

        if ($type === 'resource') {
            if (!$resourceType) {
                throw ValidationException::withMessages([
                    'resource_type' => 'Resource type is required for resource lessons.',
                ]);
            }

            if (!in_array($resourceType, ['pdf', 'pptx', 'video_link', 'video_file'], true)) {
                throw ValidationException::withMessages([
                    'resource_type' => 'Invalid resource type selected.',
                ]);
            }

            if ($resourceType === 'video_link' && blank($request->input('video_url'))) {
                throw ValidationException::withMessages([
                    'video_url' => 'Video link is required for this resource type.',
                ]);
            }

            if ($resourceType === 'video_file' && !$request->hasFile('video_file') && !($lesson && $lesson->resource_type === 'video_file' && $lesson->video_file_path)) {
                throw ValidationException::withMessages([
                    'video_file' => 'Video file is required for this resource type.',
                ]);
            }

            if ($resourceType === 'pdf' && !$request->hasFile('pdf_file') && !($lesson && $lesson->resource_type === 'pdf' && $lesson->pdf_file_path)) {
                throw ValidationException::withMessages([
                    'pdf_file' => 'PDF file is required for this resource type.',
                ]);
            }

            if ($resourceType === 'pptx' && !$request->hasFile('pptx_file') && !($lesson && $lesson->resource_type === 'pptx' && $lesson->pptx_file_path)) {
                throw ValidationException::withMessages([
                    'pptx_file' => 'PPTX file is required for this resource type.',
                ]);
            }
        }

        if ($type === 'quiz') {
            $normalizedQuizQuestions = $this->normalizeQuizQuestions($quizQuestions ?? ($lesson?->quiz_questions ?? []));

            if (count($normalizedQuizQuestions) === 0) {
                throw ValidationException::withMessages([
                    'quiz_questions' => 'Quiz lessons require at least one quiz question.',
                ]);
            }
        }

        return $normalizedQuizQuestions;
    }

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
            'type' => 'required|in:article,resource,quiz',
            'resource_type' => 'nullable|string',
            'video_url' => 'nullable|string',
            'video_file' => 'nullable|file|mimes:mp4,mov,avi,webm,mkv|max:51200',
            'pdf_file' => 'nullable|file|mimes:pdf|max:51200',
            'attachment_file' => 'nullable|file|mimes:doc,docx,txt,zip,rar,csv,xls,xlsx|max:51200',
            'pptx_file' => 'nullable|file|mimes:ppt,pptx|max:51200',
            'duration' => 'required|integer|min:0',
            'order' => 'required|integer',
            'is_preview' => 'boolean',
            'quiz_questions' => 'nullable',
        ]);

        $normalizedQuizQuestions = $this->validateLessonTypePayload($request);

        // Verify course exists and instructor owns it
        $section = Section::findOrFail($request->section_id);
        $course = Course::find($section->course_id);
        if (!$course) {
            abort(404, 'Course not found.');
        }

        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'You are not authorized to manage lessons for this course.');
        }

        $type = $request->type;
        $resourceType = $type === 'resource' ? $request->input('resource_type') : null;

        $lesson = Lesson::create([
            'section_id' => $request->section_id,
            'title' => $request->title,
            'content' => $type === 'article' ? $request->content : null,
            'type' => $type,
            'resource_type' => $resourceType,
            'video_url' => $resourceType === 'video_link' ? $request->video_url : null,
            'video_file_path' => $resourceType === 'video_file' ? $this->storeLessonFile($request, 'video_file', 'lessons/videos') : null,
            'pdf_file_path' => $resourceType === 'pdf' ? $this->storeLessonFile($request, 'pdf_file', 'lessons/pdfs') : null,
            'attachment_file_path' => $resourceType === 'pdf' ? $this->storeLessonFile($request, 'attachment_file', 'lessons/files') : null,
            'pptx_file_path' => $resourceType === 'pptx' ? $this->storeLessonFile($request, 'pptx_file', 'lessons/pptx') : null,
            'duration' => $request->duration,
            'order' => $request->order,
            'is_preview' => $request->is_preview ?? false,
            'quiz_questions' => $type === 'quiz' ? $normalizedQuizQuestions : null,
        ]);

        return response()->json($lesson, 201);
    }

    // Update lesson (Instructor only - own courses)
    public function update(Request $request, $id)
    {
        $lesson = Lesson::findOrFail($id);

        // Verify course exists and instructor owns it
        $section = Section::findOrFail($lesson->section_id);
        $course = Course::find($section->course_id);
        if (!$course) {
            abort(404, 'Course not found.');
        }

        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'You are not authorized to manage lessons for this course.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'type' => 'required|in:article,resource,quiz',
            'resource_type' => 'nullable|string',
            'video_url' => 'nullable|string',
            'video_file' => 'nullable|file|mimes:mp4,mov,avi,webm,mkv|max:51200',
            'pdf_file' => 'nullable|file|mimes:pdf|max:51200',
            'attachment_file' => 'nullable|file|mimes:doc,docx,txt,zip,rar,csv,xls,xlsx|max:51200',
            'pptx_file' => 'nullable|file|mimes:ppt,pptx|max:51200',
            'duration' => 'required|integer|min:0',
            'order' => 'required|integer',
            'is_preview' => 'boolean',
            'quiz_questions' => 'nullable',
        ]);

        $normalizedQuizQuestions = $this->validateLessonTypePayload($request, $lesson);

        $type = $request->type;
        $resourceType = $type === 'resource' ? $request->input('resource_type') : null;

        if ($lesson->type !== 'resource' || $lesson->resource_type !== $resourceType) {
            $this->clearLessonFiles($lesson);
        }

        if ($request->hasFile('video_file') && $lesson->video_file_path) {
            Storage::disk('public')->delete($lesson->video_file_path);
        }
        if ($request->hasFile('pdf_file') && $lesson->pdf_file_path) {
            Storage::disk('public')->delete($lesson->pdf_file_path);
        }
        if ($request->hasFile('attachment_file') && $lesson->attachment_file_path) {
            Storage::disk('public')->delete($lesson->attachment_file_path);
        }
        if ($request->hasFile('pptx_file') && $lesson->pptx_file_path) {
            Storage::disk('public')->delete($lesson->pptx_file_path);
        }

        $lesson->update([
            'title' => $request->title,
            'content' => $type === 'article' ? $request->content : null,
            'type' => $type,
            'resource_type' => $resourceType,
            'video_url' => $resourceType === 'video_link' ? $request->video_url : null,
            'video_file_path' => $resourceType === 'video_file'
                ? ($request->hasFile('video_file')
                    ? $this->storeLessonFile($request, 'video_file', 'lessons/videos')
                    : $lesson->video_file_path)
                : null,
            'pdf_file_path' => $resourceType === 'pdf'
                ? ($request->hasFile('pdf_file')
                    ? $this->storeLessonFile($request, 'pdf_file', 'lessons/pdfs')
                    : $lesson->pdf_file_path)
                : null,
            'attachment_file_path' => $resourceType === 'pdf'
                ? ($request->hasFile('attachment_file')
                    ? $this->storeLessonFile($request, 'attachment_file', 'lessons/files')
                    : $lesson->attachment_file_path)
                : null,
            'pptx_file_path' => $resourceType === 'pptx'
                ? ($request->hasFile('pptx_file')
                    ? $this->storeLessonFile($request, 'pptx_file', 'lessons/pptx')
                    : $lesson->pptx_file_path)
                : null,
            'duration' => $request->duration,
            'order' => $request->order,
            'is_preview' => $request->is_preview ?? $lesson->is_preview,
            'quiz_questions' => $type === 'quiz' ? $normalizedQuizQuestions : null,
        ]);

        return response()->json($lesson);
    }

    // Delete lesson (Instructor only - own courses)
    public function destroy($id)
    {
        $lesson = Lesson::findOrFail($id);

        // Verify course exists and instructor owns it
        $section = Section::findOrFail($lesson->section_id);
        $course = Course::find($section->course_id);
        if (!$course) {
            abort(404, 'Course not found.');
        }

        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'You are not authorized to manage lessons for this course.');
        }

        $this->clearLessonFiles($lesson);

        $lesson->delete();

        return response()->json(['message' => 'Lesson deleted successfully']);
    }
}
