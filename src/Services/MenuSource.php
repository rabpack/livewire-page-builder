<?php

namespace Elearnac\PageBuilder\Services;

use Elearnac\PageBuilder\Support\MenuItems;

/**
 * Resolves a menu's rows from the block settings: either the owner's own
 * flat item list, or the site's category tree (read through config so the
 * package never references a concrete module).
 */
final class MenuSource
{
    /** @return array<int, array{label: string, url: string, icon: string, depth: int, submenu: int|null, children: array}> */
    public function tree(array $settings): array
    {
        $rows = (string) ($settings['menu_source'] ?? 'manual') === 'categories'
            ? $this->categoryRows()
            : MenuItems::normalize((array) ($settings['menu_items'] ?? []));

        return MenuItems::tree($rows);
    }

    /**
     * Breadth-first walk of the configured category model so siblings stay
     * grouped and every row carries the depth it was found at.
     *
     * @return array<int, array{label: string, url: string, icon: string, depth: int}>
     */
    private function categoryRows(): array
    {
        $config = config('page-builder.menu', []);
        $model = $config['category_model'] ?? config('page-builder.catalog.category_model');

        if (! is_string($model) || $model === '' || ! class_exists($model)) {
            return [];
        }

        $records = $model::query()
            ->when($config['status_key'] ?? null, fn ($query, $key) => $query->where($key, $config['status_value'] ?? 1))
            ->when($config['order_key'] ?? null, fn ($query, $key) => $query->orderBy($key))
            ->limit((int) ($config['limit'] ?? 500))
            ->get();

        $parentKey = (string) ($config['parent_key'] ?? 'parent_id');
        $byParent = [];
        foreach ($records as $record) {
            $parent = (string) (data_get($record, $parentKey) ?? '');
            $byParent[$parent === '0' ? '' : $parent][] = $record;
        }

        $rows = [];
        $queue = array_map(
            fn ($record) => ['record' => $record, 'depth' => 0],
            $byParent[''] ?? []
        );

        while ($queue !== []) {
            $current = array_shift($queue);
            $rows[] = $this->categoryRow($current['record'], $current['depth'], $config);

            if ($current['depth'] >= MenuItems::MAX_DEPTH) {
                continue;
            }

            foreach ($byParent[(string) $current['record']->getKey()] ?? [] as $child) {
                $queue[] = ['record' => $child, 'depth' => $current['depth'] + 1];
            }
        }

        return $rows;
    }

    private function categoryRow(object $record, int $depth, array $config): array
    {
        $labelKey = (string) ($config['label_key'] ?? config('page-builder.catalog.category_label', 'title'));
        $slugKey = (string) ($config['slug_key'] ?? 'slug');
        $pattern = (string) ($config['url_pattern'] ?? '/{slug}');

        $url = str_replace(
            ['{slug}', '{id}'],
            [(string) data_get($record, $slugKey, ''), (string) $record->getKey()],
            $pattern
        );

        $iconKey = $config['icon_key'] ?? null;

        return [
            'label' => (string) data_get($record, $labelKey, ''),
            'url' => $url,
            'icon' => $iconKey ? trim((string) data_get($record, $iconKey, '')) : '',
            'depth' => $depth,
        ];
    }
}
