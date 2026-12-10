<?php

namespace Elearnac\PageBuilder\Support;

use Elearnac\PageBuilder\Services\MediaResolver;

/**
 * THE single point that knows every Tailwind class the builder can produce.
 *
 * Elements never write a utility class by hand: they store a list of style
 * declarations and ask this class for (a) the class names to put on their tag
 * and (b) the matching CSS, because Tailwind's JIT build cannot see classes
 * that only exist at runtime.
 *
 * Declaration shape:
 *   ['property' => 'width', 'breakpoint' => 'md', 'dark' => true,
 *    'value' => '1200', 'unit' => 'px']   →  class "md:dark:w-[1200px]"
 */
final class TailwindCatalog
{
    /** Generated utilities must never leak into the site header or footer. */
    private const CSS_SCOPE = '.pb-page-body';

    /** CSS properties composed out of several utility classes. */
    private const COMPOSED = ['translate_x', 'translate_y', 'scale', 'scale_x', 'scale_y', 'skew_x', 'skew_y'];

    private const FILTER_FNS = [
        'filter_blur' => ['blur', '--pb-f-blur', '0px'],
        'filter_brightness' => ['brightness', '--pb-f-brightness', '100%'],
        'filter_contrast' => ['contrast', '--pb-f-contrast', '100%'],
        'filter_grayscale' => ['grayscale', '--pb-f-grayscale', '0%'],
        'filter_saturate' => ['saturate', '--pb-f-saturate', '100%'],
        'filter_hue' => ['hue-rotate', '--pb-f-hue', '0deg'],
    ];

    private const FILTER_EXPRESSION = 'filter:blur(var(--pb-f-blur,0px)) brightness(var(--pb-f-brightness,100%)) '
        .'contrast(var(--pb-f-contrast,100%)) grayscale(var(--pb-f-grayscale,0%)) '
        .'saturate(var(--pb-f-saturate,100%)) hue-rotate(var(--pb-f-hue,0deg))';

    private const SCALE_EXPRESSION = 'scale:calc(var(--pb-s,1) * var(--pb-sx,1)) calc(var(--pb-s,1) * var(--pb-sy,1))';

    private const SKEW_EXPRESSION = 'transform:skewX(var(--pb-skx,0deg)) skewY(var(--pb-sky,0deg))';

    public function __construct(private MediaResolver $media)
    {
    }

    // ── Catalog introspection (used by the editor UI) ──────────────────────

    public function breakpoints(): array
    {
        return TailwindTables::BREAKPOINTS;
    }

    public function units(): array
    {
        return TailwindTables::UNITS;
    }

    public function properties(): array
    {
        return TailwindTables::PROPERTIES;
    }

    public function property(string $key): ?array
    {
        return TailwindTables::PROPERTIES[$key] ?? null;
    }

    /** Distinct Persian group names, in catalog order. */
    public function groups(): array
    {
        $groups = [];
        foreach (TailwindTables::PROPERTIES as $definition) {
            $groups[$definition['group']] = true;
        }

        return array_keys($groups);
    }

    public function scale(string $name): array
    {
        // The union operator (not array_merge) keeps numeric string keys such
        // as "3" or "50" intact — array_merge would renumber them and silently
        // shift every value.
        return match ($name) {
            'spacing' => TailwindTables::SPACING,
            'radius' => TailwindTables::SCALES['radius'] + TailwindTables::SPACING,
            'line_height' => TailwindTables::SCALES['line_height'] + TailwindTables::SPACING,
            default => TailwindTables::SCALES[$name] ?? [],
        };
    }

