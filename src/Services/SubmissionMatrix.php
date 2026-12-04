<?php

namespace Elearnac\PageBuilder\Services;

use Elearnac\PageBuilder\Models\FormSubmission;

/**
 * Builds the tabular export shape once so the CSV and Excel writers always
 * agree on columns, ordering and value formatting.
 */
final class SubmissionMatrix
{
    /**
     * @param iterable<FormSubmission> $submissions
     * @return array{header: array<int, string>, rows: array<int, array<int, mixed>>}
     */
    public function build(iterable $submissions): array
    {
        $submissions = is_array($submissions) ? $submissions : iterator_to_array($submissions);
        $header = $this->header($submissions);

        $rows = [];

        foreach ($submissions as $submission) {
            $rows[] = $this->row($submission, $header);
        }

        return ['header' => $header, 'rows' => $rows];
    }

    /**
     * Arrays (multi-select, uploads, date ranges) become readable cell text.
     */
    public function formatValue(mixed $value): string
    {
        if (! is_array($value)) {
            return (string) $value;
        }

        return implode(' | ', array_map(
            fn ($item) => is_array($item) ? ($item['name'] ?? json_encode($item, JSON_UNESCAPED_UNICODE)) : (string) $item,
            $value
        ));
    }

    /**
     * @param array<int, FormSubmission> $submissions
     * @return array<int, string>
     */
    private function header(array $submissions): array
    {
        $columns = ['شناسه', 'فرم', 'صفحه', 'وضعیت', 'تاریخ', 'IP'];

        foreach ($submissions as $submission) {
            foreach (array_keys((array) $submission->payload) as $key) {
                if (! in_array($key, $columns, true)) {
                    $columns[] = (string) $key;
                }
            }
        }

        return $columns;
    }

    /**
     * @param array<int, string> $header
     * @return array<int, mixed>
     */
    private function row(FormSubmission $submission, array $header): array
    {
        $payload = (array) $submission->payload;

        $values = [
            'شناسه' => $submission->getKey(),
            'فرم' => $submission->form_id,
            'صفحه' => $submission->page_id,
            'وضعیت' => $submission->status,
            'تاریخ' => optional($submission->created_at)->format('Y/m/d H:i'),
            'IP' => $submission->ip,
        ];

        $row = [];

        foreach ($header as $column) {
            $row[] = array_key_exists($column, $values) ? $values[$column] : ($payload[$column] ?? '');
        }

        return $row;
    }
}
