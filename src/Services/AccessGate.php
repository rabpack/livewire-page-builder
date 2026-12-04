<?php

namespace Elearnac\PageBuilder\Services;

/**
 * Decides what a logged-out visitor may see and enforces the decision on the
 * DOCUMENT itself, before any component is mounted.
 *
 * A `login-gate` block protects everything inside it:
 *  - hide mode (default): its children are removed from the document, so the
 *    protected content never reaches the DOM, any wire:snapshot or the HTML
 *    source — inspect has nothing to find.
 *  - blur mode: the children stay (the blur needs the real markup) and the
 *    view locks them down; the filter still walks the tree so a hide-mode gate
 *    nested anywhere inside is stripped as well.
 */
class AccessGate
{
    public const TYPE = 'login-gate';

    public const MODE_HIDE = 'hide';

    public const MODE_BLUR = 'blur';

    /** True when the current visitor is authenticated. */
    public function passes(): bool
    {
        return auth()->check();
    }

    /**
     * The mode of a gate block; anything unknown falls back to the safe one.
     */
    public function mode(array $settings): string
    {
        return ($settings['mode'] ?? null) === self::MODE_BLUR ? self::MODE_BLUR : self::MODE_HIDE;
    }

    /**
     * Strip protected content from a whole document tree (recursive).
     * Authenticated visitors get the untouched document.
     */
    public function filter(array $blocks): array
    {
        if ($this->passes()) {
            return $blocks;
        }

        foreach ($blocks as $index => $block) {
            if (! is_array($block)) {
                continue;
            }

            if (isset($block['children']) && is_array($block['children'])) {
                $blocks[$index]['children'] = $this->filter($block['children']);
            }

            // The slider card template holds nested blocks too — the same
            // sub-tree DocumentTree::prune already walks.
            if (isset($block['settings']['card']) && is_array($block['settings']['card'])) {
                $blocks[$index]['settings']['card'] = $this->filter($block['settings']['card']);
            }

            if (($block['type'] ?? null) === self::TYPE
                && $this->mode((array) ($block['settings'] ?? [])) === self::MODE_HIDE) {
                $blocks[$index]['children'] = [];
            }
        }

        return $blocks;
    }
}