    /**
     * Preset values offered for one property, grouped for the editor select.
     *
     * @return array<int, array{value: string, label: string, group: string}>
     */
    public function options(string $key): array
    {
        $definition = $this->property($key);

        if ($definition === null) {
            return [];
        }

        if ($definition['kind'] === 'keyword') {
            return array_map(
                fn (string $value) => ['value' => $value, 'label' => TailwindPersian::keyword($key, $value, $value), 'group' => ''],
                TailwindTables::KEYWORDS[$key] ?? []
            );
        }

        if ($definition['kind'] === 'color') {
            return $this->paletteOptions();
        }

        $scale = ($definition['extra'] ?? []) + $this->scale($definition['scale'] ?? '');

        return array_map(
            fn (string $value) => ['value' => $value, 'label' => TailwindPersian::token($value, $value), 'group' => ''],
            array_keys($scale)
        );
    }

    /** Flat "family-shade" colour list plus the colour keywords. */
    public function paletteOptions(): array
    {
        $options = [];

        foreach (TailwindTables::PALETTE_NAMES as $name) {
            $options[] = ['value' => $name, 'label' => TailwindPersian::family($name), 'group' => 'عمومی'];
        }

        foreach (TailwindTables::PALETTE_FAMILIES as $family => $shades) {
            foreach ($shades as $shade => $hex) {
                $token = $family.'-'.$shade;
                $options[] = ['value' => $token, 'label' => TailwindPersian::family($family).' '.$shade, 'group' => TailwindPersian::family($family)];
            }
        }

        return $options;
    }

    public function palette(): array
    {
        $palette = [];

        foreach (TailwindTables::PALETTE_FAMILIES as $family => $shades) {
            foreach ($shades as $shade => $hex) {
                $palette[$family.'-'.$shade] = $hex;
            }
        }

        foreach (TailwindTables::PALETTE_NAMES as $name) {
            $palette[$name] = match ($name) {
                'black' => '#000000',
                'white' => '#ffffff',
                default => $name,
            };
        }

        return $palette;
    }

    // ── Building ───────────────────────────────────────────────────────────

    /**
     * @return array{class: string, css: string, media: ?int, dark: bool}|null
     */
    public function build(array $declaration): ?array
    {
        $key = (string) ($declaration['property'] ?? '');
        $definition = $this->property($key);

        if ($definition === null) {
            return null;
        }

        $value = trim((string) ($declaration['value'] ?? ''));
        if ($value === '') {
            return null;
        }

        $unit = trim((string) ($declaration['unit'] ?? ''));
        if ($unit !== '' && ! str_ends_with($value, $unit)) {
            $value .= $unit;
        }

        $resolved = $this->resolve($key, $definition, $value);

        if ($resolved === null) {
            return null;
        }

        $breakpoint = (string) ($declaration['breakpoint'] ?? '');

        return [
            'class' => $this->variantPrefix($breakpoint, ! empty($declaration['dark'])).$resolved['class'],
            'css' => $this->declaration($key, $definition['css'], $resolved['css']),
            'media' => TailwindTables::BREAKPOINTS[$breakpoint] ?? null,
            'dark' => ! empty($declaration['dark']),
        ];
    }

    /** All class names of one block's settings, ready for the tag. */
    public function classes(array $settings): string
    {
        $classes = [];

        foreach ((array) ($settings['styles'] ?? []) as $declaration) {
            $built = $this->build((array) $declaration);
            if ($built !== null) {
                $classes[] = $built['class'];
            }
        }

        $background = $this->backgroundImage($settings);
        if ($background !== null) {
            $classes[] = $background['class'];
        }

        return implode(' ', array_unique($classes));
    }

    /**
     * CSS for a whole document (every block, including nested children).
     */
    public function documentCss(array $blocks): string
    {
        $rules = [];

        foreach ($this->flatten($blocks) as $entry) {
            $settings = $entry['settings'];

            foreach ((array) ($settings['styles'] ?? []) as $declaration) {
                $built = $this->build((array) $declaration);
                if ($built !== null) {
                    $rules[] = ['media' => $built['media'], 'css' => $this->rule($built)];
                }
            }

            foreach (StructuralClasses::declarations($entry['type'], $settings) as $declaration) {
                $built = $this->build($declaration);
                if ($built !== null) {
                    $rules[] = ['media' => $built['media'], 'css' => $this->rule($built)];
                }
            }

            $background = $this->backgroundImage($settings);
            if ($background !== null) {
                $rules[] = ['media' => $background['media'] ?? null, 'css' => $this->rule($background)];
            }
        }

        return CssRuleOrder::apply($rules);
    }

