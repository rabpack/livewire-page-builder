<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Services\Builder;

use Elearnac\PageBuilder\Services\DocumentTree;
use Elearnac\PageBuilder\Support\DesignTokens;
use Elearnac\PageBuilder\Support\TailwindCatalog;

/**
 * Block style declarations and page-level design tokens.
 */
final class StyleManager
{
    /** Builder device => breakpoint the declaration stores its value under. */
    public const DEVICE_BREAKPOINTS = ['mobile' => 'max-sm', 'tablet' => 'md', 'desktop' => 'xl', 'wide' => '2xl'];

    public function __construct(
        private readonly DocumentTree $tree,
        private readonly PagePersistence $persistence,
        private readonly TailwindCatalog $catalog,
    ) {
    }

    public function addStyleItem(EditorState $state, string $path): void
    {
        $styles = (array) $this->tree->value($state->document, $path.'.settings.styles', []);
        $styles[] = ['property' => 'width', 'breakpoint' => '', 'dark' => false, 'value' => '', 'unit' => ''];
        $this->tree->setValue($state->document, $path.'.settings.styles', array_values($styles));
        $this->persistence->save($state);
    }

    public function setStyleValue(EditorState $state, string $path, string $property, string $device, string $mode, string $value, string $unit = ''): void
    {
        $definition = $this->catalog->property($property);
        if ($definition === null || ! $this->tree->get($state->document, $path)) {
            return;
        }

        $breakpoint = self::DEVICE_BREAKPOINTS[$device] ?? '';
        $dark = $mode === 'dark';
        $value = trim($value);

        $styles = (array) $this->tree->value($state->document, $path.'.settings.styles', []);

        if ($value === '') {
            $styles = array_values(array_filter($styles, fn (array $item): bool => ! (
                ($item['property'] ?? '') === $property && ($item['breakpoint'] ?? '') === $breakpoint && (bool) ($item['dark'] ?? false) === $dark
            ), ARRAY_FILTER_USE_BOTH));
            $this->tree->setValue($state->document, $path.'.settings.styles', $styles);
            $this->persistence->save($state);
            return;
        }

        $index = $this->findStyleIndex($styles, $property, $breakpoint, $dark);
        if ($index === null) {
            $styles[] = ['property' => $property, 'breakpoint' => $breakpoint, 'dark' => $dark, 'value' => '', 'unit' => ''];
            $index = count($styles) - 1;
        }

        $styles[$index]['value'] = $definition['kind'] === 'scale' && $unit !== '' ? (string) (float) $value : $value;
        $styles[$index]['unit'] = $unit;
        $this->tree->setValue($state->document, $path.'.settings.styles', array_values($styles));
        $this->persistence->save($state);
    }

    public function clearStyleValue(EditorState $state, string $path, string $property, string $device): void
    {
        if (! $this->tree->get($state->document, $path)) {
            return;
        }

        $breakpoint = self::DEVICE_BREAKPOINTS[$device] ?? '';
        $styles = (array) $this->tree->value($state->document, $path.'.settings.styles', []);
        $styles = array_values(array_filter($styles, fn (array $item): bool => ! (
            ($item['property'] ?? '') === $property && ($item['breakpoint'] ?? '') === $breakpoint
        ), ARRAY_FILTER_USE_BOTH));
        $this->tree->setValue($state->document, $path.'.settings.styles', $styles);
        $this->persistence->save($state);
    }

    public function findStyleIndex(array $styles, string $property, string $breakpoint, bool $dark): ?int
    {
        foreach ($styles as $index => $item) {
            if (($item['property'] ?? '') === $property
                && ($item['breakpoint'] ?? '') === $breakpoint
                && (bool) ($item['dark'] ?? false) === $dark) {
                return (int) $index;
            }
        }

        return null;
    }

    public function removeStyleItem(EditorState $state, string $path, int $index): void
    {
        $styles = (array) $this->tree->value($state->document, $path.'.settings.styles', []);
        unset($styles[$index]);
        $this->tree->setValue($state->document, $path.'.settings.styles', array_values($styles));
        $this->persistence->save($state);
    }

    public function setStyleProperty(EditorState $state, string $path, int $index, string $property): void
    {
        $styles = (array) $this->tree->value($state->document, $path.'.settings.styles', []);
        if (! isset($styles[$index])) {
            return;
        }

        $styles[$index]['property'] = $property;
        $styles[$index]['value'] = '';
        $styles[$index]['unit'] = '';
        $this->tree->setValue($state->document, $path.'.settings.styles', array_values($styles));
        $this->persistence->save($state);
    }

    public function setStylePreset(EditorState $state, string $path, int $index, string $preset): void
    {
        $styles = (array) $this->tree->value($state->document, $path.'.settings.styles', []);
        if (! isset($styles[$index])) {
            return;
        }

        $styles[$index]['value'] = $preset;
        $styles[$index]['unit'] = '';
        $this->tree->setValue($state->document, $path.'.settings.styles', array_values($styles));
        $this->persistence->save($state);
    }

    public function setTokenValue(EditorState $state, string $type, string $id, string $field, mixed $value): void
    {
        if (! array_key_exists($type, DesignTokens::TYPES) || ! in_array($field, ['label', 'value'], true)) {
            return;
        }
        $cleanId = preg_replace('/[^a-zA-Z0-9\-]/', '', $id) ?? '';
        if ($cleanId === '') {
            return;
        }
        $tokens = DesignTokens::normalize($state->pageSettings['design_tokens'] ?? []);
        if (! isset($tokens[$type][$cleanId])) {
            $tokens[$type][$cleanId] = ['label' => $cleanId, 'value' => ''];
        }
        $tokens[$type][$cleanId][$field] = (string) $value;
        $state->pageSettings['design_tokens'] = $tokens;
        $this->persistence->save($state);
    }

    public function addToken(EditorState $state, string $type): void
    {
        if (! array_key_exists($type, DesignTokens::TYPES)) {
            return;
        }
        $tokens = DesignTokens::normalize($state->pageSettings['design_tokens'] ?? []);
        $id = 'token-'.substr(md5(uniqid('', true)), 0, 8);
        $tokens[$type][$id] = [
            'label' => 'توکن جدید',
            'value' => $type === 'color' ? '#18b7a5' : ($type === 'size' ? '16px' : (string) config('page-builder.fonts.default', 'system')),
        ];
        $state->pageSettings['design_tokens'] = $tokens;
        $this->persistence->save($state);
    }

    public function removeToken(EditorState $state, string $type, string $id): void
    {
        if (! array_key_exists($type, DesignTokens::TYPES)) {
            return;
        }
        $tokens = DesignTokens::normalize($state->pageSettings['design_tokens'] ?? []);
        unset($tokens[$type][$id]);
        $state->pageSettings['design_tokens'] = $tokens;
        $this->persistence->save($state);
    }
}
