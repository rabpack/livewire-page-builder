<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Services\Builder;

use Elearnac\PageBuilder\ComponentRegistry;
use Elearnac\PageBuilder\Services\AssetStorage;
use Elearnac\PageBuilder\Services\DocumentTree;
use Elearnac\PageBuilder\Services\SliderSourceCatalog;
use Elearnac\PageBuilder\Support\SliderCardElements;
use Elearnac\PageBuilder\Support\SliderTypes;

/**
 * Owns file-manager selections, per-block file paths and uploaded media
 * settings.
 */
final class MediaManager
{
    public function __construct(
        private readonly ComponentRegistry $registry,
        private readonly DocumentTree $tree,
        private readonly SliderSourceCatalog $sliderSources,
        private readonly SliderPaths $paths,
        private readonly BuilderHistory $history,
        private readonly PagePersistence $persistence,
        private readonly AssetStorage $storage,
    ) {
    }

    public function setFileKey(EditorState $state, string $key): void
    {
        $state->fileKey = preg_replace('/[^a-zA-Z0-9_]/', '', $key) ?: 'images';
        $state->filePath = $this->fileSettingPath($state, $state->fileKey);
    }

    public function syncSelection(EditorState $state): void
    {
        $type = $state->selected === null ? '' : (string) $this->tree->value($state->document, $state->selected.'.type');
        $this->setFileKey($state, $this->firstFileField($type));
    }

    public function firstFileField(string $type): string
    {
        foreach ((array) data_get($this->registry->get($type), 'fields', []) as $key => $field) {
            if (($field['type'] ?? '') === 'files') {
                return $key;
            }
        }

        return 'images';
    }

    public function fileSettingPath(EditorState $state, string $key): string
    {
        if ($state->selected === null) {
            return '';
        }

        $path = $state->selected.'.settings.';
        $field = $this->fileField($state, $key);
        if ($state->designDevice !== 'desktop' && empty($field['base_only'])) {
            $path .= 'responsive.'.$state->designDevice.'.';
        }

        return $path.$key;
    }

    public function fileField(EditorState $state, string $key): ?array
    {
        if ($state->selected === null) {
            return null;
        }

        $type = (string) $this->tree->value($state->document, $state->selected.'.type');
        $cardRoot = $this->paths->sliderRootForCardPath($state, $state->selected);
        if ($cardRoot === null) {
            $field = data_get($this->registry->get($type), 'fields.'.$key);

            return is_array($field) ? $field : null;
        }

        $source = (string) $this->tree->value($state->document, $cardRoot.'.settings.source', 'manual');
        $sourceFields = $this->sliderSources->fields($source);
        $options = array_map(fn (array $field): string => $field['label'], $sourceFields);
        $types = array_map(fn (array $field): string => $field['type'], $sourceFields);
        $settings = (array) $this->tree->value($state->document, $state->selected.'.settings', []);
        $fields = SliderCardElements::fields($type, $settings, $options, $types);

        return isset($fields[$key]) && is_array($fields[$key]) ? $fields[$key] : null;
    }

    public function fileTarget(EditorState $state): ?array
    {
        if ($state->selected === null || ! $this->tree->get($state->document, $state->selected)) {
            return null;
        }

        if (SliderTypes::isSlider($this->tree->value($state->document, $state->selected.'.type'))
            && preg_match('/^items_(\d+)_image$/', $state->fileKey, $matches)) {
            $index = (int) $matches[1];
            if (! is_array($this->tree->value($state->document, $state->selected.'.settings.items.'.$index))) {
                return null;
            }

            return ['path' => $state->selected.'.settings.items.'.$index.'.image', 'multiple' => false];
        }

        $field = $this->fileField($state, $state->fileKey);
        if (($field['type'] ?? '') !== 'files') {
            return null;
        }

        return [
            'path' => $this->fileSettingPath($state, $state->fileKey),
            'multiple' => (bool) ($field['multiple'] ?? false),
        ];
    }

