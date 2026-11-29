<?php

namespace Elearnac\PageBuilder\Support;

final class PageWidth
{
    public const DEFAULT = '1200px';

    public const DEFAULT_VALUE = 1200;

    public const DEFAULT_UNIT = 'px';

    public const UNITS = ['px', 'rem', 'vw', '%'];

    public const INVALID_MESSAGE = 'عرض سفارشی باید عددی در محدوده واحد انتخاب‌شده باشد (px: ۱ تا ۱۰۰۰۰، rem: ۱ تا ۲۰۰، vw و %: ۱ تا ۱۰۰).';

    private const RANGES = [
        'px' => [1, 10000],
        'rem' => [1, 200],
        'vw' => [1, 100],
        '%' => [1, 100],
    ];

    public static function isValid(mixed $value, mixed $unit = null): bool
    {
        return self::combine($value, $unit) !== null;
    }

    public static function normalize(mixed $value): ?string
    {
        $parts = self::parts($value);

        if ($parts === null) {
            return null;
        }

        return self::format($parts['value'], $parts['unit'] ?? self::DEFAULT_UNIT);
    }

    public static function combine(mixed $value, mixed $unit = null): ?string
    {
        $parts = self::parts($value);

        if ($parts === null) {
            return null;
        }

        $unit = self::resolveUnit($unit, $parts['unit']);

        if ($unit === null) {
            return null;
        }

        return self::format($parts['value'], $unit);
    }

    public static function parse(mixed $value, mixed $unit = null): ?array
    {
        $parts = self::parts($value);

        if ($parts === null) {
            return null;
        }

        $unit = self::resolveUnit($unit, $parts['unit']);

        if ($unit === null || ! self::withinRange($parts['value'], $unit)) {
            return null;
        }

        return [
            'value' => self::number($parts['value']),
            'unit' => $unit,
        ];
    }

    public static function css(mixed $value, mixed $unit = null, mixed $fallback = null): string
    {
        return self::combine($value, $unit)
            ?? self::normalize($fallback)
            ?? self::DEFAULT;
    }

    public static function limits(mixed $unit): array
    {
        return self::RANGES[self::validUnit($unit) ?? self::DEFAULT_UNIT];
    }

    /**
     * Device widths were copied from the page width by older builder previews.
     * When every device still carries the same width, those values are inherited
     * rather than real per-device choices and must not mask a page width change.
     */
    public static function inheritUniformDeviceWidths(array $settings): array
    {
        $devices = (array) ($settings['responsive'] ?? []);
        $widths = [];

        foreach ($devices as $device => $deviceSettings) {
            if (! is_array($deviceSettings)) {
                continue;
            }

            if (! array_key_exists('container_width', $deviceSettings)
                || $deviceSettings['container_width'] === null
                || $deviceSettings['container_width'] === '') {
                unset($settings['responsive'][$device]['container_unit']);
                continue;
            }

            $widths[$device] = self::parse(
                $deviceSettings['container_width'],
                $deviceSettings['container_unit'] ?? null
            );
        }

        $valid = array_filter($widths);
        $explicit = array_filter(
            $devices,
            static fn (mixed $deviceSettings): bool => is_array($deviceSettings) && ! empty($deviceSettings['container_override'])
        );

        if ($explicit !== [] || count($valid) < 2 || count(array_unique($valid, SORT_REGULAR)) !== 1) {
            return $settings;
        }

        foreach (array_keys($valid) as $device) {
            unset($settings['responsive'][$device]['container_width'], $settings['responsive'][$device]['container_unit']);
        }

        return $settings;
    }

    private static function parts(mixed $value): ?array
    {
        if (is_int($value) || is_float($value)) {
            return ['value' => (float) $value, 'unit' => null];
        }

        if (! is_string($value)) {
            return null;
        }

        $value = strtolower(preg_replace('/\s+/', '', trim($value)) ?? '');

        if ($value === '') {
            return null;
        }

        if (is_numeric($value)) {
            return ['value' => (float) $value, 'unit' => null];
        }

        if (! preg_match('/^(\d+(?:\.\d+)?)(px|rem|vw|%)$/', $value, $matches)) {
            return null;
        }

        return ['value' => (float) $matches[1], 'unit' => $matches[2]];
    }

    private static function resolveUnit(mixed $unit, ?string $embedded): ?string
    {
        if ($unit === null || $unit === '') {
            return $embedded ?? self::DEFAULT_UNIT;
        }

        return self::validUnit($unit);
    }

    private static function validUnit(mixed $unit): ?string
    {
        if (! is_string($unit)) {
            return null;
        }

        $unit = strtolower(trim($unit));

        return in_array($unit, self::UNITS, true) ? $unit : null;
    }

    private static function format(float $value, string $unit): ?string
    {
        if (! self::withinRange($value, $unit)) {
            return null;
        }

        $formatted = rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');

        return $formatted.$unit;
    }

    private static function withinRange(float $value, string $unit): bool
    {
        [$min, $max] = self::limits($unit);

        return $value >= $min && $value <= $max;
    }

    private static function number(float $value): int|float
    {
        return floor($value) === $value ? (int) $value : round($value, 2);
    }
}
