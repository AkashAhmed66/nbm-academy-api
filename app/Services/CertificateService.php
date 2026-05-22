<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CertificateService
{
    public function ensureForCourse(User $user, Course $course): Certificate
    {
        $certificate = Certificate::firstOrCreate(
            [
                'user_id' => $user->id,
                'course_id' => $course->id,
            ],
            [
                'certificate_number' => $this->generateCertificateNumber($user, $course),
                'issued_at' => now(),
            ]
        );

        if (!$certificate->certificate_number) {
            $certificate->certificate_number = $this->generateCertificateNumber($user, $course);
        }

        if (!$certificate->issued_at) {
            $certificate->issued_at = now();
        }

        $certificate->save();

        if (!$certificate->pdf_path || !Storage::disk('public')->exists($certificate->pdf_path)) {
            $certificate = $this->generatePdf($certificate->fresh(['user', 'course.instructor']));
        }

        return $certificate->fresh(['user', 'course.instructor']);
    }

    public function generatePdf(Certificate $certificate): Certificate
    {
        $certificate = $certificate->loadMissing(['user', 'course.instructor']);
        $pdfPath = $this->certificatePdfPath($certificate);

        try {
            Storage::disk('public')->makeDirectory('certificates');

            $backgroundPath = public_path('certificate/certificate-bg.jpg');
            if (file_exists($backgroundPath)) {
                Log::info("Starting certificate PDF generation for certificate ID: {$certificate->id}");
                $backgroundDataUri = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($backgroundPath));
            } else {
                Log::warning("Certificate background image not found at: $backgroundPath, using fallback background");
                $backgroundDataUri = 'data:image/svg+xml;base64,' . base64_encode($this->fallbackBackgroundSvg());
            }

            $pdf = Pdf::loadView('certificates.template', [
                'certificate' => $certificate,
                'backgroundDataUri' => $backgroundDataUri,
            ])->setPaper('a4', 'landscape');

            Log::info("PDF view loaded, generating output for certificate ID: {$certificate->id}");
            $pdfOutput = $pdf->output();

            Log::info("PDF output generated, saving to storage: $pdfPath");
            Storage::disk('public')->put($pdfPath, $pdfOutput);

            $certificate->update([
                'pdf_path' => $pdfPath,
            ]);

            Log::info("Certificate PDF generated successfully: $pdfPath");
        } catch (\Exception $e) {
            Log::error("Certificate PDF generation failed for certificate ID {$certificate->id}: " . $e->getMessage() . "\n" . $e->getTraceAsString());
            throw $e;
        }

        return $certificate->fresh(['user', 'course.instructor']);
    }

    public function getCertificatePdfPath(Certificate $certificate): string
    {
        return $this->certificatePdfPath($certificate);
    }

    private function certificatePdfPath(Certificate $certificate): string
    {
        return 'certificates/' . $certificate->certificate_number . '.pdf';
    }

    private function generateCertificateNumber(User $user, Course $course): string
    {
        return sprintf(
            'NBM-%s-%s-%s',
            $course->id,
            $user->id,
            Str::upper(Str::random(10))
        );
    }

        private function fallbackBackgroundSvg(): string
        {
                return <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 2970 2100" width="2970" height="2100">
    <defs>
        <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#f8fafc"/>
            <stop offset="100%" stop-color="#dbeafe"/>
        </linearGradient>
        <linearGradient id="ring" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#1d4ed8"/>
            <stop offset="100%" stop-color="#f59e0b"/>
        </linearGradient>
    </defs>
    <rect width="2970" height="2100" fill="url(#bg)"/>
    <rect x="80" y="80" width="2810" height="1940" rx="40" fill="none" stroke="url(#ring)" stroke-width="18"/>
    <circle cx="1485" cy="1050" r="440" fill="#ffffff" opacity="0.75"/>
    <circle cx="1485" cy="1050" r="320" fill="none" stroke="#1d4ed8" stroke-width="18" opacity="0.22"/>
    <path d="M1485 690l250 150-250 150-250-150z" fill="#f59e0b" opacity="0.28"/>
    <text x="1485" y="980" text-anchor="middle" font-family="Georgia, serif" font-size="82" fill="#1e3a8a">NBM Academy</text>
    <text x="1485" y="1100" text-anchor="middle" font-family="Georgia, serif" font-size="120" font-weight="700" fill="#0f172a">Certificate of Completion</text>
    <text x="1485" y="1210" text-anchor="middle" font-family="Georgia, serif" font-size="54" fill="#334155">This certificate is issued upon successful course completion</text>
</svg>
SVG;
        }
}
