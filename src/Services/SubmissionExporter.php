<?php

namespace Elearnac\PageBuilder\Services;

use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubmissionExporter
{
    public function __construct(private readonly SubmissionMatrix $matrix)
    {
    }

    public function download(string $filename, iterable $submissions): StreamedResponse
    {
        ['header' => $header, 'rows' => $rows] = $this->matrix->build($submissions);

        return response()->stream(function () use ($header, $rows): void {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, $header);

            foreach ($rows as $row) {
                fputcsv($handle, array_map(fn (mixed $value): string => $this->matrix->formatValue($value), $row));
            }

            fclose($handle);
        }, Response::HTTP_OK, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}
