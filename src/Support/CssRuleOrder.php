<?php

namespace Elearnac\PageBuilder\Support;

/**
 * Orders the compiled CSS of a whole document.
 *
 * Every generated rule shares the `.pb-page-body` scope, so source order alone
 * decides which declaration wins. Emitting block by block (document order)
 * therefore let a later block's base declaration cancel an earlier block's
 * responsive override — a column set to `xl:col-span-6` fell back to
 * `col-span-12` the moment any following block spanned the full row.
 *
 * The fix mirrors Tailwind's own mobile-first contract: base declarations
 * first, then media-scoped rules from the narrowest query to the widest, with
 * the duplicates of the per-block pass dropped along the way.
 */
final class CssRuleOrder
{
    /**
     * @param  list<array{media: int|float|string|null, css: string}>  $rules
     */
    public static function apply(array $rules): string
    {
        usort($rules, fn (array $a, array $b): int => self::key($a['media']) <=> self::key($b['media']));

        $unique = [];
        foreach ($rules as $rule) {
            $unique[$rule['css']] = true;
        }

        return implode('', array_keys($unique));
    }

    /** A declaration without a query sorts before every media-scoped rule. */
    private static function key(mixed $media): float
    {
        return $media === null ? -INF : (float) $media;
    }
}
