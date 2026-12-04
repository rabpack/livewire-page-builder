<?php

namespace Elearnac\PageBuilder\Support;

/**
 * The two identity attributes every element of every page can carry: its HTML
 * id and its extra classes.
 *
 * Both are read from the block settings and sanitized here, once, so every
 * wrapper (published page and builder preview alike) renders the same safe
 * markup. Blade escapes the values again on output.
 */
final class ElementAttributes
{
    public const ID_KEY = 'html_id';

    public const CLASS_KEY = 'custom_class';

    /**
     * A single, selector-safe token: whitespace would break both the anchor
     * target and the [id="…"] query the slider arrows bind through. The same
     * normalization is applied to the id an arrow points at, so an id pasted
     * with a stray space still connects.
     */
    public static function normalizeId(string $value): string
    {
        $raw = trim($value);

        if ($raw === '') {
            return '';
        }

        return preg_replace('/[^\p{L}\p{N}_.:-]/u', '', $raw) ?? '';
    }

    public static function id(array $settings): string
    {
        return self::normalizeId((string) ($settings[self::ID_KEY] ?? ''));
    }

    /**
     * Space separated class tokens; anything that is not a class name is
     * dropped so a stray quote can never escape the class attribute.
     */
    public static function classes(array $settings): string
    {
        $raw = trim((string) ($settings[self::CLASS_KEY] ?? ''));

        if ($raw === '') {
            return '';
        }

        $tokens = preg_split('/\s+/u', $raw, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $valid = array_filter($tokens, static fn (string $token): bool => preg_match('~^[\p{L}\p{N}_\-.:/[\]#%()]+$~u', $token) === 1);

        return implode(' ', array_unique(array_values($valid)));
    }

    /**
     * @return array{id: string, class: string}
     */
    public static function of(array $settings): array
    {
        return ['id' => self::id($settings), 'class' => self::classes($settings)];
    }
}
