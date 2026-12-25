<?php

namespace Elearnac\PageBuilder\Services;

use Illuminate\Support\Facades\Storage;

final class MediaResolver
{
    public function url(mixed $id): ?string
    {
        // Only a scalar id is a file reference. A nested array (an older or
        // hand-edited document) would make `find()` return a Collection and
        // take the whole public page down with it.
        if (! is_scalar($id)) {
            return null;
        }

        $id = trim((string) $id);

        if ($id === '') {
            return null;
        }

        if (function_exists('filePayload')) {
            $url = filePayload($id)['url'] ?? null;
            if (is_string($url) && trim($url) !== '' && $url !== '#') {
                return $url;
            }
        }

        $model = config('page-builder.file_model');
        if (! $model || ! class_exists($model)) {
            return null;
        }

        $file = $model::find($id);
        if (! $file) {
            return null;
        }

        $payload = is_array($file->payload ?? null) ? $file->payload : [];
        if (! empty($payload['url'])) {
            return (string) $payload['url'];
        }

        return ! empty($file->path) ? Storage::disk('public')->url($file->path) : null;
    }

    /**
     * File-manager compatible payload for one stored file id.
     *
     * @return array{type: string, payload: array<string, mixed>}
     */
    public function payload(mixed $id): array
    {
        $default = [
            'id' => null,
            'name' => '',
            'path' => '',
            'size' => '',
            'url' => '#',
            'alt' => '',
            'type' => '',
        ];

        $id = is_scalar($id) ? trim((string) $id) : '';

        if ($id === '') {
            return ['type' => 'file', 'payload' => $default];
        }

        if (function_exists('getFile')) {
            $file = getFile($id);

            if (is_array($file) && isset($file['payload']) && is_array($file['payload'])) {
                return [
                    'type' => (string) ($file['type'] ?? 'file'),
                    'payload' => array_merge($default, $file['payload']),
                ];
            }
        }

        if (function_exists('filePayload')) {
            $payload = filePayload($id);

            if (is_array($payload) && $payload !== []) {
                return ['type' => 'file', 'payload' => array_merge($default, array_filter(
                    $payload,
                    static fn ($value): bool => $value !== null && $value !== ''
                ))];
            }
        }

        $model = config('page-builder.file_model');

        if ($model && class_exists($model)) {
            $file = $model::find($id);

            if ($file) {
                $stored = is_array($file->payload ?? null) ? $file->payload : [];
                $url = $stored['url'] ?? (! empty($file->path) ? Storage::disk('public')->url($file->path) : '#');

                return ['type' => 'file', 'payload' => array_merge($default, array_filter([
                    'id' => $file->id,
                    'name' => $file->title ?? ($file->name ?? basename((string) ($file->path ?? ''))),
                    'path' => $file->path ?? '',
                    'size' => $file->size ?? '',
                    'url' => $url,
                    'alt' => $file->alt ?? '',
                    'type' => $file->type ?? '',
                ], static fn ($value): bool => $value !== null && $value !== ''))];
            }
        }

        return ['type' => 'file', 'payload' => $default];
    }

    /**
     * File-manager selection array for a list of ids.
     *
     * @return array<int, array{type: string, payload: array<string, mixed>}>
     */
    public function selected(mixed $ids): array
    {
        $ids = is_array($ids)
            ? $ids
            : array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $ids) ?: [])));

        $selected = [];

        foreach ($ids as $id) {
            if (is_scalar($id) && trim((string) $id) !== '') {
                $selected[] = $this->payload($id);
            }
        }

        return $selected;
    }

    public function urls(mixed $ids): array
    {
        if (is_array($ids)) {
            $ids = array_values(array_filter($ids, 'is_scalar'));
        } else {
            $ids = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $ids) ?: [])));
        }

        return array_values(array_filter(array_map(fn ($id) => $this->url($id), $ids)));
    }
}
