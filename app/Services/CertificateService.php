<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;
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

            Log::info("Starting certificate PDF generation for certificate ID: {$certificate->id}");

            $pdf = Pdf::loadView('certificates.nbm-certificate', [
                'bgUri' => $this->assetDataUri('certificate/assets/bg.png') ?? $this->fallbackBackgroundDataUri(),
                'badgeUri' => $this->assetDataUri('certificate/assets/badge.png'),
                'logoUri' => $this->assetDataUri('certificate/assets/logo.png'),
                'signManagingUri' => $this->assetDataUri('certificate/assets/sign-managing.png'),
                'signTrainingUri' => $this->assetDataUri('certificate/assets/sign-training.png'),
                'qrUri' => $this->qrCodeDataUri($this->verificationUrl($certificate)),
                'certificateNumber' => $certificate->certificate_number,
                'issuedDate' => optional($certificate->issued_at)->format('j F Y') ?? now()->format('j F Y'),
                'name' => $certificate->user->name,
                'program' => $this->programLine($certificate),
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

    /**
     * Public URL (on the frontend) where this certificate can be verified.
     * This is what the QR code on the PDF encodes.
     */
    public function verificationUrl(Certificate $certificate): string
    {
        $base = rtrim((string) (config('services.frontend.url') ?: config('app.url')), '/');

        if ($base === '' || str_contains($base, 'localhost') || str_contains($base, '127.0.0.1')) {
            if (app()->environment('production')) {
                Log::warning(
                    "Certificate verification URL is using a non-production base ('{$base}'). " .
                    'Set FRONTEND_URL in the production .env to your public frontend URL, then run ' .
                    '`php artisan config:cache` and `php artisan certificates:regenerate`.'
                );
            }
        }

        return $base . '/verify-certificate/' . $certificate->certificate_number;
    }

    /**
     * Sentence describing what the certificate is awarded for.
     */
    private function programLine(Certificate $certificate): string
    {
        $title = $certificate->course->title ?? 'the program';

        return 'For attending the ' . $title;
    }

    /**
     * Build a base64 data-URI for a PNG QR code encoding the given URL.
     * Pure PHP (endroid/qr-code over the GD extension) — no external tools.
     */
    private function qrCodeDataUri(string $data): ?string
    {
        // Prefer PNG (needs the GD extension); fall back to SVG (pure PHP, no GD)
        // so the QR still renders on servers without ext-gd. dompdf renders both.
        foreach ([PngWriter::class, SvgWriter::class] as $writerClass) {
            try {
                $result = (new Builder(
                    writer: new $writerClass(),
                    data: $data,
                    errorCorrectionLevel: ErrorCorrectionLevel::Medium,
                    size: 320,
                    margin: 8,
                ))->build();

                return $result->getDataUri();
            } catch (\Throwable $e) {
                Log::warning("Certificate QR code generation failed ({$writerClass}): " . $e->getMessage());
            }
        }

        return null;
    }

    /**
     * Read a file from public/ and return it as a base64 data-URI for dompdf.
     */
    private function assetDataUri(string $relativePublicPath): ?string
    {
        $path = public_path($relativePublicPath);

        if (!is_file($path)) {
            Log::warning("Certificate asset missing: {$path}");

            return null;
        }

        $mime = match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'svg' => 'image/svg+xml',
            default => 'image/png',
        };

        return 'data:' . $mime . ';base64,' . base64_encode((string) file_get_contents($path));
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

    private function fallbackBackgroundDataUri(): string
    {
        return 'data:image/svg+xml;base64,' . base64_encode($this->fallbackBackgroundSvg());
    }

    private function fallbackBackgroundSvg(): string
    {
        return <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 2970 2100" width="2970" height="2100">
    <defs>
        <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#fffdf6"/>
            <stop offset="100%" stop-color="#fdf3da"/>
        </linearGradient>
    </defs>
    <rect width="2970" height="2100" fill="url(#bg)"/>
    <rect x="80" y="80" width="2810" height="1940" rx="20" fill="none" stroke="#caa64a" stroke-width="16"/>
    <rect x="120" y="120" width="2730" height="1860" rx="14" fill="none" stroke="#e2c879" stroke-width="6"/>
</svg>
SVG;
    }
}
