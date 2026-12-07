<?php

namespace App\Services;

use App\Domain\Reporting\Contracts\ReportExporterInterface;
use Symfony\Component\HttpFoundation\Response;

/**
 * Service demonstrating POLYMORPHISM for report generation.
 */
class ReportExportService
{
    /**
     * Delegates exporting to whichever exporter implementation is provided at runtime.
     */
    public function exportReport(ReportExporterInterface $exporter, array $headers, array $rows, string $filename): Response
    {
        return $exporter->export($headers, $rows, $filename);
    }
}
