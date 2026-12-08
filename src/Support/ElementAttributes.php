<?php

namespace Elearnac\PageBuilder\Support;

/**
 * The attributes every element of every page can carry on its wrapper: its
 * HTML id, its extra classes and its no-code interaction rules.
 *
 * They are read from the block settings and sanitized here, once, so every
 * wrapper (published page and builder preview alike) renders the same safe
 * markup. Blade escapes the values again on output.
 */
final class ElementAttributes
{
    public const ID_KEY = 'html_id';

    public const CLASS_KEY = 'custom_class';

    public const INTERACTIONS_KEY = 'interactions';

    /**
     * The category token a filter-tabs element matches on. It is the same
     * selector-safe normalization as the id, because the tab reads it back
     * through `[data-pb-category="…"]`.
     *
     * The setting key is deliberately NOT `category`: several elements (cards
     * for one) already own a `category` field that means something else — the
     * data-source category they load from.
     */
    public const CATEGORY_KEY = 'filter_category';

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

    public static function category(array $settings): string
    {
        return self::normalizeId((string) ($settings[self::CATEGORY_KEY] ?? ''));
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

    /**
     * The interaction rules as one JSON payload for the runtime, or '' when the
     * element has none. Only the four whitelisted keys survive as plain
     * strings, so a hand-edited document can never smuggle markup into the
     * attribute (Blade escapes it again on output anyway).
     */
    public static function interactions(array $settings): string
    {
        $rules = $settings[self::INTERACTIONS_KEY] ?? [];

        if (! is_array($rules)) {
            return '';
        }

        $clean = [];
        foreach ($rules as $rule) {
            if (! is_array($rule)) {
                continue;
            }

            $trigger = trim((string) ($rule['trigger'] ?? ''));
            $action = trim((string) ($rule['action'] ?? ''));

            if ($trigger === '' || $action === '') {
                continue;
            }

            $clean[] = [
                'trigger' => $trigger,
                'action' => $action,
                'target' => trim((string) ($rule['target'] ?? '')),
                'class' => trim((string) ($rule['class'] ?? '')),
            ];
        }

        if ($clean === []) {
            return '';
        }

        return json_encode($clean, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '';
    }

    /**
     * The wrapper attributes as one ready-to-echo string (id + interaction
     * rules), already HTML-escaped — the values themselves are sanitized
     * above, `e()` only turns the quotes into entities. One helper instead of
     * two `@if` blocks because Blade skips an `@if` that directly follows an
     * `@endif` (`\B@` never matches there), which would leak the directive.
     *
     * @return string '' or ' id="…" data-pb-interactions="…"'
     */
    public static function attributes(array $settings): string
    {
        $identity = self::of($settings);
        $interactions = self::interactions($settings);
        $category = self::category($settings);

        $html = $identity['id'] !== '' ? ' id="'.e($identity['id']).'"' : '';

        if ($category !== '') {
            $html .= ' data-pb-category="'.e($category).'"';
        }

        if ($interactions !== '') {
            $html .= ' data-pb-interactions="'.e($interactions).'"';
        }

        return $html;
    }
}
