<?php

namespace App\Console\Commands;

use App\Models\Certificate;
use App\Services\CertificateService;
use Illuminate\Console\Command;

class RegenerateCertificates extends Command
{
    /**
     * @var string
     */
    protected $signature = 'certificates:regenerate
                            {id? : Only regenerate the certificate with this id}';

    /**
     * @var string
     */
    protected $description = 'Regenerate certificate PDFs (e.g. after the certificate template changes)';

    public function handle(CertificateService $certificateService): int
    {
        $query = Certificate::with(['user', 'course.instructor']);

        if ($id = $this->argument('id')) {
            $query->whereKey($id);
        }

        $certificates = $query->get();

        if ($certificates->isEmpty()) {
            $this->warn('No certificates found to regenerate.');

            return self::SUCCESS;
        }

        $this->info("Regenerating {$certificates->count()} certificate(s)...");

        foreach ($certificates as $certificate) {
            try {
                $certificateService->generatePdf($certificate);
                $this->line("  ✓ {$certificate->certificate_number}");
            } catch (\Throwable $e) {
                $this->error("  ✗ {$certificate->certificate_number}: {$e->getMessage()}");
            }
        }

        $this->info('Done.');

        return self::SUCCESS;
    }
}
