<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Services\Builder;

use Elearnac\PageBuilder\ComponentRegistry;
use Elearnac\PageBuilder\Services\DocumentTree;
use Elearnac\PageBuilder\Support\FormFieldCatalog;

/**
 * Creates new document blocks from registry blueprints and assigns unique
 * standalone input names.
 */
final class BlockFactory
{
    public function __construct(
        private readonly ComponentRegistry $registry,
        private readonly DocumentTree $tree,
        private readonly DocumentGrid $grid,
    ) {
    }

    public function supports(string $type): bool
    {
        return (bool) $this->registry->get($type);
    }

    public function makeBlock(EditorState $state, string $type, array $overrides = []): ?array
    {
        $definition = $this->registry->get($type);

        if (! $definition) {
            return null;
        }

        $block = [
            'type' => $type,
            'settings' => array_replace_recursive($this->registry->defaults($type), $overrides),
            'children' => [],
            'devices' => ['desktop' => true, 'tablet' => true, 'mobile' => true, 'wide' => true],
        ];

        if ($type === 'input') {
            $this->initializeInputBlock($state, $block);
        }

        if (in_array($type, DocumentGrid::GRID_TYPES, true)) {
            $block['children'] = $this->grid->gridSlots((int) ($block['settings']['columns'] ?? 3));
        }

        return $block;
    }

    public function initializeInputBlock(EditorState $state, array &$block): void
    {
        $fieldType = (string) ($block['settings']['type'] ?? 'text');

        if (! isset(FormFieldCatalog::types()[$fieldType])) {
            $fieldType = 'text';
        }

        $block['settings'] = array_replace(FormFieldCatalog::defaults($fieldType), $block['settings'], ['type' => $fieldType]);
        $block['settings']['name'] = $this->uniqueInputName($state, $this->inputNameBase($fieldType));
        $block['label'] = FormFieldCatalog::label($fieldType);
    }

    public function inputNameBase(string $fieldType): string
    {
        $base = strtolower((string) preg_replace('/[^a-zA-Z0-9]+/', '_', $fieldType));

        return trim($base, '_') !== '' ? trim($base, '_') : 'field';
    }

    public function uniqueInputName(EditorState $state, string $base): string
    {
        $taken = $this->takenFieldNames($state->document);
        $candidate = $base;
        $counter = 2;

        while (in_array($candidate, $taken, true)) {
            $candidate = $base.'_'.$counter++;
        }

        return $candidate;
    }

    /** @return array<int, string> */
    public function takenFieldNames(array $document): array
    {
        $taken = [];

        $walk = function (array $blocks) use (&$walk, &$taken): void {
            foreach ($blocks as $block) {
                if (! is_array($block)) {
                    continue;
                }

                $type = (string) ($block['type'] ?? '');

                if ($type === 'input') {
                    $name = trim((string) data_get($block, 'settings.name', ''));

                    if ($name !== '') {
                        $taken[] = $name;
                    }
                }

                if ($type === 'form') {
                    foreach ((array) data_get($block, 'settings.fields', []) as $field) {
                        $name = trim((string) ($field['name'] ?? ''));

                        if ($name !== '') {
                            $taken[] = $name;
                        }
                    }
                }

                $walk((array) ($block['children'] ?? []));
            }
        };

        $walk($document);

        return array_values(array_unique($taken));
    }

    public function refreshDuplicatedInputNames(EditorState $state, string $path): void
    {
        foreach ($this->inputPathsUnder($state->document, $path) as $inputPath) {
            $name = trim((string) $this->tree->value($state->document, $inputPath.'.settings.name', ''));

            if ($name === '') {
                continue;
            }

            $this->tree->setValue($state->document, $inputPath.'.settings.name', $this->uniqueInputName($state, $name));
        }
    }

    /** @return array<int, string> */
    public function inputPathsUnder(array $document, string $path): array
    {
        $node = $this->tree->get($document, $path);
        $paths = [];

        if ($node === null) {
            return $paths;
        }

        if (($node['type'] ?? '') === 'input') {
            $paths[] = $path;
        }

        $walk = function (array $blocks, string $prefix) use (&$walk, &$paths): void {
            foreach ($blocks as $index => $block) {
                if (! is_array($block)) {
                    continue;
                }

                $childPath = $prefix.'.'.$index;

                if (($block['type'] ?? '') === 'input') {
                    $paths[] = $childPath;
                }

                $walk((array) ($block['children'] ?? []), $childPath.'.children');
            }
        };

        $walk((array) ($node['children'] ?? []), $path.'.children');

        return $paths;
    }

    /** @return array{0: string, 1: array<string, mixed>} */
    public function parseDroppableType(string $type): array
    {
        if (! str_starts_with($type, 'input:')) {
            return [$type, []];
        }

        $fieldType = substr($type, strlen('input:'));

        if (! isset(FormFieldCatalog::types()[$fieldType])) {
            $fieldType = 'text';
        }

        return ['input', ['type' => $fieldType]];
    }

    public function applyActiveTab(EditorState $state, array $block, string $parent): array
    {
        if ($state->activeTab === null || $parent === '' || $parent !== $state->activeTabPath) {
            return $block;
        }

        if ((string) data_get($state->document, $parent.'.type') !== 'filter-tabs') {
            return $block;
        }

        $block['settings']['tab'] = $state->activeTab;

        return $block;
    }
}
