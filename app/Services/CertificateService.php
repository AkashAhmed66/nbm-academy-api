<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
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
            $this->generatePdf($certificate->fresh(['user', 'course.instructor']));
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
            if (!file_exists($backgroundPath)) {
                \Log::warning("Certificate background image not found at: $backgroundPath");
                throw new \Exception("Certificate background image not found");
            }

            \Log::info("Starting certificate PDF generation for certificate ID: {$certificate->id}");

            $backgroundDataUri = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($backgroundPath));

            $pdf = Pdf::loadView('certificates.template', [
                'certificate' => $certificate,
                'backgroundDataUri' => $backgroundDataUri,
            ])->setPaper('a4', 'landscape');

            \Log::info("PDF view loaded, generating output for certificate ID: {$certificate->id}");
            $pdfOutput = $pdf->output();

            \Log::info("PDF output generated, saving to storage: $pdfPath");
            Storage::disk('public')->put($pdfPath, $pdfOutput);

            $certificate->update([
                'pdf_path' => $pdfPath,
            ]);

            \Log::info("Certificate PDF generated successfully: $pdfPath");
        } catch (\Exception $e) {
            \Log::error("Certificate PDF generation failed for certificate ID {$certificate->id}: " . $e->getMessage() . "\n" . $e->getTraceAsString());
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
}
