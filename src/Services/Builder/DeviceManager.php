<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Services\Builder;

use Elearnac\PageBuilder\ComponentRegistry;
use Elearnac\PageBuilder\Services\DocumentTree;
use Illuminate\Support\Arr;

/**
 * Device switching and copying base settings into per-device responsive
 * overrides.
 */
final class DeviceManager
{
    public function __construct(
        private readonly ComponentRegistry $registry,
        private readonly DocumentTree $tree,
        private readonly DocumentGrid $grid,
        private readonly MediaManager $media,
        private readonly SliderPaths $sliders,
        private readonly PagePersistence $persistence,
    ) {
    }

    public function setDevice(EditorState $state, string $device): void
    {
        if (! in_array($device, DocumentGrid::DEVICES, true)) {
            return;
        }

        $state->device = $device;
        $this->setDesignDevice($state, $device);
    }

    public function setDesignDevice(EditorState $state, string $device): void
    {
        if (! in_array($device, DocumentGrid::DEVICES, true)) {
            return;
        }

        $state->designDevice = $device;
        $state->device = $device;
        if ($device === 'desktop') {
            return;
        }

        if ($state->selected && $this->sliders->sliderRootForCardPath($state, $state->selected) === null) {
            $type = (string) data_get($state->document, $state->selected.'.type');
            $fields = $this->registry->responsiveMode($type) === 'auto'
                ? []
                : (array) ($this->registry->get($type)['fields'] ?? []);
            foreach ($fields as $key => $field) {
                if (! empty($field['base_only'])) {
                    continue;
                }
                if (is_array($field['devices'] ?? null) && ! in_array($device, $field['devices'], true)) {
                    continue;
                }
                $base = $state->selected.'.settings.'.$key;
                $override = $state->selected.'.settings.responsive.'.$device.'.'.$key;
                if (! Arr::has($state->document, $override)) {
                    data_set($state->document, $override, data_get($state->document, $base));
                }
            }
        }

        foreach (array_keys($state->pageSettings) as $key) {
            if (in_array($key, ['responsive', 'container_mode', 'container_width'], true)) {
                continue;
            }
            $override = 'responsive.'.$device.'.'.$key;
            if (! Arr::has($state->pageSettings, $override)) {
                data_set($state->pageSettings, $override, $state->pageSettings[$key]);
            }
        }

        if ($state->selected !== null) {
            $this->grid->syncGridColumns($state, $state->selected);
        }

        $this->media->syncSelection($state);
        $this->persistence->save($state);
    }

    public function setAddTarget(EditorState $state, string $path, ?int $tab = null): void
    {
        $state->activeParent = $this->tree->get($state->document, $path)
            && $this->canHaveChildren((string) data_get($state->document, $path.'.type'))
            ? $path
            : '';
        $state->activeTab = $state->activeParent === '' ? null : $tab;
        $state->activeTabPath = $state->activeTab === null ? '' : $state->activeParent;
    }

    public function clearAddTarget(EditorState $state): void
    {
        $state->activeParent = '';
        $state->activeTab = null;
        $state->activeTabPath = '';
    }

    public function canHaveChildren(string $type): bool
    {
        $definition = $this->registry->get($type);

        return (bool) data_get($definition, 'children')
            || (string) data_get($definition, 'view') === 'layout';
    }
}