    // ── Internals ──────────────────────────────────────────────────────────

    /**
     * @return array{class: string, css: string}|null
     */
    private function resolve(string $key, array $definition, string $value): ?array
    {
        $scale = $definition['kind'] === 'scale'
            ? ($definition['extra'] ?? []) + $this->scale($definition['scale'] ?? '')
            : [];

        if ($definition['kind'] === 'color') {
            $palette = $this->palette();
            if (isset($palette[$value])) {
                return ['class' => $this->utility($definition['prefix'], $value), 'css' => $palette[$value]];
            }

            return $this->arbitrary($definition, $value);
        }

        if ($definition['kind'] === 'keyword') {
            $allowed = TailwindTables::KEYWORDS[$key] ?? [];
            if (in_array($value, $allowed, true)) {
                $token = $definition['map'][$value] ?? $value;
                $css = TailwindTables::KEYWORD_CSS[$key][$value] ?? ($definition['css_map'][$value] ?? $value);

                return ['class' => $this->utility($definition['prefix'], $token), 'css' => $css];
            }

            return $this->arbitrary($definition, $value);
        }

        if (array_key_exists($value, $scale)) {
            return ['class' => $this->utility($definition['prefix'], $value), 'css' => $scale[$value]];
        }

        return $this->arbitrary($definition, $value);
    }

    private function arbitrary(array $definition, string $value): array
    {
        $token = '['.$this->escapeValue($value).']';

        return ['class' => $this->utility($definition['prefix'], $token), 'css' => $value];
    }

    private function utility(string $prefix, string $token): string
    {
        if ($prefix === '') {
            return $token;
        }

        if ($token === '' || $token === 'DEFAULT') {
            return $prefix;
        }

        return $prefix.'-'.$token;
    }

    /**
     * Full CSS declaration for a property, including the ones that have to be
     * composed out of custom properties so several classes can coexist.
     */
    private function declaration(string $key, string $cssProperty, string $cssValue): string
    {
        if (isset(self::FILTER_FNS[$key])) {
            return $this->filterDeclaration($key, $cssValue);
        }

        return match ($key) {
            'translate_x' => '--pb-tx:'.$cssValue.';translate:var(--pb-tx) var(--pb-ty,0px)',
            'translate_y' => '--pb-ty:'.$cssValue.';translate:var(--pb-tx,0px) var(--pb-ty)',
            'scale', 'scale_x', 'scale_y' => $this->scaleDeclaration($key, $cssValue),
            'skew_x' => '--pb-skx:'.$cssValue.';'.self::SKEW_EXPRESSION,
            'skew_y' => '--pb-sky:'.$cssValue.';'.self::SKEW_EXPRESSION,
            'backdrop_blur' => 'backdrop-filter:blur('.$cssValue.')',
            // line-clamp needs the whole -webkit-box recipe, like Tailwind emits.
            'line_clamp' => $cssValue === 'none'
                ? '-webkit-line-clamp:none;display:block;overflow:visible'
                : '-webkit-line-clamp:'.$cssValue.';display:-webkit-box;-webkit-box-orient:vertical;overflow:hidden',
            // Background colour must never lose to a wrapping page background.
            'background_color' => 'background-color:'.$cssValue.' !important',
            // Tailwind's rounded-s-* / rounded-e-* set BOTH logical corners of one side.
            'border_radius_start' => 'border-start-start-radius:'.$cssValue.';border-end-start-radius:'.$cssValue,
            'border_radius_end' => 'border-start-end-radius:'.$cssValue.';border-end-end-radius:'.$cssValue,
            'truncate' => 'overflow:hidden;text-overflow:ellipsis;white-space:nowrap',
            default => $cssProperty.':'.$cssValue,
        };
    }

