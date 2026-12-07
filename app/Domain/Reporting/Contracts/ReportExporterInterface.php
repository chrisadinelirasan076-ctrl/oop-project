<?php

namespace App\Domain\Reporting\Contracts;

use Symfony\Component\HttpFoundation\Response;

/**
 * ABSTRACTION: Contract for exporting reports in diverse file formats.
 */
interface ReportExporterInterface
{
    /**
     * Export the provided dataset into a downloadable or viewable response.
     *
     * @param array $headers List of column header titles
     * @param array $rows Array of data rows
     * @param string $filename Base filename without extension
     * @return Response
     */
    public function export(array $headers, array $rows, string $filename): Response;

    /**
     * Get format name (e.g. 'CSV', 'Printable PDF / HTML').
     */
    public function getFormat(): string;
}
