<?php

namespace Elearnac\PageBuilder\Support;

/**
 * Manual menu items are stored as a FLAT list where every row carries its
 * own `depth` (0..2). Rebuilding the nested tree at render time keeps the
 * sidebar editor trivial: rows reorder with plain swaps and the tree is
 * always derived from what is actually stored — never kept in sync by hand.
 */
final class MenuItems
{
    /** Deepest nesting level (0 = top row). */
    public const MAX_DEPTH = 2;

    /**
     * URL schemes a menu link may use. Anything else (javascript:, data:…)
     * collapses to '#', so a pasted link can never become an XSS vector.
     */
    private const SAFE_URL_PREFIXES = ['/', '#', 'http://', 'https://', 'mailto:', 'tel:'];

    /**
     * @return array<int, array{label: string, url: string, icon: string, depth: int}>
     */
    public static function normalize(array $items): array
    {
        $rows = [];

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $label = trim(strip_tags((string) ($item['label'] ?? '')));
            if ($label === '') {
                continue;
            }

            $rows[] = [
                'label' => $label,
                'url' => self::safeUrl((string) ($item['url'] ?? '')),
                'icon' => self::safeIcon((string) ($item['icon'] ?? '')),
                'depth' => min(self::MAX_DEPTH, max(0, (int) ($item['depth'] ?? 0))),
            ];
        }

        return $rows;
    }

    /**
     * Rebuilds the nested tree from the flat rows. A row whose parent is
     * missing is promoted (never dropped), so a half-edited list still
     * renders something sensible instead of vanishing.
     *
     * @return array<int, array{label: string, url: string, icon: string, depth: int, children: array}>
     */
    public static function tree(array $items): array
    {
        $tree = [];
        /** @var array<int, array> $lastAt last node seen at each depth */
        $lastAt = [];

        foreach (self::normalize($items) as $row) {
            $depth = $row['depth'];
            $node = $row + ['children' => []];

            $parentDepth = $depth - 1;
            while ($parentDepth >= 0 && ! isset($lastAt[$parentDepth])) {
                $parentDepth--;
            }

            if ($parentDepth >= 0) {
                $lastAt[$parentDepth]['children'][] = $node;
                $target = &$lastAt[$parentDepth]['children'][array_key_last($lastAt[$parentDepth]['children'])];
            } else {
                $tree[] = $node;
                $target = &$tree[array_key_last($tree)];
            }

            foreach (array_keys($lastAt) as $knownDepth) {
                if ($knownDepth > $depth) {
                    unset($lastAt[$knownDepth]);
                }
            }
            $lastAt[$depth] = &$target;
            unset($target);
        }

        return $tree;
    }

    /** Indent is allowed when the row above can become its parent. */
    public static function canIndent(array $items, int $index): bool
    {
        if ($index <= 0 || $index >= count($items)) {
            return false;
        }

        $depth = (int) ($items[$index]['depth'] ?? 0);

        return $depth < self::MAX_DEPTH && (int) ($items[$index - 1]['depth'] ?? 0) >= $depth;
    }

    public static function canOutdent(array $items, int $index): bool
    {
        return $index >= 0 && $index < count($items) && (int) ($items[$index]['depth'] ?? 0) > 0;
    }

    /**
     * An icon is only ever a class list (`far fa-rocket`), so anything that
     * could break out of the class attribute — quotes, brackets, slashes —
     * is dropped before the value reaches the markup.
     */
    private static function safeIcon(string $icon): string
    {
        return trim(preg_replace('/[^a-zA-Z0-9 _:-]/', '', $icon) ?? '');
    }

    private static function safeUrl(string $url): string
    {
        $url = trim($url);
        if ($url === '') {
            return '#';
        }

        $lower = strtolower($url);
        foreach (self::SAFE_URL_PREFIXES as $prefix) {
            if (str_starts_with($lower, $prefix)) {
                return $url;
            }
        }

        return '#';
    }
}
