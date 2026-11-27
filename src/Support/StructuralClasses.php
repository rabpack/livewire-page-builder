<?php

namespace Elearnac\PageBuilder\Support;

use Elearnac\PageBuilder\Services\ResponsiveSettings;

/**
 * Single source for the structural classes of the row/column layout elements.
 *
 * Mobile-first pipeline: mobile is the base declaration, tablet = md,
 * desktop = xl, wide = 2xl. Unset devices fall back sensibly — a row
 * inherits its desktop track count (a track system is harmless on smaller
 * screens) while a column falls back to a full-width span (12) so content
 * stacks on phones unless the user says otherwise. Every class is produced
 * by TailwindCatalog so the matching CSS is emitted with the document.
 */
final class StructuralClasses
{
    /** Builder device => Tailwind breakpoint prefix ('' = base declaration). */
    private const DEVICE_BREAKPOINTS = [
        'mobile' => '',
        'tablet' => 'md',
        'desktop' => 'xl',
        'wide' => '2xl',
    ];

    /** Structural widget => setting key => Tailwind property. */
    private const STRUCTURE = [
        'row' => 'grid_columns',
        'column' => 'grid_col_span',
    ];

    /** Second structural axis: a column may also span grid rows. */
    private const ROW_STRUCTURE = [
        'column' => ['key' => 'row_span', 'property' => 'grid_row_span'],
    ];

    /** Row devices inherit the desktop value; columns fall back to full width. */
    private const INHERIT_DESKTOP = ['row' => ['mobile', 'tablet'], 'column' => ['wide']];

    /**
     * @return list<array{property: string, breakpoint: string, dark: bool, value: string, unit: string}>
     */
    public static function declarations(string $type, array $settings): array
    {
        $property = self::STRUCTURE[$type] ?? null;
        if ($property === null) {
            return [];
        }

        $key = $type === 'row' ? 'columns' : 'span';
        $declarations = self::axis($type, $key, $property, $settings, 12);

        if ($type === 'row') {
            // grid-columns utilities set tracks only; the row itself must be a grid.
            array_unshift($declarations, ['property' => 'display', 'breakpoint' => '', 'dark' => false, 'value' => 'grid', 'unit' => '']);
        } else {
            // A column may also span several grid rows (Tailwind row-span-*).
            $declarations = array_merge($declarations, self::axis($type, 'row_span', 'grid_row_span', $settings, 1));
            // …and split its own children into N side-by-side drop slots.
            $declarations = array_merge($declarations, self::slots($settings));
        }

        return $declarations;
    }

    /**
     * A column can act as a multi-slot drop area: `slots` turns its children
     * into side-by-side grid items (grid + grid-cols-N per device). A slot
     * count of 1 is the default block flow and emits nothing.
     */
    private static function slots(array $settings): array
    {
        $overrides = is_array($settings['responsive'] ?? null) ? $settings['responsive'] : [];
        $read = fn (string $device): ?int => self::digit($overrides[$device]['slots'] ?? '');
        $desktop = $read('desktop') ?? self::digit($settings['slots'] ?? '');

        $values = [];
        foreach (array_keys(self::DEVICE_BREAKPOINTS) as $device) {
            $value = $read($device) ?? ($device === 'desktop' ? $desktop : null);
            if ($value === null && in_array($device, self::INHERIT_DESKTOP['column'], true)) {
                $value = $desktop;
            }
            $values[$device] = $value ?? 1;
        }

        $declarations = [];
        $previous = null;
        $gridEmitted = false;
        foreach (self::DEVICE_BREAKPOINTS as $device => $breakpoint) {
            $value = $values[$device];

            // A base of 1 is plain block flow; identical neighbours emit nothing.
            if (($previous === null && $value === 1) || $value === $previous) {
                $previous = $value;
                continue;
            }

            $declarations[] = ['property' => 'grid_columns', 'breakpoint' => $breakpoint, 'dark' => false, 'value' => (string) $value, 'unit' => ''];
            if (! $gridEmitted && $value > 1) {
                $declarations[] = ['property' => 'display', 'breakpoint' => $breakpoint, 'dark' => false, 'value' => 'grid', 'unit' => ''];
                $gridEmitted = true;
            }
            $previous = $value;
        }

        return $declarations;
    }

    /**
     * Declarations along one device axis with mobile-first emission (a device
     * value equal to its neighbour emits nothing). $fallback is used when a
     * device — including the desktop base — is unset.
     */
    private static function axis(string $type, string $key, string $property, array $settings, int $fallback): array
    {
        $overrides = is_array($settings['responsive'] ?? null) ? $settings['responsive'] : [];
        $read = fn (string $device): ?int => self::digit($overrides[$device][$key] ?? '');
        $desktop = $read('desktop') ?? self::digit($settings[$key] ?? '');

        $values = [];
        foreach (array_keys(self::DEVICE_BREAKPOINTS) as $device) {
            $value = $read($device) ?? (($device === 'desktop' || $device === 'wide') ? $desktop : null);
            if ($value === null && in_array($device, self::INHERIT_DESKTOP[$type], true)) {
                $value = $desktop;
            }
            $values[$device] = $value ?? $fallback;
        }

        $declarations = [];
        $previous = null;
        foreach (self::DEVICE_BREAKPOINTS as $device => $breakpoint) {
            // Mobile-first overrides: emit only when the value changes, and
            // never emit the CSS default itself (row-span-1 is redundant).
            $value = ($fallback === 1 && $values[$device] === 1) ? null : $values[$device];
            if ($value !== null && $previous !== $value) {
                $declarations[] = [
                    'property' => $property,
                    'breakpoint' => $breakpoint,
                    'dark' => false,
                    'value' => (string) $value,
                    'unit' => '',
                ];
            }
            $previous = $values[$device];
        }

        return $declarations;
    }

    /** Space-joined Tailwind classes for the structural widget. */
    public static function classes(string $type, array $settings): string
    {
        $catalog = app(TailwindCatalog::class);
        $classes = [];

        foreach (self::declarations($type, $settings) as $declaration) {
            $built = $catalog->build($declaration);
            if ($built !== null) {
                $classes[] = $built['class'];
            }
        }

        return implode(' ', array_filter($classes));
    }

    /**
     * Classes a block's WRAPPER must carry to be a proper grid item of its
     * parent row: only the span axes. The grid container classes (display +
     * track count) belong to the row's own root — the wrapper has exactly one
     * child, so a full grid there would squeeze it into a single track.
     */
    public static function itemClasses(string $type, array $settings): string
    {
        $catalog = app(TailwindCatalog::class);
        $classes = [];

        foreach (self::declarations($type, $settings) as $declaration) {
            if (! in_array($declaration['property'], ['grid_col_span', 'grid_row_span'], true)) {
                continue;
            }
            $built = $catalog->build($declaration);
            if ($built !== null) {
                $classes[] = $built['class'];
            }
        }

        return implode(' ', array_filter($classes));
    }

    /** A valid 1–12 integer, or null when the field is empty/invalid. */
    private static function digit(mixed $value): ?int
    {
        $value = trim((string) $value);

        return ctype_digit($value) && (int) $value >= 1 && (int) $value <= 12 ? (int) $value : null;
    }
}
