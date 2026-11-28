<?php

namespace Elearnac\PageBuilder\Support;

final class PageWidth
{
    public const DEFAULT = '1200px';

    public const INVALID_MESSAGE = 'عرض سفارشی باید عددی با واحد px، rem، vw یا % و در محدوده مجاز باشد (px: ۱ تا ۱۰۰۰۰، rem: ۱ تا ۲۰۰، vw و %: ۱ تا ۱۰۰)؛ مثلاً 1200px یا 80vw.';

    public static function isValid(mixed $value): bool
    {
        return self::normalize($value) !== null;
    }

    public static function normalize(mixed $value): ?string
    {
        if (is_int($value) || is_float($value)) {
            return self::format((float) $value, 'px');
        }

        if (! is_string($value)) {
            return null;
        }

        $value = strtolower(preg_replace('/\s+/', '', trim($value)) ?? '');

        if ($value === '') {
            return null;
        }

        if (is_numeric($value)) {
            return self::format((float) $value, 'px');
        }

        if (! preg_match('/^(\d+(?:\.\d+)?)(px|rem|vw|%)$/', $value, $matches)) {
            return null;
        }

        return self::format((float) $matches[1], $matches[2]);
    }

    public static function css(mixed $value, mixed $fallback = null): string
    {
        return self::normalize($value)
            ?? self::normalize($fallback)
            ?? self::DEFAULT;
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
        return match ($unit) {
            'px' => $value >= 1 && $value <= 10000,
            'rem' => $value >= 1 && $value <= 200,
            'vw', '%' => $value >= 1 && $value <= 100,
            default => false,
        };
    }
}
