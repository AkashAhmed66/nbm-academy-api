<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Certificate;
use App\Models\Course;
use App\Services\CertificateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    public function __construct(private readonly CertificateService $certificateService)
    {
    }

    private function transform(Certificate $certificate): array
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
            'verification_url' => $this->certificateService->verificationUrl($certificate),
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

    public function index(Request $request)
    {
        $certificates = Certificate::with(['course.instructor', 'user'])
            ->where('user_id', Auth::id())
            ->latest('issued_at')
            ->get()
            ->map(fn (Certificate $certificate) => $this->transform($certificate));

        return response()->json(['data' => $certificates]);
    }

    public function show(int $courseId)
    {
        $course = Course::with('instructor')->findOrFail($courseId);

        $enrollment = Enrollment::query()
            ->where('user_id', Auth::id())
            ->where('course_id', $courseId)
            ->firstOrFail();
        if ((int) $enrollment->progress < 100) {
            return response()->json(['message' => 'Certificate is available after course completion.'], 404);
        }

        $certificate = $this->certificateService->ensureForCourse(Auth::user(), $course);

        return response()->json(['data' => $this->transform($certificate)]);
    }

    public function download(int $courseId)
    {
        $course = Course::findOrFail($courseId);

        $enrollment = Enrollment::query()
            ->where('user_id', Auth::id())
            ->where('course_id', $courseId)
            ->firstOrFail();
        if ((int) $enrollment->progress < 100) {
            return response()->json(['message' => 'Certificate is available after course completion.'], 404);
        }

        $certificate = $this->certificateService->ensureForCourse(Auth::user(), $course);

        if (!$certificate->pdf_path || !Storage::disk('public')->exists($certificate->pdf_path)) {
            return response()->json(['message' => 'Certificate file is missing.'], 404);
        }

        return response()->download(
            Storage::disk('public')->path($certificate->pdf_path),
            'certificate-' . $certificate->certificate_number . '.pdf'
        );
    }

    public function preview(int $courseId)
    {
        $course = Course::findOrFail($courseId);

        $enrollment = Enrollment::query()
            ->where('user_id', Auth::id())
            ->where('course_id', $courseId)
            ->firstOrFail();
        if ((int) $enrollment->progress < 100) {
            return response()->json(['message' => 'Certificate is available after course completion.'], 404);
        }

        $certificate = $this->certificateService->ensureForCourse(Auth::user(), $course);

        if (!$certificate->pdf_path || !Storage::disk('public')->exists($certificate->pdf_path)) {
            return response()->json(['message' => 'Certificate file is missing.'], 404);
        }

        return response()->file(
            Storage::disk('public')->path($certificate->pdf_path),
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="certificate-' . $certificate->certificate_number . '.pdf"',
            ]
        );
    }

    /**
     * Public certificate verification (no authentication required).
     * Looks a certificate up by its number — used by the QR code link
     * and the public "Verify a certificate" page.
     */
    public function verify(string $number)
    {
        $certificate = Certificate::with(['course.instructor', 'user'])
            ->where('certificate_number', $number)
            ->first();

        if (!$certificate) {
            return response()->json([
                'valid' => false,
                'message' => 'No certificate was found with this number.',
            ], 404);
        }

        return response()->json([
            'valid' => true,
            'data' => [
                'certificate_number' => $certificate->certificate_number,
                'recipient_name' => $certificate->user->name,
                'course_title' => $certificate->course->title,
                'instructor_name' => $certificate->course->instructor?->name,
                'issued_at' => optional($certificate->issued_at)->toIso8601String(),
                'verification_url' => $this->certificateService->verificationUrl($certificate),
                'has_pdf' => (bool) $certificate->pdf_path,
            ],
        ]);
    }

    /**
     * Public inline PDF for a verified certificate (no authentication required).
     * Backs the embedded certificate preview on the verification / QR page.
     */
    public function verifyPdf(string $number)
    {
        $certificate = Certificate::with(['user', 'course.instructor'])
            ->where('certificate_number', $number)
            ->first();

        if (!$certificate) {
            return response()->json(['message' => 'Certificate not found.'], 404);
        }

        // Self-heal: (re)generate the PDF if it is missing on disk.
        if (!$certificate->pdf_path || !Storage::disk('public')->exists($certificate->pdf_path)) {
            $certificate = $this->certificateService->generatePdf($certificate);
        }

        if (!$certificate->pdf_path || !Storage::disk('public')->exists($certificate->pdf_path)) {
            return response()->json(['message' => 'Certificate file is missing.'], 404);
        }

        return response()->file(
            Storage::disk('public')->path($certificate->pdf_path),
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="certificate-' . $certificate->certificate_number . '.pdf"',
            ]
        );
    }
}
