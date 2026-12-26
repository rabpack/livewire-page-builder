<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Services\Builder;

use Elearnac\PageBuilder\Services\DocumentTree;
use Elearnac\PageBuilder\Services\LayerNavigator;
use Elearnac\PageBuilder\Services\MenuSubmenuRefs;
use Elearnac\PageBuilder\Services\ResponsiveSettings;

/**
 * Document-level block operations: insert, select, move, duplicate, remove,
 * inline editing and layer ordering.
 */
final class BlockOperations
{
    public function __construct(
        private readonly DocumentTree $tree,
        private readonly BuilderHistory $history,
        private readonly PagePersistence $persistence,
        private readonly BlockFactory $factory,
        private readonly DocumentGrid $grid,
        private readonly CanvasManager $canvas,
        private readonly MenuManager $menus,
        private readonly MediaManager $media,
        private readonly SliderAppearanceManager $sliders,
        private readonly DeviceManager $devices,
        private readonly ResponsiveSettings $responsive,
        private readonly LayerNavigator $layers,
    ) {
    }

    public function canHaveChildren(string $type): bool
    {
        return $this->devices->canHaveChildren($type);
    }

    public function dropBlock(EditorState $state, string $type, int $index, string $parent = '', ?array $position = null, ?int $tab = null): bool
    {
        if ($this->sliders->sliderRootForCardPath($state, $parent) !== null && ! str_starts_with($type, 'move:')) {
            $this->sliders->addSliderCardElement($state, $type, $parent, $index);

            return false;
        }

        $this->history->push($state);
        if (str_starts_with($type, 'move:')) {
            $moving = substr($type, 5);

            if ($position !== null) {
                $this->canvas->placeCanvasChild($state, $moving, $position);

                if ((string) ($this->tree->parent($moving) ?? '') === $parent) {
                    $index = $this->tree->index($moving);
                }
            }

            $landed = $this->moveBlockTo($state, $moving, $parent, $index);
            if ($tab !== null && $landed !== null) {
                $this->tree->setValue($state->document, $landed.'.settings.tab', $tab);
            }

            return true;
        }

        [$type, $overrides] = $this->factory->parseDroppableType($type);
        $block = $this->factory->makeBlock($state, $type, $overrides);
        if (! $block) {
            return false;
        }

        if ($tab !== null) {
            $block['settings']['tab'] = $tab;
        }

        $this->menus->adjustMenuSubmenus($state, $parent, fn (array $items) => MenuSubmenuRefs::childInserted($items, $index));
        $state->selected = $this->tree->insert($state->document, $parent, $index, $block);
        if ($position !== null) {
            $this->canvas->placeCanvasChild($state, $state->selected, $position);
        }
        $state->activeParent = $this->canHaveChildren($type) ? $state->selected : $parent;
        $this->grid->syncGridColumns($state, $parent);
        $this->media->syncSelection($state);
        $this->persistence->save($state);

        return true;
    }

    public function addBlock(EditorState $state, string $type, ?string $parent = null): void
    {
        $parent ??= $state->activeParent;
        if ($this->sliders->sliderRootForCardPath($state, $parent) !== null) {
            $this->sliders->addSliderCardElement($state, $type, $parent);

            return;
        }

        $this->history->push($state);
        [$type, $overrides] = $this->factory->parseDroppableType($type);
        $block = $this->factory->makeBlock($state, $type, $overrides);
        if (! $block) {
            return;
        }

        $block = $this->factory->applyActiveTab($state, $block, (string) $parent);

        $state->selected = $this->tree->insert($state->document, $parent, PHP_INT_MAX, $block);
        $state->activeParent = $this->canHaveChildren($type) ? $state->selected : $parent;
        $this->grid->syncGridColumns($state, $parent);
        $this->media->syncSelection($state);
        $this->persistence->save($state);
    }

