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

        Storage::disk('public')->makeDirectory('certificates');

        $backgroundPath = public_path('certificate/certificate-bg.jpg');
        $backgroundDataUri = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($backgroundPath));

        $pdf = Pdf::loadView('certificates.template', [
            'certificate' => $certificate,
            'backgroundDataUri' => $backgroundDataUri,
        ])->setPaper('a4', 'landscape');

        Storage::disk('public')->put($pdfPath, $pdf->output());

        $certificate->update([
            'pdf_path' => $pdfPath,
        ]);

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
