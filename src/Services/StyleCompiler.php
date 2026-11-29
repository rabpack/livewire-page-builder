<?php

namespace Elearnac\PageBuilder\Services;

use Elearnac\PageBuilder\Support\PageWidth;

final class StyleCompiler
{
    private const COLOR_PROPERTIES = [
        'color' => '--pb-color',
        'color_dark' => '--pb-color-dark',
        'background' => '--pb-bg',
        'background_dark' => '--pb-bg-dark',
        'accent' => '--pb-accent',
        'accent_dark' => '--pb-accent-dark',
        'border_color' => '--pb-border',
        'border_color_dark' => '--pb-border-dark',
    ];

    private const LENGTH_PROPERTIES = [
        'radius' => '--pb-radius',
        'padding' => '--pb-padding',
        'gap' => '--pb-gap',
        'size' => '--pb-size',
        'height' => '--pb-height',
        'width' => '--pb-width',
        'font_size' => '--pb-font-size',
        'line_height' => '--pb-line-height',
        'letter_spacing' => '--pb-letter-spacing',
        'border_width' => '--pb-border-width',
    ];

    public function __construct(private FontRegistry $fonts, private ResponsiveSettings $responsive)
    {
    }

    public function variables(array $settings, string $device = 'desktop'): string
    {
        $settings = $this->responsive->resolve($settings, $device);
        $declarations = ['--pb-font:'.$this->quoteFont($this->fonts->stack($settings['font'] ?? null))];

        foreach (self::COLOR_PROPERTIES as $key => $variable) {
            if (isset($settings[$key])) {
                $color = $this->color((string) $settings[$key]);
                if ($color !== null) {
                    $declarations[] = $variable.':'.$color;
                }
            }
        }

        foreach (self::LENGTH_PROPERTIES as $key => $variable) {
            if (isset($settings[$key]) && is_numeric($settings[$key])) {
                $declarations[] = $variable.':'.$this->length((float) $settings[$key], $key);
            }
        }

        foreach (['width' => 'width', 'height' => 'height'] as $key => $property) {
            $mode = (string) ($settings[$key.'_mode'] ?? 'auto');
            $declarations[] = '--pb-'.$property.':'.($mode === 'custom' && is_numeric($settings[$key] ?? null)
                ? $this->length((float) $settings[$key], $property)
                : 'auto');
        }

        if (isset($settings['weight'])) {
            $declarations[] = '--pb-weight:'.$this->integer((string) $settings['weight'], 100, 950);
        }
        if (isset($settings['align']) && in_array($settings['align'], ['right', 'center', 'left'], true)) {
            $declarations[] = '--pb-align:'.$settings['align'];
        }

        return implode(';', $declarations);
    }

    /**
     * Page width as a safe CSS length (px, rem, vw or %).
     */
    public function pageWidth(array $settings): string
    {
        // Documents saved before the mode existed already used container_width;
        // keep them custom instead of silently snapping them to the site width.
        $legacyMode = PageWidth::isValid($settings['container_width'] ?? null, $settings['container_unit'] ?? null) ? 'custom' : 'site';
        $mode = (string) ($settings['container_mode'] ?? $legacyMode);
        $siteWidth = config('page-builder.site_width', PageWidth::DEFAULT);

        if ($mode !== 'custom') {
            return PageWidth::css($siteWidth);
        }

        return PageWidth::css($settings['container_width'] ?? null, $settings['container_unit'] ?? null, $siteWidth);
    }

    public function pageVariables(array $settings, string $device = 'desktop'): string
    {
        $settings = $this->responsive->resolve($settings, $device);
        $declarations = ['--pb-font:'.$this->quoteFont($this->fonts->stack($settings['font'] ?? null))];

        $tokens = \Elearnac\PageBuilder\Support\DesignTokens::cssVariables($settings['design_tokens'] ?? []);
        if ($tokens !== '') {
            $declarations[] = $tokens;
        }

        foreach ([
            'background' => '--pb-bg',
            'background_dark' => '--pb-bg-dark',
            'text' => '--pb-color',
            'text_dark' => '--pb-color-dark',
            'accent' => '--pb-accent',
            'accent_dark' => '--pb-accent-dark',
        ] as $key => $variable) {
            if (isset($settings[$key])) {
                $color = $this->color((string) $settings[$key]);
                if ($color !== null) {
                    $declarations[] = $variable.':'.$color;
                }
            }
        }

        $container = $this->pageWidth($settings);
        $declarations[] = '--pb-container:'.$container;
        $declarations[] = '--pb-container-gutter:'.$this->containerGutter($container);

        if (isset($settings['radius']) && is_numeric($settings['radius'])) {
            $declarations[] = '--pb-radius:'.$this->length((float) $settings['radius'], 'radius');
        }

        return implode(';', $declarations);
    }

