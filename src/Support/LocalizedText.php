<?php

namespace Elearnac\PageBuilder\Support;

/**
 * Reads one package translation for the application's current locale and falls
 * back to the value shipped in config when that locale has no entry.
 *
 * Why `hasForLocale` (a lookup WITHOUT the fallback chain): Laravel would
 * otherwise fall back to `en`, and a Persian app would suddenly show English
 * element names. The rule is deliberately one-directional — config is the
 * default (Persian), resources/lang/<locale>/*.php overrides it per language.
 */
final class LocalizedText
{
    public static function get(string $key, string $fallback, array $replace = []): string
    {
        $locale = app()->getLocale();

        /** @var \Illuminate\Translation\Translator $translator */
        $translator = app('translator');

        if ($translator->hasForLocale($key, $locale)) {
            $line = $translator->get($key, $replace, $locale);

            return is_string($line) ? $line : $fallback;
        }

        foreach ($replace as $name => $value) {
            $fallback = str_replace(':'.$name, (string) $value, $fallback);
        }

        return $fallback;
    }
}
