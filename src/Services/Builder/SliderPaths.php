<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Services\Builder;

use Elearnac\PageBuilder\Services\DocumentTree;
use Elearnac\PageBuilder\Support\SliderTypes;

/**
 * Resolves which dynamic-slider root owns a card-builder path and validates
 * the allowed card element tree.
 */
final class SliderPaths
{
    public function __construct(private readonly DocumentTree $tree)
    {
    }

    public function sliderRootForCardPath(EditorState $state, string $path): ?string
    {
        $marker = '.settings.card';
        $position = strpos($path, $marker);
        if ($position === false) {
            return null;
        }

        $root = substr($path, 0, $position);

        return SliderTypes::isSlider($this->tree->value($state->document, $root.'.type')) ? $root : null;
    }

    public function isValidSliderCardTree(array $blocks): bool
    {
        $allowed = ['container', 'heading', 'text', 'image', 'button', 'icon', 'divider', 'spacer'];

        foreach ($blocks as $block) {
            if (! is_array($block) || ! in_array($block['type'] ?? null, $allowed, true)) {
                return false;
            }

            $children = $block['children'] ?? [];
            if (! is_array($children) || ($block['type'] !== 'container' && $children !== [])) {
                return false;
            }

            if (! $this->isValidSliderCardTree($children)) {
                return false;
            }
        }

        return true;
    }
}
