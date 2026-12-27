<?php

namespace App\Support;

use Barryvdh\DomPDF\Facade\Pdf;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\Response;

/** Turns one set of headings and rows into a CSV, Excel or PDF download. */
class Export
{
    public static function download(string $format, string $title, array $headings, iterable $rows): Response
    {
        $file = str($title)->slug().'-'.now()->toDateString().'.'.$format;
        $clean = [];
        foreach ($rows as $row) {
            $clean[] = array_map(self::safe(...), array_values($row));
        }

        return match ($format) {
            'csv' => response()->streamDownload(function () use ($headings, $clean) {
                $out = fopen('php://output', 'w');
                fwrite($out, "\xEF\xBB\xBF"); // lets Excel detect UTF-8
                foreach ([$headings, ...$clean] as $row) {
                    fputcsv($out, $row, escape: '');
                }
                fclose($out);
            }, $file, ['Content-Type' => 'text/csv']),
            'xlsx' => self::xlsx($file, $headings, $clean),
            'pdf' => Pdf::loadView('exports.pdf', ['title' => $title, 'headings' => $headings, 'rows' => $clean])
                ->setPaper('a4', count($headings) > 6 ? 'landscape' : 'portrait')->download($file),
            default => abort(404),
        };
    }

    private static function xlsx(string $file, array $headings, array $rows): Response
    {
        $path = tempnam(sys_get_temp_dir(), 'xlsx');
        $writer = new Writer;
        $writer->openToFile($path);
        foreach ([$headings, ...$rows] as $row) {
            $writer->addRow(Row::fromValues($row));
        }
        $writer->close();

        return response()->download($path, $file)->deleteFileAfterSend();
    }

    /** Text starting with = + - @ could run as a formula in a spreadsheet, so it is quoted. */
    private static function safe(mixed $value): mixed
    {
        return is_string($value) && ! is_numeric($value) && preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
