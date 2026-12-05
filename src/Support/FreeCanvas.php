<?php

namespace Elearnac\PageBuilder\Support;

/**
 * Geometry of the free canvas ("بوم آزاد").
 *
 * A canvas has no content of its own: it is a styled board whose children are
 * placed absolutely. Every child stores its own point in its settings
 * (canvas_unit / canvas_x / canvas_y / canvas_w / canvas_h / canvas_z), so a
 * block can be moved and resized anywhere without touching its siblings, and a
 * child written before the canvas existed simply sits at the top-start corner.
 *
 * Coordinates are logical: `canvas_x` is the distance from the inline-start
 * edge (the right edge in Persian/RTL pages) and `canvas_y` from the top.
 * `canvas_w` / `canvas_h` are the child's own box; 0 keeps that axis auto.
 */
final class FreeCanvas
{
    public const DEFAULT_UNIT = '%';

    /** @var array<string, mixed> */
    public const DEFAULTS = [
        'canvas_unit' => self::DEFAULT_UNIT,
        'canvas_x' => 0,
        'canvas_y' => 0,
        'canvas_w' => 0,
        'canvas_h' => 0,
        'canvas_z' => 0,
    ];

    private const LIMIT = 5000.0;
    private const Z_LIMIT = 60;

    public static function unit(array $settings): string
    {
        return ($settings['canvas_unit'] ?? self::DEFAULT_UNIT) === 'px' ? 'px' : '%';
    }

    /**
     * @return array{unit: string, x: float, y: float, width: float, height: float, z: int}
     */
    public static function position(array $settings): array
    {
        return [
            'unit' => self::unit($settings),
            'x' => self::number($settings['canvas_x'] ?? 0, -self::LIMIT, self::LIMIT),
            'y' => self::number($settings['canvas_y'] ?? 0, -self::LIMIT, self::LIMIT),
            'width' => self::number($settings['canvas_w'] ?? 0, 0, self::LIMIT),
            'height' => self::number($settings['canvas_h'] ?? 0, 0, self::LIMIT),
            'z' => (int) round(self::number($settings['canvas_z'] ?? 0, -self::Z_LIMIT, 200)),
        ];
    }

    /** CSS that places one canvas child at its stored point. */
    public static function style(array $settings): string
    {
        $position = self::position($settings);
        $unit = $position['unit'];
        $width = $position['width'] > 0 ? self::format($position['width']).$unit : 'auto';
        $height = $position['height'] > 0 ? self::format($position['height']).$unit : 'auto';

        return 'position:absolute;'
            .'inset-inline-start:'.self::format($position['x']).$unit.';'
            .'top:'.self::format($position['y']).$unit.';'
            .'width:'.$width.';'
            .'height:'.$height.';'
            .'z-index:'.$position['z'].';';
    }

    /**
     * Normalise the box a resize gesture reports.
     *
     * @return array{width: float, height: float}
     */
    public static function fromResize(mixed $width, mixed $height): array
    {
        return [
            'width' => round(self::number($width, 0, self::LIMIT), 2),
            'height' => round(self::number($height, 0, self::LIMIT), 2),
        ];
    }

    /**
     * Normalise the point reported by a drop on a canvas board.
     *
     * @return array{unit: string, x: float, y: float}
     */
    public static function fromDrop(mixed $unit, mixed $x, mixed $y): array
    {
        return [
            'unit' => (string) $unit === 'px' ? 'px' : '%',
            'x' => round(self::number($x, -self::LIMIT, self::LIMIT), 2),
            'y' => round(self::number($y, -self::LIMIT, self::LIMIT), 2),
        ];
    }

    private static function number(mixed $value, float $min, float $max): float
    {
        if (! is_numeric($value)) {
            return 0.0;
        }

        return max($min, min($max, (float) $value));
    }

    private static function format(float $value): string
    {
        $formatted = rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');

        return $formatted === '' || $formatted === '-0' ? '0' : $formatted;
    }
}