    private function scaleDeclaration(string $key, string $cssValue): string
    {
        $variable = match ($key) {
            'scale_x' => '--pb-sx',
            'scale_y' => '--pb-sy',
            default => '--pb-s',
        };

        return $variable.':'.$cssValue.';'.self::SCALE_EXPRESSION;
    }

    private function filterDeclaration(string $key, string $cssValue): string
    {
        [, $variable, $default] = self::FILTER_FNS[$key];

        if ($cssValue === $default) {
            return self::FILTER_EXPRESSION;
        }

        return $variable.':'.$cssValue.';'.self::FILTER_EXPRESSION;
    }

    private function variantPrefix(string $breakpoint, bool $dark): string
    {
        $prefix = '';

        if (isset(TailwindTables::BREAKPOINTS[$breakpoint])) {
            $prefix .= $breakpoint.':';
        }

        if ($dark) {
            $prefix .= 'dark:';
        }

        return $prefix;
    }

    private function rule(array $built): string
    {
        $selector = self::CSS_SCOPE.' .'.$this->escapeClass($built['class']);
        $selector = $built['dark'] ? '.dark '.$selector : $selector;

        if ($built['media'] !== null) {
            // Negative breakpoint widths are “smaller than” scopes (mobile).
            return $built['media'] < 0
                ? '@media(max-width:'.(-$built['media']).'px){'.$selector.'{'.$built['css'].'}}'
                : '@media(min-width:'.$built['media'].'px){'.$selector.'{'.$built['css'].'}}';
        }

        return $selector.'{'.$built['css'].'}';
    }

    private function escapeValue(string $value): string
    {
        return str_replace([' ', ','], ['_', '_'], $value);
    }

    private function escapeClass(string $class): string
    {
        return preg_replace_callback('/[^a-zA-Z0-9_-]/', fn (array $match) => '\\'.$match[0], $class);
    }

    /**
     * @return array<int, array>
     */
    /**
     * Every rendered block as [type, settings] pairs, depth first — the type
     * is needed so structural widgets (row/column) can emit their CSS.
     *
     * @return list<array{type: string, settings: array}>
     */
    private function flatten(array $blocks): array
    {
        $entries = [];

        foreach ($blocks as $block) {
            if (! is_array($block)) {
                continue;
            }

            $entries[] = [
                'type' => (string) ($block['type'] ?? ''),
                'settings' => (array) ($block['settings'] ?? $block),
            ];

            foreach ((array) ($block['children'] ?? []) as $child) {
                if (is_array($child)) {
                    $entries = array_merge($entries, $this->flatten([$child]));
                }
            }

            if (SliderTypes::isSlider($block['type'] ?? null)) {
                foreach ((array) ($block['settings']['card'] ?? []) as $cardBlock) {
                    if (is_array($cardBlock)) {
                        $entries = array_merge($entries, $this->flatten([$cardBlock]));
                    }
                }
            }
        }

        return $entries;
    }

    /**
     * @return array{class: string, css: string, media: ?int, dark: bool}|null
     */
    private function backgroundImage(array $settings): ?array
    {
        $ids = $settings['background_image'] ?? null;

        if (! is_array($ids)) {
            $ids = $ids === null || $ids === '' ? [] : [$ids];
        }

        $ids = array_values(array_filter($ids, fn ($id) => $id !== null && $id !== ''));

        if ($ids === []) {
            return null;
        }

        $url = $this->media->url($ids[0]);

        if ($url === null || $url === '') {
            return null;
        }

        return [
            'class' => "bg-[url('{$url}')]",
            'css' => "background-image:url('{$url}')",
            'media' => null,
            'dark' => false,
        ];
    }
}
