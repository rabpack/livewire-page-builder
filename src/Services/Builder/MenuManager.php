<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Services\Builder;

use Elearnac\PageBuilder\Services\DocumentTree;
use Elearnac\PageBuilder\Services\MenuSubmenuRefs;
use Elearnac\PageBuilder\Support\MenuItems;

/**
 * Menu items, menu submenu pointer remapping and generic interaction rules.
 */
final class MenuManager
{
    public function __construct(
        private readonly DocumentTree $tree,
        private readonly PagePersistence $persistence,
    ) {
    }

    public function selectedList(EditorState $state, string $key): array
    {
        if ($state->selected === null) {
            return [];
        }

        return array_values((array) $this->tree->value($state->document, $state->selected.'.settings.'.$key, []));
    }

    public function writeSelectedList(EditorState $state, string $key, array $items): void
    {
        if ($state->selected === null) {
            return;
        }

        $this->tree->setValue($state->document, $state->selected.'.settings.'.$key, $items);
        $this->persistence->save($state);
    }

    public function adjustMenuSubmenus(EditorState $state, string $menuPath, callable $change): void
    {
        if ($menuPath === '' || (string) $this->tree->value($state->document, $menuPath.'.type') !== 'menu') {
            return;
        }

        $items = (array) $this->tree->value($state->document, $menuPath.'.settings.menu_items', []);
        $changed = $change($items);
        if ($changed !== $items) {
            $this->tree->setValue($state->document, $menuPath.'.settings.menu_items', $changed);
        }
    }

    public function adjustMenuSubmenusForMove(EditorState $state, string $from, string $parent, int $index): void
    {
        if ($from === '' || $from === $parent
            || $this->tree->get($state->document, $from) === null
            || $this->tree->isDescendant($parent, $from)) {
            return;
        }

        $sourceParent = (string) ($this->tree->parent($from) ?? '');
        $sourceIndex = $this->tree->index($from);

        if ($sourceParent === $parent) {
            $this->adjustMenuSubmenus($state, $parent, fn (array $items) => MenuSubmenuRefs::childMoved(
                $items,
                $sourceIndex,
                $sourceIndex < $index ? $index - 1 : $index,
            ));

            return;
        }

        $this->adjustMenuSubmenus($state, $sourceParent, fn (array $items) => MenuSubmenuRefs::childRemoved($items, $sourceIndex));
        $this->adjustMenuSubmenus($state, $parent, fn (array $items) => MenuSubmenuRefs::childInserted($items, $index));
    }

    public function addMenuItem(EditorState $state): void
    {
        $items = $this->selectedList($state, 'menu_items');
        $items[] = ['label' => 'آیتم جدید', 'url' => '#', 'icon' => '', 'depth' => 0, 'submenu' => null];
        $this->writeSelectedList($state, 'menu_items', $items);
    }

    public function removeMenuItem(EditorState $state, int $index): void
    {
        $items = $this->selectedList($state, 'menu_items');
        unset($items[$index]);
        $this->writeSelectedList($state, 'menu_items', $items);
    }

    public function indentMenuItem(EditorState $state, int $index): void
    {
        $items = $this->selectedList($state, 'menu_items');
        if (! MenuItems::canIndent($items, $index)) {
            return;
        }

        $items[$index]['depth'] = min(MenuItems::MAX_DEPTH, (int) ($items[$index]['depth'] ?? 0) + 1);
        $this->writeSelectedList($state, 'menu_items', $items);
    }

    public function outdentMenuItem(EditorState $state, int $index): void
    {
        $items = $this->selectedList($state, 'menu_items');
        if (! MenuItems::canOutdent($items, $index)) {
            return;
        }

        $items[$index]['depth'] = max(0, (int) ($items[$index]['depth'] ?? 0) - 1);
        $this->writeSelectedList($state, 'menu_items', $items);
    }

    public function addInteraction(EditorState $state): void
    {
        $rules = $this->selectedList($state, 'interactions');
        $rules[] = ['trigger' => 'click', 'action' => 'toggle', 'target' => '', 'class' => ''];
        $this->writeSelectedList($state, 'interactions', $rules);
    }

    public function removeInteraction(EditorState $state, int $index): void
    {
        $rules = $this->selectedList($state, 'interactions');
        unset($rules[$index]);
        $this->writeSelectedList($state, 'interactions', $rules);
    }
}