    public function addReadyColumns(EditorState $state, string $path): void
    {
        $row = $this->tree->get($state->document, $path);
        if (! is_array($row) || ($row['type'] ?? '') !== 'row') {
            return;
        }

        $children = array_values((array) ($row['children'] ?? []));
        foreach ($children as $child) {
            $isFillerColumn = ($child['type'] ?? '') === 'column'
                && count((array) ($child['children'] ?? [])) === 0
                && count((array) ($child['settings']['styles'] ?? [])) === 0;
            if (! $isFillerColumn) {
                return;
            }
        }

        $count = (int) $this->responsive->value((array) $row['settings'], 'columns', '12', 'desktop');
        $count = max(1, min(12, $count));

        $columns = [];
        for ($i = 0; $i < $count; $i++) {
            $columns[] = $this->factory->makeBlock($state, 'column', ['span' => '1', 'responsive' => ['mobile' => ['span' => '1'], 'tablet' => ['span' => '1']]]);
        }

        $this->history->push($state);
        $this->tree->setValue($state->document, $path.'.children', $columns);
        if (($row['settings']['responsive']['mobile']['columns'] ?? null) === null) {
            $this->tree->setValue($state->document, $path.'.settings.responsive.mobile.columns', '1');
        }
        $this->persistence->save($state);
    }

    public function selectBlock(EditorState $state, string $path): bool
    {
        if (! $this->tree->get($state->document, $path)) {
            return false;
        }

        $state->selected = $path;
        $type = (string) $this->tree->value($state->document, $path.'.type');
        $state->activeParent = $this->canHaveChildren($type) ? $path : (string) ($this->tree->parent($path) ?? '');
        $this->media->syncSelection($state);

        return true;
    }

    public function deselect(EditorState $state): void
    {
        $state->selected = null;
        $state->activeParent = '';
    }

    public function selectRelative(EditorState $state, int $delta): bool
    {
        $paths = $this->flattenLayerPaths($this->layers->tree($state->document));
        if ($paths === []) {
            return false;
        }
        $current = $state->selected === null ? -1 : (int) array_search($state->selected, $paths, true);
        $next = max(0, min(count($paths) - 1, $current + $delta));

        return $this->selectBlock($state, $paths[$next]);
    }

    private function flattenLayerPaths(array $nodes): array
    {
        $paths = [];
        foreach ($nodes as $node) {
            $paths[] = $node['path'];
            foreach ($this->flattenLayerPaths((array) ($node['children'] ?? [])) as $child) {
                $paths[] = $child;
            }
        }

        return $paths;
    }

    public function removeBlock(EditorState $state, string $path): void
    {
        if ($this->tree->get($state->document, $path) === null) {
            return;
        }

        $this->history->push($state);
        $this->menus->adjustMenuSubmenus(
            $state,
            (string) ($this->tree->parent($path) ?? ''),
            fn (array $items) => MenuSubmenuRefs::childRemoved($items, $this->tree->index($path)),
        );
        $removed = $this->tree->remove($state->document, $path);
        if (! $removed) {
            return;
        }

        $parent = (string) $removed['parent'];
        $state->selected = $this->tree->siblingAfterRemoval(
            $parent,
            $removed['index'],
            $this->tree->countChildren($state->document, $parent)
        );
        if ($state->selected === null || ! $this->tree->get($state->document, $state->selected)) {
            $cardRoot = $this->sliders->sliderRootForCardPath($state, $parent);
            $state->selected = match (true) {
                $parent !== '' && $this->tree->get($state->document, $parent) => $parent,
                $cardRoot !== null => $cardRoot,
                default => null,
            };
        }
        $state->activeParent = $parent;
        $this->media->syncSelection($state);
        $this->persistence->save($state);
    }

    public function moveBlock(EditorState $state, string $path, int $direction): void
    {
        if ($this->tree->get($state->document, $path) === null) {
            return;
        }

        $parent = (string) ($this->tree->parent($path) ?? '');
        $index = $this->tree->index($path);
        $target = $index + $direction;
        if ($this->tree->get($state->document, $this->tree->childPath($parent, $target)) === null) {
            return;
        }

        $this->history->push($state);
        $this->menus->adjustMenuSubmenus(
            $state,
            $parent,
            fn (array $items) => MenuSubmenuRefs::childrenSwapped($items, $index, $target),
        );
        $moved = $this->tree->swap($state->document, $path, $direction);
        if ($moved === null) {
            return;
        }
        $state->selected = $moved;
        $this->persistence->save($state);
    }

