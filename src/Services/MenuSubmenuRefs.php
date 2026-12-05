<?php

namespace Elearnac\PageBuilder\Services;

/**
 * Keeps every menu item's `submenu` — an index into the menu's child list —
 * pointing at the SAME child element while that list is reshuffled.
 *
 * The index is the only handle an item has on its submenu element, so a
 * deleted, inserted or dragged child would otherwise silently re-point the
 * item at a different element (or at nothing). Every method takes the item
 * rows as they are BEFORE the document mutation and returns them rewritten;
 * Builder applies the result before running the mutation itself, while all
 * paths are still the pre-move ones.
 */
final class MenuSubmenuRefs
{
    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array<string, mixed>>
     */
    public static function childRemoved(array $items, int $index): array
    {
        foreach ($items as $i => $row) {
            $current = self::ref($row);
            if ($current === null) {
                continue;
            }

            $items[$i]['submenu'] = match (true) {
                $current === $index => null,
                $current > $index => $current - 1,
                default => $current,
            };
        }

        return $items;
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array<string, mixed>>
     */
    public static function childInserted(array $items, int $index): array
    {
        foreach ($items as $i => $row) {
            $current = self::ref($row);
            if ($current !== null && $current >= $index) {
                $items[$i]['submenu'] = $current + 1;
            }
        }

        return $items;
    }

    /**
     * `$to` is the position in the list that remains AFTER `$from` was taken
     * out — the same frame DocumentTree::move() inserts into.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array<string, mixed>>
     */
    public static function childMoved(array $items, int $from, int $to): array
    {
        foreach ($items as $i => $row) {
            $current = self::ref($row);
            if ($current === null) {
                continue;
            }

            if ($current === $from) {
                $items[$i]['submenu'] = $to;
                continue;
            }

            $shifted = $current > $from ? $current - 1 : $current;
            $items[$i]['submenu'] = $shifted >= $to ? $shifted + 1 : $shifted;
        }

        return $items;
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array<string, mixed>>
     */
    public static function childrenSwapped(array $items, int $index, int $target): array
    {
        foreach ($items as $i => $row) {
            $current = self::ref($row);
            if ($current === null) {
                continue;
            }

            if ($current === $index) {
                $items[$i]['submenu'] = $target;
            } elseif ($current === $target) {
                $items[$i]['submenu'] = $index;
            }
        }

        return $items;
    }

    /** A stored reference as an int, or null when the row has none. */
    private static function ref(array $row): ?int
    {
        $value = $row['submenu'] ?? null;

        return ($value === null || $value === '' || ! is_numeric($value)) ? null : (int) $value;
    }
}
