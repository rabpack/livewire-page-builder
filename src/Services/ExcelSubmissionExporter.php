<?php

namespace Elearnac\PageBuilder\Services;

use Illuminate\Http\Response;
use ZipArchive;

/**
 * Writes a dependency-free SpreadsheetML (xlsx) workbook so form managers can
 * download a real Excel file, not only CSV.
 */
class ExcelSubmissionExporter
{
    private const CONTENT_TYPE = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';

    public function __construct(private readonly SubmissionMatrix $matrix)
    {
    }

    public function download(string $filename, iterable $submissions): Response
    {
        $path = tempnam(sys_get_temp_dir(), 'pb-xlsx-');

        if ($path === false) {
            throw new \RuntimeException('Unable to create a temporary file for the Excel export.');
        }

        try {
            $this->writeArchive($path, $submissions);
            $content = (string) file_get_contents($path);
        } finally {
            @unlink($path);
        }

        return response($content, Response::HTTP_OK, [
            'Content-Type' => self::CONTENT_TYPE,
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    private function writeArchive(string $path, iterable $submissions): void
    {
        $archive = new ZipArchive();

        if ($archive->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Unable to create the Excel export archive.');
        }

        $archive->addFromString('[Content_Types].xml', $this->contentTypes());
        $archive->addFromString('_rels/.rels', $this->rootRelationships());
        $archive->addFromString('xl/workbook.xml', $this->workbook());
        $archive->addFromString('xl/_rels/workbook.xml.rels', $this->workbookRelationships());
        $archive->addFromString('xl/styles.xml', $this->styles());
        $archive->addFromString('xl/worksheets/sheet1.xml', $this->sheet($submissions));

        $archive->close();
    }

    private function sheet(iterable $submissions): string
    {
        ['header' => $header, 'rows' => $rows] = $this->matrix->build($submissions);

        $lines = ['<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'];
        $lines[] = '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';
        $lines[] = '<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>';
        $lines[] = '<sheetData>';
        $lines[] = $this->row(1, array_map(fn ($value): array => [(string) $value, true], $header));

        $rowNumber = 2;
        foreach ($rows as $row) {
            $lines[] = $this->row($rowNumber, array_map(fn ($value): array => [$value, false], $row));
            $rowNumber++;
        }

        $lines[] = '</sheetData>';
        $lines[] = '</worksheet>';

        return implode('', $lines);
    }

    /**
     * @param array<int, array{0: mixed, 1: bool}> $cells
     */
    private function row(int $rowNumber, array $cells): string
    {
        $xml = '<row r="'.$rowNumber.'">';

        foreach ($cells as $index => $cell) {
            [$value, $isHeader] = $cell;
            $reference = $this->column($index).$rowNumber;
            $style = $isHeader ? ' s="1"' : '';

            if (! $isHeader && (is_int($value) || is_float($value))) {
                $xml .= '<c r="'.$reference.'"'.$style.'><v>'.$value.'</v></c>';

                continue;
            }

            $text = $this->escape($this->matrix->formatValue($value));
            $xml .= '<c r="'.$reference.'" t="inlineStr"'.$style.'><is><t xml:space="preserve">'.$text.'</t></is></c>';
        }

        return $xml.'</row>';
    }

    private function column(int $index): string
    {
        $column = '';
        $index++;

        while ($index > 0) {
            $index--;
            $column = chr(65 + ($index % 26)).$column;
            $index = intdiv($index, 26);
        }

        return $column;
    }

    private function escape(string $value): string
    {
        $value = (string) preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $value);

        return htmlspecialchars($value, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    private function contentTypes(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'</Types>';
    }

    private function rootRelationships(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>';
    }

    private function workbook(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            .'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets><sheet name="Submissions" sheetId="1" r:id="rId1"/></sheets>'
            .'</workbook>';
    }

    private function workbookRelationships(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>';
    }

    private function styles(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<fonts count="2">'
            .'<font><sz val="11"/><name val="Calibri"/></font>'
            .'<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            .'</fonts>'
            .'<fills count="3">'
            .'<fill><patternFill patternType="none"/></fill>'
            .'<fill><patternFill patternType="gray125"/></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FF18B7A5"/><bgColor indexed="64"/></patternFill></fill>'
            .'</fills>'
            .'<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="2">'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            .'<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            .'</cellXfs>'
            .'</styleSheet>';
    }
}
