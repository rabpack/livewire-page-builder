<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Services\Builder;

use Elearnac\PageBuilder\ComponentRegistry;
use Elearnac\PageBuilder\Services\DocumentTree;
use Elearnac\PageBuilder\Support\SliderCardElements;
use Elearnac\PageBuilder\Support\SliderCardPresets;
use Elearnac\PageBuilder\Support\SliderTypes;

/**
 * Dynamic slider card builder, appearance presets and numeric/boolean
 * normalisation for block settings.
 */
final class SliderAppearanceManager
{
    public function __construct(
        private readonly ComponentRegistry $registry,
        private readonly DocumentTree $tree,
        private readonly SliderPaths $paths,
        private readonly MediaManager $media,
        private readonly BuilderHistory $history,
        private readonly PagePersistence $persistence,
    ) {
    }

    public function sliderRootForCardPath(EditorState $state, string $path): ?string
    {
        return $this->paths->sliderRootForCardPath($state, $path);
    }

    public function addSliderCardElement(EditorState $state, string $type, string $parent, int $index = PHP_INT_MAX): void
    {
        $root = $this->sliderRootForCardPath($state, $parent);
        if ($root === null || ! isset(SliderCardElements::options()[$type])) {
            return;
        }

        $isCardRoot = $parent === $root.'.settings.card';
        if (! $isCardRoot && $this->tree->value($state->document, $parent.'.type') !== 'container') {
            return;
        }

        $block = SliderCardElements::make($type);
        if ($block === null) {
            return;
        }

        $this->history->push($state);
        $state->selected = $this->tree->insert($state->document, $parent, $index, $block);
        $state->activeParent = $type === 'container' ? $state->selected : $parent;
        $this->media->syncSelection($state);
        $this->persistence->save($state);
    }

    public function resetSliderAppearanceValue(EditorState $state, string $key): void
    {
        if ($state->selected === null || ! SliderTypes::isSlider($this->tree->value($state->document, $state->selected.'.type'))) {
            return;
        }

        $sliderType = (string) $this->tree->value($state->document, $state->selected.'.type');
        $defaults = (array) data_get($this->registry->get($sliderType), 'fields.appearance.default', []);

        if (! array_key_exists($key, $defaults)) {
            return;
        }

        $path = $state->selected.'.settings.appearance.'.$key;
        $current = $this->tree->value($state->document, $path, $defaults[$key]);

        if ($current === $defaults[$key]) {
            return;
        }

        $this->history->push($state);
        $this->tree->setValue($state->document, $path, $defaults[$key]);
        $this->persistence->save($state);
    }

    public function applySliderCardPreset(EditorState $state, string $preset): void
    {
        if ($state->selected === null || ! SliderTypes::isSlider($this->tree->value($state->document, $state->selected.'.type'))) {
            return;
        }
        if (! array_key_exists($preset, SliderCardPresets::options())) {
            return;
        }

        $this->history->push($state);
        $this->tree->setValue($state->document, $state->selected.'.settings.card', SliderCardPresets::make($preset));
        $this->persistence->save($state);
    }

    public function coerceNumericAppearance(EditorState $state, string $name, mixed $value): void
    {
        if (! is_string($value) || ! preg_match('/^document\.(.+)\.settings\.appearance\.([A-Za-z0-9_]+)$/', $name, $matches)) {
            return;
        }

        if (! is_numeric($value)) {
            return;
        }

        $sliderType = (string) $this->tree->value($state->document, $matches[1].'.type');
        $default = data_get($this->registry->get($sliderType), 'fields.appearance.default.'.$matches[2]);
        if (! is_int($default) && ! is_float($default)) {
            return;
        }

        $typedValue = str_contains($value, '.') ? (float) $value : (int) $value;
        data_set($state->document, $matches[1].'.settings.appearance.'.$matches[2], $typedValue);
    }

    public function normalizeDocumentSetting(EditorState $state, string $name): void
    {
        if (preg_match('/^document\.(.+?)\.settings\.((?:responsive\.[^.]+\.)?)([A-Za-z0-9_]+)$/', $name, $matches) !== 1) {
            return;
        }

        $blockPath = $matches[1];
        $fieldPath = $blockPath.'.settings.'.$matches[2].$matches[3];
        $field = data_get($this->registry->get((string) data_get($state->document, $blockPath.'.type')), 'fields.'.$matches[3]);

        if (! is_array($field) || ! in_array($field['type'] ?? '', ['number', 'color'], true)) {
            return;
        }

        if ($this->valueFitsField((string) $field['type'], data_get($state->document, $fieldPath))) {
            return;
        }

        data_set($state->document, $fieldPath, $field['default'] ?? ($field['type'] === 'number' ? 0 : '#ffffff'));
    }

    public function valueFitsField(string $type, mixed $value): bool
    {
        if (! is_string($value)) {
            return $type === 'number' ? is_numeric($value) : $value === null;
        }

        return $type === 'number'
            ? preg_match('/^-?\d*\.?\d*$/', $value) === 1
            : preg_match('/^(?:|#[0-9a-fA-F]{0,6})$/', $value) === 1;
    }

    public function normalizeSwiperCompatibility(EditorState $state, string $name): void
    {
        if (! preg_match('/^document\.(.+\.settings\.swiper)\.(effect|loop|centeredSlides)$/', $name, $matches)) {
            return;
        }

        $base = $matches[1];
        if (data_get($state->document, $base.'.effect') === 'cards') {
            data_set($state->document, $base.'.loop', false);
        }
        if (filter_var(data_get($state->document, $base.'.loop'), FILTER_VALIDATE_BOOLEAN)) {
            data_set($state->document, $base.'.centeredSlides', false);
        }
        if ($matches[2] === 'centeredSlides' && filter_var(data_get($state->document, $base.'.centeredSlides'), FILTER_VALIDATE_BOOLEAN)) {
            data_set($state->document, $base.'.loop', false);
        }
    }

    public function isValidSliderCardTree(array $blocks): bool
    {
        return $this->paths->isValidSliderCardTree($blocks);
    }
}
