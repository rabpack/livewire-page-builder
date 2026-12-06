<?php

namespace Elearnac\PageBuilder\Support;

/**
 * The one place that knows what the «امتیاز ستاره‌ای» element can render.
 *
 * The sidebar builds its dropdowns from these constants and the view runs
 * every stored value back through the matching `safe…()` method, so a value
 * written by an older version of the element (or by hand) can never inject a
 * class that is not on this list.
 */
final class RatingPresets
{
    /** Only glyphs that exist in BOTH the regular and the solid FA font. */
    public const SHAPES = [
        'star' => 'ستاره',
        'heart' => 'قلب',
        'circle' => 'دایره',
        'diamond' => 'لوزی',
        'gem' => 'جواهر',
        'crown' => 'تاج',
        'bolt' => 'صاعقه',
        'flame' => 'شعله',
        'moon' => 'ماه',
        'leaf' => 'برگ',
        'trophy' => 'جام',
        'medal' => 'مدال',
        'award' => 'نشان',
        'thumbs-up' => 'پسند',
        'check-circle' => 'تیک در دایره',
        'sun' => 'خورشید',
        'fire' => 'آتش',
        'smile' => 'لبخند',
    ];

    /** How one state (filled or empty) of a glyph is drawn. */
    public const STATES = [
        'solid' => 'توپر',
        'outline' => 'خطی (توخالی)',
        'hidden' => 'پنهان',
    ];

    /** Star size + gap per preset; a manual override wins over these. */
    public const SIZES = [
        'xs' => ['star' => 12, 'gap' => 2],
        'sm' => ['star' => 15, 'gap' => 3],
        'md' => ['star' => 19, 'gap' => 4],
        'lg' => ['star' => 24, 'gap' => 6],
        'xl' => ['star' => 32, 'gap' => 8],
    ];

    public const DEFAULT_SHAPE = 'star';
    public const DEFAULT_STATE = 'solid';
    public const EMPTY_STATE = 'outline';
    public const DEFAULT_SIZE = 'md';

    public static function shape(mixed $value): string
    {
        $value = strtolower(trim((string) $value));

        return array_key_exists($value, self::SHAPES) ? $value : self::DEFAULT_SHAPE;
    }

    public static function state(mixed $value, string $fallback): string
    {
        $value = strtolower(trim((string) $value));

        return array_key_exists($value, self::STATES) ? $value : $fallback;
    }

    public static function size(mixed $value): string
    {
        $value = strtolower(trim((string) $value));

        return array_key_exists($value, self::SIZES) ? $value : self::DEFAULT_SIZE;
    }

    /**
     * The Font Awesome class pair for a glyph in one state: `solid` draws the
     * filled glyph, everything else the outlined one.
     */
    public static function iconClass(string $shape, string $state): string
    {
        return ($state === 'solid' ? 'fas' : 'far').' fa-'.$shape;
    }
}
