<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Services\Builder;

use Elearnac\PageBuilder\Services\DocumentTree;

/**
 * Keeps grid/row child columns and their responsive spans in sync with the
 * configured track counts.
 */
final class DocumentGrid
{
    public const DEVICES = ['wide', 'desktop', 'tablet', 'mobile'];
    public const GRID_TYPES = ['grid', 'row'];
    public const GRID_OPTIONS = [1 => 1, 2 => 2, 3 => 3, 4 => 4, 6 => 6, 12 => 12];

    public function __construct(private readonly DocumentTree $tree)
    {
    }

    public function gridSlots(int $columns): array
    {
        $slots = [];
        [$span, $extra] = $this->gridSpan($columns);

        for ($index = 0; $index < $columns; $index++) {
            $slots[] = $this->gridSlot($span + ($index < $extra ? 1 : 0));
        }

        return $slots;
    }

    public function gridSlot(int $span): array
    {
        return [
            'type' => 'column',
            'settings' => ['column_span' => $span],
            'children' => [],
            'devices' => ['desktop' => true, 'tablet' => true, 'mobile' => true, 'wide' => true],
            'slot' => true,
        ];
    }

    public function syncChangedGrid(EditorState $state, string $name): void
    {
        if (! preg_match('/^document\.(.+)\.settings\.(?:responsive\.(wide|tablet|mobile)\.)?columns$/', $name, $matches)) {
            return;
        }

        $this->syncGridColumns($state, $matches[1]);
    }

    public function syncGridColumns(EditorState $state, string $path): void
    {
        $type = (string) data_get($state->document, $path.'.type');
        if (! in_array($type, self::GRID_TYPES, true)) {
            return;
        }

        $counts = $this->gridColumnCounts($state, $path);
        $children = array_values((array) data_get($state->document, $path.'.children', []));
        $needed = max($counts);

        while (count($children) < $needed) {
            $children[] = $this->gridSlot(12);
        }

        while (count($children) > $needed && $this->isRemovableSlot(end($children))) {
            array_pop($children);
        }

        foreach (self::DEVICES as $device) {
            $columns = $counts[$device];
            [$span, $extra] = $this->gridSpan($columns);

            foreach ($children as $index => $child) {
                $value = $span + ($index < $extra ? 1 : 0);
                if ($device === 'desktop') {
                    $child['settings']['column_span'] = $value;
                } else {
                    $child['settings']['responsive'][$device]['column_span'] = $value;
                }
                $child['devices'][$device] = $index < $columns || ! $this->isRemovableSlot($child);
                $children[$index] = $child;
            }
        }

        data_set($state->document, $path.'.children', $children);
    }

    public function isRemovableSlot(mixed $child): bool
    {
        if (! is_array($child) || empty($child['slot']) || ! empty($child['children'])) {
            return false;
        }

        return count((array) ($child['settings'] ?? [])) <= 2;
    }

    public function syncAllGrids(EditorState $state): void
    {
        $this->syncGridTree($state, '', $state->document);
    }

    public function syncGridTree(EditorState $state, string $parent, array $blocks): void
    {
        foreach (array_keys($blocks) as $index) {
            $path = $parent === '' ? (string) $index : $parent.'.children.'.$index;

            if (in_array((string) data_get($state->document, $path.'.type'), self::GRID_TYPES, true)) {
                $this->syncGridColumns($state, $path);
            }

            $this->syncGridTree($state, $path.'.children', (array) data_get($state->document, $path.'.children', []));
        }
    }

    /** @return array<string, int> */
    public function gridColumnCounts(EditorState $state, string $path): array
    {
        $base = (int) data_get($state->document, $path.'.settings.columns', 3);
        $counts = [];

        foreach (self::DEVICES as $device) {
            $value = $device === 'desktop'
                ? $base
                : data_get($state->document, $path.'.settings.responsive.'.$device.'.columns', $base);
            $counts[$device] = max(1, min(12, (int) $value));
        }

        return $counts;
    }

    /** @return array{0: int, 1: int} */
    public function gridSpan(int $columns): array
    {
        $columns = max(1, min(12, $columns));

        return [intdiv(12, $columns), 12 % $columns];
    }
}