    public function duplicateBlock(EditorState $state, string $path): void
    {
        if ($this->tree->get($state->document, $path) === null) {
            return;
        }

        $parent = (string) ($this->tree->parent($path) ?? '');
        $this->history->push($state);
        $this->menus->adjustMenuSubmenus(
            $state,
            $parent,
            fn (array $items) => MenuSubmenuRefs::childInserted($items, $this->tree->index($path) + 1),
        );
        $copy = $this->tree->duplicate($state->document, $path);
        if ($copy === null) {
            return;
        }
        $this->factory->refreshDuplicatedInputNames($state, $copy);
        $state->selected = $copy;
        $this->media->syncSelection($state);
        $this->persistence->save($state);
    }

    public function moveBlockTo(EditorState $state, string $from, string $parent, int $index): ?string
    {
        $sourceCard = $this->sliders->sliderRootForCardPath($state, $from);
        $targetCard = $this->sliders->sliderRootForCardPath($state, $parent);
        if ($sourceCard !== $targetCard) {
            return null;
        }
        if ($sourceCard !== null && $parent !== $sourceCard.'.settings.card'
            && $this->tree->value($state->document, $parent.'.type') !== 'container') {
            return null;
        }

        $this->menus->adjustMenuSubmenusForMove($state, $from, $parent, $index);
        $moved = $this->tree->move($state->document, $from, $parent, $index);
        if ($moved === null) {
            return null;
        }
        $state->selected = $moved;
        $state->activeParent = $parent;
        $this->media->syncSelection($state);
        $this->persistence->save($state);

        return $moved;
    }

    public function toggleBlockVisibility(EditorState $state, string $path): void
    {
        $block = $this->tree->get($state->document, $path);
        if (! $block) {
            return;
        }

        $this->history->push($state);
        $this->tree->setValue($state->document, $path.'.hidden', ! ($block['hidden'] ?? false));
        $this->persistence->save($state);
    }

    public function renameBlock(EditorState $state, string $path, string $label): void
    {
        if (! $this->tree->get($state->document, $path)) {
            return;
        }

        $this->tree->setValue($state->document, $path.'.label', trim(mb_substr($label, 0, 60)));
        $this->persistence->save($state);
    }

    public function moveLayer(EditorState $state, string $from, string $to, string $place): void
    {
        if ($from === '' || $from === $to || ! $this->tree->get($state->document, $from)) {
            return;
        }
        if ($this->tree->isDescendant($to, $from)) {
            return;
        }

        if ($place === 'end') {
            $parent = $to;
            $index = PHP_INT_MAX;
        } else {
            $parent = (string) ($this->tree->parent($to) ?? '');
            $index = $this->tree->index($to);
        }

        $this->history->push($state);
        $this->menus->adjustMenuSubmenusForMove($state, $from, $parent, $index);
        $moved = $this->tree->move($state->document, $from, $parent, $index);
        if ($moved === null) {
            return;
        }
        $state->selected = $moved;
        $state->activeParent = $parent;
        $this->media->syncSelection($state);
        $this->persistence->save($state);
    }

    public function updateInlineValue(EditorState $state, string $path, string $key, string $value): void
    {
        if (! in_array($key, ['title', 'subtitle', 'body', 'label'], true)) {
            return;
        }
        if (! $this->tree->get($state->document, $path)) {
            return;
        }

        $value = trim(mb_substr($value, 0, 2000));
        $previous = (string) $this->tree->value($state->document, $path.'.settings.'.$key, '');
        if ($value === $previous) {
            return;
        }

        $this->history->push($state);
        $this->tree->setValue($state->document, $path.'.settings.'.$key, $value);
        $this->persistence->save($state);
    }
}
