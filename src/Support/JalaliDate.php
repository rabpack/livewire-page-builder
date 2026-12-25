<?php

namespace Elearnac\PageBuilder\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Throwable;

/**
 * One place that turns a builder date field into a moment: an ISO stamp is
 * Gregorian and parsed directly, anything else is the Jalali «YYYY/MM/DD
 * HH:mm» the date picker writes.
 *
 * Used by the promo phases (special slider) and by the standalone countdown,
 * so the two can never disagree about what a date field means.
 */
final class JalaliDate
{
    /**
     * Format a stored date for display. Uses Verta (Jalali) when it is
     * installed, otherwise falls back to the Gregorian format so the package
     * never crashes without the optional dependency.
     */
    public static function format(mixed $value, string $format = 'Y/m/d H:i'): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        $date = self::parse($value);

        if (! $date) {
            return (string) $value;
        }

        try {
            if (class_exists(\Verta::class)) {
                return (string) \Verta::instance($date)->format($format);
            }
        } catch (Throwable) {
            // fall through to Gregorian
        }

        return $date->format(str_replace(['Y/m/d', 'Y/m/d H:i'], ['Y-m-d', 'Y-m-d H:i'], $format));
    }

    public static function parse(mixed $value): ?CarbonInterface
    {
        $text = trim((string) $value);

        if ($text === '') {
            return null;
        }

        try {
            if (preg_match('/^\d{4}-\d{2}-\d{2}/', $text) === 1) {
                return Carbon::parse($text);
            }

            if (class_exists(\Verta::class)) {
                return \Verta::parse($text)->toCarbon();
            }

            return Carbon::parse($text);
        } catch (Throwable) {
            return null;
        }
    }
}
