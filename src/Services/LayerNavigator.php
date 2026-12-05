<?php

namespace Elearnac\PageBuilder\Services;

use Elearnac\PageBuilder\ComponentRegistry;
use Illuminate\Support\Str;

/**
 * Builds the flat/nested element tree shown in the builder's layer navigator.
 *
 * The navigator mirrors the document structure exactly, so paths produced here
 * can be passed straight to Builder::selectBlock(), moveBlock(), etc.
 */
final class LayerNavigator
{
    public function __construct(private ComponentRegistry $registry)
    {
    }

    public function tree(array $document): array
    {
        return $this->nodes($document, '');
    }

    private function nodes(array $document, string $parent): array
    {
        $nodes = [];

        foreach ($document as $index => $block) {
            if (! is_array($block) || ! isset($block['type']) || ! is_string($block['type'])) {
                continue;
            }

            $path = $parent === '' ? (string) $index : $parent.'.children.'.$index;
            $definition = $this->registry->get($block['type']) ?: [];
            $children = $this->nodes((array) ($block['children'] ?? []), $path);

            $nodes[] = [
                'path' => $path,
                'type' => $block['type'],
                'label' => $this->label($block, $definition, $path),
                'icon' => (string) ($definition['icon'] ?? 'far fa-cube'),
                'hidden' => (bool) ($block['hidden'] ?? false),
                'has_children' => $children !== [],
                'children' => $children,
            ];
        }

        return $nodes;
    }

    private function label(array $block, array $definition, string $path): string
    {
        $plain = $this->plainLabel($block);
        if ($plain !== '') {
            return $plain;
        }

        $fallback = (string) ($definition['label'] ?? $block['type']);

        return $fallback.' #'.(explode('.', $path)[0] + 1);
    }

    /**
     * Name of a single block when only that block is at hand (no document
     * path). Used where a child element is referenced by index — the menu's
     * per-item submenu picker — so both places read names identically.
     */
    public function labelOf(array $block): string
    {
        $plain = $this->plainLabel($block);
        if ($plain !== '') {
            return $plain;
        }

        $definition = $this->registry->get((string) ($block['type'] ?? '')) ?: [];

        return (string) ($definition['label'] ?? ($block['type'] ?? ''));
    }

    /** Custom label → the first settings value that reads like a title. */
    private function plainLabel(array $block): string
    {
        $custom = trim((string) ($block['label'] ?? ''));
        if ($custom !== '') {
            return $custom;
        }

        foreach (['title', 'heading', 'text', 'body', 'label'] as $key) {
            $value = trim(strip_tags((string) data_get($block, 'settings.'.$key, '')));
            if ($value !== '') {
                return Str::limit($value, 28);
            }
        }

        return '';
    }
}
