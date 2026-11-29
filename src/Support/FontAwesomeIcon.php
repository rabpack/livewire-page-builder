<?php

namespace Elearnac\PageBuilder\Support;

final class FontAwesomeIcon
{
    public const DEFAULT = 'far fa-star';

    private const STYLE_CLASSES = ['fa', 'fas', 'far', 'fal', 'fad', 'fab'];

    private const TOKEN_PATTERN = '/^(?:fa[srbld]?|fa-[a-z0-9-]+)$/i';

    /**
     * Keep only a real Font Awesome style + icon token pair. Anything that
     * could escape the class attribute falls back to the neutral default.
     */
    public static function normalize(mixed $value): string
    {
        $tokens = preg_split('/\s+/', trim((string) $value)) ?: [];
        $style = null;
        $icon = null;
        $extras = [];

        foreach ($tokens as $token) {
            $token = strtolower($token);

            if ($token === '' || ! preg_match(self::TOKEN_PATTERN, $token)) {
                return self::DEFAULT;
            }

            if (in_array($token, self::STYLE_CLASSES, true) && $style === null) {
                $style = $token;
                continue;
            }

            if (str_starts_with($token, 'fa-')) {
                if ($icon === null) {
                    $icon = $token;
                } else {
                    $extras[] = $token;
                }
            }
        }

        if ($icon === null) {
            return self::DEFAULT;
        }

        return trim(($style ?? 'fas').' '.$icon.' '.implode(' ', $extras));
    }
}