    public function selectFile(EditorState $state, array $data): void
    {
        $payload = $data['payload'] ?? $data;
        $id = $payload['id'] ?? null;
        $target = $this->fileTarget($state);

        if (! is_numeric($id) || (int) $id < 1 || $target === null) {
            return;
        }

        $id = (int) $id;
        $images = $target['multiple']
            ? array_values(array_filter((array) $this->tree->value($state->document, $target['path'], []), 'is_numeric'))
            : [];
        if (! $target['multiple'] || ! in_array($id, array_map('intval', $images), true)) {
            $images[] = $id;
        }

        $this->tree->setValue($state->document, $target['path'], $target['multiple'] ? $images : [$id]);
        $this->persistence->save($state);
    }

    public function removeSelectedFile(EditorState $state, int $id): void
    {
        $target = $this->fileTarget($state);
        if ($target === null) {
            return;
        }

        $images = array_values(array_filter(
            (array) $this->tree->value($state->document, $target['path'], []),
            fn ($image) => (int) $image !== $id
        ));
        $this->tree->setValue($state->document, $target['path'], $images);
        $this->persistence->save($state);
    }

    public function removeImage(EditorState $state, int $index, ?string $key = null): void
    {
        if ($key !== null) {
            $this->setFileKey($state, $key);
        }
        $target = $this->fileTarget($state);
        if ($target === null) {
            return;
        }

        $images = (array) $this->tree->value($state->document, $target['path'], []);
        unset($images[$index]);
        $this->tree->setValue($state->document, $target['path'], array_values($images));
        $this->persistence->save($state);
    }

    public function setSliderItemImage(EditorState $state, int $index): bool
    {
        if ($state->selected === null || ! SliderTypes::isSlider($this->tree->value($state->document, $state->selected.'.type'))) {
            return false;
        }
        if (! is_array($this->tree->value($state->document, $state->selected.'.settings.items.'.$index))) {
            return false;
        }

        $state->fileKey = 'items_'.$index.'_image';
        $state->filePath = $state->selected.'.settings.items.'.$index.'.image';

        return true;
    }

    public function removeSliderItemImage(EditorState $state, int $index): void
    {
        if ($state->selected === null || ! SliderTypes::isSlider($this->tree->value($state->document, $state->selected.'.type'))) {
            return;
        }

        $this->tree->setValue($state->document, $state->selected.'.settings.items.'.$index.'.image', []);
        $this->persistence->save($state);
    }

    public function setUploadedField(EditorState $state, string $block, string $key, mixed $value): void
    {
        $node = $this->tree->get($state->document, $block);

        if (! is_array($node)) {
            return;
        }

        $field = $this->uploadFieldOf((string) ($node['type'] ?? ''), $key);

        if (! is_array($field) || ($field['type'] ?? '') !== 'upload') {
            return;
        }

        if (! is_string($value)) {
            return;
        }

        $kind = (string) ($field['kind'] ?? AssetStorage::KIND_VIDEO);

        if ($value !== '' && ! $this->storage->isStored($value, $kind)) {
            return;
        }

        $previous = (string) $this->tree->value($state->document, $block.'.settings.'.$key, '');

        if ($value === $previous) {
            return;
        }

        $this->history->push($state);
        $this->tree->setValue($state->document, $block.'.settings.'.$key, $value);
        $this->persistence->save($state);

        if ($previous !== '' && ! $this->documentReferences($state->document, $previous)) {
            $this->storage->delete($previous, $kind);
        }
    }

    public function uploadFieldOf(string $type, string $key): ?array
    {
        $fields = $this->registry->get($type)['fields'] ?? [];
        $segments = explode('.', $key);
        $field = is_array($fields) ? ($fields[$segments[0]] ?? null) : null;

        if (count($segments) === 1) {
            return is_array($field) ? $field : null;
        }

        if (count($segments) !== 3 || ! is_array($field) || ($field['type'] ?? '') !== 'repeater' || ! is_numeric($segments[1])) {
            return null;
        }

        $subfield = data_get($field, 'subfields.'.$segments[2]);

        return is_array($subfield) ? $subfield : null;
    }

    public function documentReferences(array $document, string $needle): bool
    {
        $walk = function (array $values) use (&$walk, $needle): bool {
            foreach ($values as $value) {
                if (is_string($value) && $value === $needle) {
                    return true;
                }

                if (is_array($value) && $walk($value)) {
                    return true;
                }
            }

            return false;
        };

        return $walk($document);
    }
}
