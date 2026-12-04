<?php

namespace Elearnac\PageBuilder\Services;

use Elearnac\PageBuilder\Models\FormSubmission;
use Elearnac\PageBuilder\Support\FormSchema;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class FormSubmissionService
{
    public function store(
        array $fields,
        array $values,
        ?int $pageId,
        string $blockPath,
        string $formId
    ): FormSubmission {
        return FormSubmission::create([
            'page_id' => $pageId,
            'block_path' => $blockPath,
            'form_id' => $formId,
            'payload' => $this->persistUploads($fields, $values),
            'ip' => request()->ip(),
            'user_agent' => (string) request()->userAgent(),
            'user_id' => auth()->id(),
            'status' => 'new',
        ]);
    }

    private function persistUploads(array $fields, array $values): array
    {
        $payload = [];

        foreach (FormSchema::normalize($fields) as $field) {
            if (in_array($field['type'], FormSchema::NON_VALUE_TYPES, true)) {
                continue;
            }

            $name = $field['name'];
            $value = $values[$name] ?? null;

            if (in_array($field['type'], ['file', 'image'], true)) {
                $payload[$name] = $this->storeFiles($field, $value);

                continue;
            }

            if (is_array($value)) {
                $payload[$name] = array_is_list($value) ? array_values($value) : $value;

                continue;
            }

            if (is_bool($value)) {
                $payload[$name] = $value;

                continue;
            }

            $payload[$name] = $value;
        }

        return $payload;
    }

    private function storeFiles(array $field, mixed $value): array
    {
        $files = is_array($value) ? $value : [$value];
        $stored = [];

        foreach ($files as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $disk = (string) config('page-builder.forms.disk', 'public');
            $path = $file->store($this->directory($field['upload_dir']), $disk);
            $stored[] = [
                'path' => $path,
                'name' => $file->getClientOriginalName(),
                'mime' => $file->getMimeType(),
                'size' => $file->getSize(),
                'disk' => $disk,
            ];
        }

        return $stored;
    }

    private function directory(mixed $configured): string
    {
        $base = trim((string) config('page-builder.forms.directory', 'form-uploads'), '/');
        $custom = trim((string) $configured, "/ \t\n\r");
        $segments = array_filter(explode('/', $custom), fn (string $segment) => $segment !== '' && $segment !== '.' && $segment !== '..');

        return trim($base.($segments === [] ? '' : '/'.implode('/', $segments)), '/');
    }
}
