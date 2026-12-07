<?php

namespace App\Domain\Reporting\Exporters;

use App\Domain\Reporting\Contracts\ReportExporterInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;


class CsvReportExporter implements ReportExporterInterface
{
    public function getFormat(): string
    {
        return 'CSV';
    }

    public function export(array $headers, array $rows, string $filename): Response
    {
        $cleanFilename = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $filename).'_'.date('Ymd_His').'.csv';

        $response = new StreamedResponse(function () use ($headers, $rows) {
            $handle = fopen('php://output', 'w');
            // Add UTF-8 BOM for Microsoft Excel compatibility
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, $headers);

            foreach ($rows as $row) {
                fputcsv($handle, array_values($row));
            }

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv; charset=utf-8');
        $response->headers->set('Content-Disposition', "attachment; filename=\"{$cleanFilename}\"");

        return $response;
    }
}
