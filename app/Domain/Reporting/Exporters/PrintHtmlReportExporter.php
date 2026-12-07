<?php

namespace App\Domain\Reporting\Exporters;

use App\Domain\Reporting\Contracts\ReportExporterInterface;
use Illuminate\Http\Response;

/**
 * POLYMORPHISM: Concrete implementation for Printable / PDF reports.
 */
class PrintHtmlReportExporter implements ReportExporterInterface
{
    public function getFormat(): string
    {
        return 'Printable HTML / PDF';
    }

    public function export(array $headers, array $rows, string $filename): Response
    {
        $renderedHtml = view('reports.print_template', [
            'title' => ucwords(str_replace(['_', '-'], ' ', $filename)),
            'headers' => $headers,
            'rows' => $rows,
            'generatedAt' => now()->toDayDateTimeString(),
        ])->render();

        return response($renderedHtml, 200, [
            'Content-Type' => 'text/html; charset=utf-8',
        ]);
    }
}
