<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Services\Builder;

use Elearnac\PageBuilder\Services\DocumentTree;
use Elearnac\PageBuilder\Services\MenuSubmenuRefs;
use Elearnac\PageBuilder\Support\TableData;

/**
 * Templates, clipboard, import/export, table editing and device visibility.
 */
final class BlockTransfer
{
    public function __construct(
        private readonly DocumentTree $tree,
        private readonly BuilderHistory $history,
        private readonly PagePersistence $persistence,
        private readonly BlockFactory $factory,
        private readonly SliderPaths $sliders,
        private readonly MenuManager $menus,
    ) {
    }

    public function applyTemplate(EditorState $state, string $key): ?string
    {
        $template = config("page-builder.templates.{$key}");

        if (! is_array($template)) {
            return 'الگوی درخواستی یافت نشد.';
        }

        $this->history->push($state);
        $state->document = [];

        foreach ((array) data_get($template, 'blocks', []) as $definition) {
            $block = $this->factory->makeBlock($state, (string) data_get($definition, 'type', ''), (array) data_get($definition, 'settings', []));
            if ($block) {
                $state->document[] = $block;
            }
        }

        $state->selected = count($state->document) ? '0' : null;
        $state->activeParent = '';
        $this->persistence->save($state);

        return null;
    }

    /** Returns null when nothing is selected (clipboard untouched). */
    public function copyBlock(EditorState $state): ?array
    {
        if ($state->selected === null) {
            return null;
        }

        return $this->tree->get($state->document, $state->selected) ?? [];
    }

    public function pasteBlock(EditorState $state, array $clipboard): ?string
    {
        if (! $clipboard || ! isset($clipboard['type'])) {
            return 'ابتدا یک المان را کپی کنید.';
        }

        $this->history->push($state);
        $parent = $state->activeParent;
        if ($state->selected !== null) {
            $parent = (string) ($this->tree->parent($state->selected) ?? '');
        }
        $copy = json_decode(json_encode($clipboard), true);
        $cardRoot = $this->sliders->sliderRootForCardPath($state, $parent);
        if ($cardRoot !== null && (! $this->sliders->isValidSliderCardTree([$copy])
            || ($parent !== $cardRoot.'.settings.card' && $this->tree->value($state->document, $parent.'.type') !== 'container'))) {
            return 'فقط المانهای مجاز کارت را میتوانید در این بخش قرار دهید.';
        }

        $index = $state->selected === null ? PHP_INT_MAX : $this->tree->index($state->selected) + 1;
        $this->menus->adjustMenuSubmenus($state, $parent, fn (array $items) => MenuSubmenuRefs::childInserted($items, $index));
        $state->selected = $this->tree->insert($state->document, $parent, $index, $copy);
        $this->persistence->save($state);

        return null;
    }

    public function prepareExport(EditorState $state): string
    {
        return (string) json_encode([
            'settings' => $state->pageSettings,
            'document' => $state->document,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public function importDocument(EditorState $state, string $importText): ?string
    {
        $payload = json_decode($importText, true);

        if (! is_array($payload) || ! is_array(data_get($payload, 'document')) || count(data_get($payload, 'document')) > 100) {
            return 'ساختار فایل معتبر نیست.';
        }

        $blocks = [];
        foreach (data_get($payload, 'document') as $definition) {
            if (! is_array($definition) || ! $this->factory->supports((string) data_get($definition, 'type', ''))) {
                return 'یکی از المانهای فایل شناخته شده نیست.';
            }
            $block = $this->factory->makeBlock($state, (string) $definition['type'], (array) data_get($definition, 'settings', []));
            if ($block) {
                $blocks[] = $block;
            }
        }

        $this->history->push($state);
        $state->document = $blocks;
        $state->pageSettings = array_merge($state->pageSettings, (array) data_get($payload, 'settings', []));
        $state->selected = count($blocks) ? '0' : null;
        $state->activeParent = '';
        $this->persistence->save($state);

        return null;
    }

    public function clearPage(EditorState $state): void
    {
        $this->history->push($state);
        $state->document = [];
        $state->selected = null;
        $state->activeParent = '';
        $this->persistence->save($state);
    }

    public function selectedTablePath(EditorState $state): ?string
    {
        if ($state->selected === null
            || $this->tree->value($state->document, $state->selected.'.type') !== TableData::TYPE) {
            return null;
        }

        return $state->selected;
    }

    public function tableAction(EditorState $state, string $action, int $index = 0): void
    {
        $path = $this->selectedTablePath($state);

        if ($path === null) {
            return;
        }

        $key = $path.'.settings.'.TableData::KEY;
        $before = (array) $this->tree->value($state->document, $key, []);
        $after = TableData::apply($before, $action, $index);

        if ($after === $before) {
            return;
        }

        $this->history->push($state);
        $this->tree->setValue($state->document, $key, $after);
        $this->persistence->save($state);
    }

    public function normalizeTableData(EditorState $state, string $name): void
    {
        if (preg_match('/^document\.(.+?)\.settings\.'.TableData::KEY.'(?:\.|$)/', $name, $matches) !== 1) {
            return;
        }

        $key = $matches[1].'.settings.'.TableData::KEY;
        $current = $this->tree->value($state->document, $key, []);
        $normalized = TableData::normalize($current);

        if ($normalized !== $current) {
            $this->tree->setValue($state->document, $key, $normalized);
        }
    }

    public function toggleDevice(EditorState $state, string $path, string $device): void
    {
        $current = (bool) $this->tree->value($state->document, $path.'.devices.'.$device, true);
        $this->tree->setValue($state->document, $path.'.devices.'.$device, ! $current);
        $this->persistence->save($state);
    }
}