    public function pageResponsiveCss(array $settings): string
    {
        // Public pages escape the site layout's <main> width entirely. The page
        // itself becomes viewport-wide and each top-level block is constrained
        // to the selected page width, unless that block opts into full width.
        $settings = PageWidth::inheritUniformDeviceWidths($settings);
        $css = '.pb-page-public{max-width:none;width:100vw;margin-inline:calc(50% - 50vw)}'
            .'.pb-page-public .pb-page-body{width:100%;max-width:none;margin:0;padding-inline:0}'
            .'.pb-page-public .pb-page-body > .pb-block{width:min(calc(100% - var(--pb-container-gutter,2rem)),var(--pb-container,1200px));margin-inline:auto}'
            .'.pb-page-public .pb-page-body > .pb-block.pb-block-full{width:100%;max-width:none;margin-inline:0}'
            .'.pb-page{'.$this->important($this->pageVariables($settings, 'desktop')).'}';
        $queries = [
            'wide' => '@media(min-width:1600px)',
            'tablet' => '@media(max-width:1024px)',
            'mobile' => '@media(max-width:640px)',
        ];

        foreach ($queries as $device => $query) {
            $css .= $query.'{.pb-page{'.$this->important($this->pageVariables($settings, $device)).'}}';
        }

        $chrome = [
            'site_header' => (string) config('page-builder.site_chrome.header', 'body > header'),
            'site_footer' => (string) config('page-builder.site_chrome.footer', 'body > footer'),
        ];

        foreach ($chrome as $setting => $selector) {
            if (($settings[$setting] ?? true) === false) {
                $css .= $selector.'{display:none!important}';
            }

            foreach ($queries as $device => $query) {
                $override = $settings['responsive'][$device][$setting] ?? null;
                if ($override === false) {
                    $css .= $query.'{'.$selector.'{display:none!important}}';
                } elseif ($override === true) {
                    $css .= $query.'{'.$selector.'{display:block!important}}';
                }
            }
        }

        return $css;
    }

    public function classes(array $settings, string $base = ''): string
    {
        $classes = trim($base.' pb-block');
        if (! empty($settings['shadow'])) {
            $classes .= ' pb-shadow';
        }
        if (! empty($settings['classes']) && is_string($settings['classes'])) {
            $classes .= ' '.preg_replace('/[^a-zA-Z0-9_\-\s:\[\]\/]/', '', $settings['classes']);
        }
        return trim($classes);
    }

    /**
     * Percent and viewport widths should reach the exact requested edge; px and
     * rem widths keep the small safety gutter that prevents mobile clipping.
     */
    private function containerGutter(string $container): string
    {
        return str_ends_with($container, 'vw') || str_ends_with($container, '%') ? '0px' : '2rem';
    }

    private function important(string $declarations): string
    {
        if ($declarations === '') {
            return '';
        }

        return implode('!important;', explode(';', $declarations)).'!important';
    }

    private function quoteFont(string $family): string
    {
        return str_replace([';', '{', '}', '<', '>', ':', '"', "'", '\\'], '', $family);
    }

    private function color(string $value): ?string
    {
        $value = trim($value);
        if (preg_match('/^#[0-9a-fA-F]{3,8}$/', $value)) {
            return $value;
        }
        if (preg_match('/^rgba?\(\s*\d+\s*,\s*\d+\s*,\s*\d+\s*(,\s*(0|1|0?\.\d+)\s*)?\)$/', $value)) {
            return $value;
        }
        return null;
    }

    private function length(float $value, string $key): string
    {
        if (in_array($key, ['line_height', 'letter_spacing'], true)) {
            return rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');
        }
        return rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.').'px';
    }

    private function integer(string $value, int $min, int $max): int
    {
        return (int) min($max, max($min, (int) $value));
    }
}
