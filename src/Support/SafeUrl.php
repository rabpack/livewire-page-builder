<?php

namespace Elearnac\PageBuilder\Support;

/**
 * The one place a URL typed by an admin becomes a URL the page will navigate
 * to. Anything that is not on the allow-list — `javascript:`, `data:`, a
 * missing scheme, a stray quote — collapses to `#`, so a link field can never
 * become a script injection.
 *
 * Used by the menu items and by the social links element; both need the exact
 * same guarantee, so it lives here once instead of twice.
 */
final class SafeUrl
{
    /** Only these schemes may ever be followed. */
    private const ALLOWED_PREFIXES = ['/', '#', 'http://', 'https://', 'mailto:', 'tel:'];

    public static function sanitize(string $url): string
    {
        $url = trim($url);
        if ($url === '') {
            return '#';
        }

        $lower = strtolower($url);
        foreach (self::ALLOWED_PREFIXES as $prefix) {
            if (str_starts_with($lower, $prefix)) {
                return $url;
            }
        }

        return '#';
    }
}
