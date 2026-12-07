<?php

namespace Elearnac\PageBuilder\Support;

/**
 * جدول — the fixed grid a table element stores: one title per column and
 * exactly one cell per (row, column).
 *
 * Pure list math. The builder owns the document write, the sidebar control
 * renders whatever these helpers return, and the view reads the same shape,
 * so all three can never disagree. `normalize()` is the invariant: every
 * reaction that touches `table_data` runs it, which is what stops a stale
 * index in the sidebar from appending a phantom cell to a row.
 */
final class TableData
{
    /** Settings key holding `{columns, rows}`. */
    public const KEY = 'table_data';

    /** Element type this grid belongs to. */
    public const TYPE = 'table';

    public const ADD_COLUMN = 'add-column';
    public const REMOVE_COLUMN = 'remove-column';
    public const MOVE_COLUMN_UP = 'move-column-up';
    public const MOVE_COLUMN_DOWN = 'move-column-down';
    public const ADD_ROW = 'add-row';
    public const REMOVE_ROW = 'remove-row';
    public const MOVE_ROW_UP = 'move-row-up';
    public const MOVE_ROW_DOWN = 'move-row-down';

    /**
     * @param  array<string, mixed>  $data
     * @return array{columns: array<int, array{title: string}>, rows: array<int, array{cells: array<int, string>}>}
     */
    public static function normalize(mixed $data): array
    {
        $data = is_array($data) ? $data : [];
        $columns = [];

        foreach ((array) ($data['columns'] ?? []) as $column) {
            $title = is_array($column) ? ($column['title'] ?? '') : $column;
            $columns[] = ['title' => is_scalar($title) ? (string) $title : ''];
        }

        // A grid with no column has no cells to render — keep one.
        if ($columns === []) {
            $columns = [['title' => 'ستون ۱']];
        }

        $width = count($columns);
        $rows = [];

        foreach ((array) ($data['rows'] ?? []) as $row) {
            $cells = is_array($row) ? (array) ($row['cells'] ?? []) : [];
            $normalized = [];

            for ($i = 0; $i < $width; $i++) {
                $cell = $cells[$i] ?? '';
                $normalized[] = is_scalar($cell) ? (string) $cell : '';
            }

            $rows[] = ['cells' => $normalized];
        }

        return ['columns' => $columns, 'rows' => $rows];
    }

    /**
     * One action from the sidebar, applied to a normalized grid. An unknown
     * action (anything but the constants above) is a no-op — the request
     * comes from the browser and is never trusted.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function apply(array $data, string $action, int $index): array
    {
        $data = self::normalize($data);

        return match ($action) {
            self::ADD_COLUMN => self::addColumn($data),
            self::REMOVE_COLUMN => self::removeColumn($data, $index),
            self::MOVE_COLUMN_UP => self::moveColumn($data, $index, -1),
            self::MOVE_COLUMN_DOWN => self::moveColumn($data, $index, 1),
            self::ADD_ROW => self::addRow($data, $index),
            self::REMOVE_ROW => self::removeRow($data, $index),
            self::MOVE_ROW_UP => self::move($data, 'rows', $index, -1),
            self::MOVE_ROW_DOWN => self::move($data, 'rows', $index, 1),
            default => $data,
        };
    }

    /** @param array<string, mixed> $data */
    private static function addColumn(array $data): array
    {
        $data['columns'][] = ['title' => 'ستون '.(count($data['columns']) + 1)];

        foreach ($data['rows'] as $i => $row) {
            $data['rows'][$i]['cells'][] = '';
        }

        return $data;
    }

    /** @param array<string, mixed> $data */
    private static function removeColumn(array $data, int $index): array
    {
        if (count($data['columns']) <= 1 || ! isset($data['columns'][$index])) {
            return $data;
        }

        unset($data['columns'][$index]);
        $data['columns'] = array_values($data['columns']);

        foreach ($data['rows'] as $i => $row) {
            $cells = $row['cells'];
            unset($cells[$index]);
            $data['rows'][$i]['cells'] = array_values($cells);
        }

        return $data;
    }

    /** @param array<string, mixed> $data */
    private static function addRow(array $data, int $after): array
    {
        $row = ['cells' => array_fill(0, max(1, count($data['columns'])), '')];
        $at = $after < 0 ? count($data['rows']) : min(count($data['rows']), $after + 1);
        array_splice($data['rows'], $at, 0, [$row]);

        $data['rows'] = array_values($data['rows']);

        return $data;
    }

    /** @param array<string, mixed> $data */
    private static function removeRow(array $data, int $index): array
    {
        if (! isset($data['rows'][$index])) {
            return $data;
        }

        unset($data['rows'][$index]);
        $data['rows'] = array_values($data['rows']);

        return $data;
    }

    /**
     * A column travels with its cells: the header moves one slot and every
     * row moves the matching cell the same way, so the grid keeps its shape.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private static function moveColumn(array $data, int $index, int $step): array
    {
        $data = self::move($data, 'columns', $index, $step);

        foreach ($data['rows'] as $i => $row) {
            $data['rows'][$i]['cells'] = self::move($row, 'cells', $index, $step)['cells'];
        }

        return $data;
    }

    /**
     * Moves one entry of `columns` or `rows` by one slot. Rows move as a
     * whole, so every cell stays with its own column.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private static function move(array $data, string $list, int $index, int $step): array
    {
        $target = $index + $step;

        if (! isset($data[$list][$index]) || $target < 0 || $target >= count($data[$list])) {
            return $data;
        }

        $item = $data[$list][$index];
        unset($data[$list][$index]);
        $data[$list] = array_values($data[$list]);
        array_splice($data[$list], $target, 0, [$item]);

        return $data;
    }
}
