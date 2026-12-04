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
        // Spacing / margins
        'margin' => '--pb-margin',
        'margin_x' => '--pb-margin-x',
        'margin_y' => '--pb-margin-y',
        'margin_top' => '--pb-margin-top',
        'margin_right' => '--pb-margin-right',
        'margin_bottom' => '--pb-margin-bottom',
        'margin_left' => '--pb-margin-left',
        'padding_x' => '--pb-padding-x',
        'padding_y' => '--pb-padding-y',
        'padding_top' => '--pb-padding-top',
        'padding_right' => '--pb-padding-right',
        'padding_bottom' => '--pb-padding-bottom',
        'padding_left' => '--pb-padding-left',
        // Logical spacing (RTL/LTR)
        'margin_start' => '--pb-margin-start',
        'margin_end' => '--pb-margin-end',
        'padding_start' => '--pb-padding-start',
        'padding_end' => '--pb-padding-end',
        // Size constraints
        'min_width' => '--pb-min-width',
        'max_width' => '--pb-max-width',
        'min_height' => '--pb-min-height',
        'max_height' => '--pb-max-height',
    ];

    private const TRANSFORM_PROPERTIES = [
        'translate_x' => '--pb-translate-x',
        'translate_y' => '--pb-translate-y',
        'rotate' => '--pb-rotate',
        'scale' => '--pb-scale',
        'scale_x' => '--pb-scale-x',
        'scale_y' => '--pb-scale-y',
        'skew_x' => '--pb-skew-x',
        'skew_y' => '--pb-skew-y',
    ];

    private const FLEX_GRID_PROPERTIES = [
        'flex_direction' => '--pb-flex-direction',
        'flex_wrap' => '--pb-flex-wrap',
        'flex_grow' => '--pb-flex-grow',
        'flex_shrink' => '--pb-flex-shrink',
        'flex_basis' => '--pb-flex-basis',
        'order' => '--pb-order',
        'justify_content' => '--pb-justify-content',
        'justify_items' => '--pb-justify-items',
        'align_items' => '--pb-align-items',
        'align_self' => '--pb-align-self',
        'align_content' => '--pb-align-content',
        'grid_columns' => '--pb-grid-columns',
        'grid_rows' => '--pb-grid-rows',
        'grid_col_span' => '--pb-grid-col-span',
        'grid_col_start' => '--pb-grid-col-start',
        'grid_col_end' => '--pb-grid-col-end',
        'grid_row_span' => '--pb-grid-row-span',
        'grid_row_start' => '--pb-grid-row-start',
        'grid_row_end' => '--pb-grid-row-end',
        'grid_auto_flow' => '--pb-grid-auto-flow',
        'gap_x' => '--pb-gap-x',
        'gap_y' => '--pb-gap-y',
    ];

    private const EFFECT_PROPERTIES = [
        'opacity' => '--pb-opacity',
        'box_shadow' => '--pb-box-shadow',
        'filter_blur' => '--pb-filter-blur',
        'filter_brightness' => '--pb-filter-brightness',
        'filter_contrast' => '--pb-filter-contrast',
        'filter_grayscale' => '--pb-filter-grayscale',
        'filter_saturate' => '--pb-filter-saturate',
        'filter_hue' => '--pb-filter-hue',
        'backdrop_blur' => '--pb-backdrop-blur',
    ];

    private const BORDER_PROPERTIES = [
        'border_style' => '--pb-border-style',
        'border_radius' => '--pb-border-radius',
        'border_radius_top_left' => '--pb-border-radius-tl',
        'border_radius_top_right' => '--pb-border-radius-tr',
        'border_radius_bottom_right' => '--pb-border-radius-br',
        'border_radius_bottom_left' => '--pb-border-radius-bl',
        'border_radius_start' => '--pb-border-radius-start',
        'border_radius_end' => '--pb-border-radius-end',
        'border_width_top' => '--pb-border-width-top',
        'border_width_right' => '--pb-border-width-right',
        'border_width_bottom' => '--pb-border-width-bottom',
        'border_width_left' => '--pb-border-width-left',
        'border_width_start' => '--pb-border-width-start',
        'border_width_end' => '--pb-border-width-end',
    ];

    private const LAYOUT_PROPERTIES = [
        'display' => '--pb-display',
        'position' => '--pb-position',
        'inset' => '--pb-inset',
        'top' => '--pb-top',
        'right' => '--pb-right',
        'bottom' => '--pb-bottom',
        'left' => '--pb-left',
        'z_index' => '--pb-z-index',
        'overflow' => '--pb-overflow',
        'overflow_x' => '--pb-overflow-x',
        'overflow_y' => '--pb-overflow-y',
        'visibility' => '--pb-visibility',
        'float' => '--pb-float',
        'clear' => '--pb-clear',
        'isolation' => '--pb-isolation',
        'aspect_ratio' => '--pb-aspect-ratio',
        'object_fit' => '--pb-object-fit',
        'object_position' => '--pb-object-position',
    ];

    private const TRANSITION_PROPERTIES = [
        'transition_property' => '--pb-transition-property',
        'transition_duration' => '--pb-transition-duration',
        'transition_timing' => '--pb-transition-timing',
        'transition_delay' => '--pb-transition-delay',
    ];

    private const INTERACTION_PROPERTIES = [
        'cursor' => '--pb-cursor',
        'pointer_events' => '--pb-pointer-events',
        'user_select' => '--pb-user-select',
        'resize' => '--pb-resize',
        'scroll_behavior' => '--pb-scroll-behavior',
        'touch_action' => '--pb-touch-action',
    ];

    private const TYPOGRAPHY_PROPERTIES = [
        'font_family' => '--pb-font-family',
        'font_weight' => '--pb-font-weight',
        'font_style' => '--pb-font-style',
        'text_align' => '--pb-text-align',
        'text_transform' => '--pb-text-transform',
        'text_decoration' => '--pb-text-decoration',
        'text_overflow' => '--pb-text-overflow',
        'white_space' => '--pb-white-space',
        'word_break' => '--pb-word-break',
        'list_style' => '--pb-list-style',
        'line_clamp' => '--pb-line-clamp',
        'hyphens' => '--pb-hyphens',
        'text_wrap' => '--pb-text-wrap',
        'columns' => '--pb-columns',
    ];

    private const BACKGROUND_PROPERTIES = [
        'background_size' => '--pb-background-size',
        'background_position' => '--pb-background-position',
        'background_repeat' => '--pb-background-repeat',
        'background_attachment' => '--pb-background-attachment',
        'background_clip' => '--pb-background-clip',
        'background_origin' => '--pb-background-origin',
        'background_blend_mode' => '--pb-background-blend-mode',
        'mix_blend_mode' => '--pb-mix-blend-mode',
    ];

    private const OUTLINE_PROPERTIES = [
        'outline_width' => '--pb-outline-width',
        'outline_offset' => '--pb-outline-offset',
        'outline_style' => '--pb-outline-style',
        'outline_color' => '--pb-outline-color',
        'caret_color' => '--pb-caret-color',
        'accent_color' => '--pb-accent-color',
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

        foreach (self::TRANSFORM_PROPERTIES as $key => $variable) {
            if (isset($settings[$key]) && is_numeric($settings[$key])) {
                $declarations[] = $variable.':'.$this->length((float) $settings[$key], $key);
            }
        }

        foreach (self::FLEX_GRID_PROPERTIES as $key => $variable) {
            if (isset($settings[$key]) && is_numeric($settings[$key])) {
                $declarations[] = $variable.':'.$this->length((float) $settings[$key], $key);
            }
        }

        foreach (self::EFFECT_PROPERTIES as $key => $variable) {
            if (isset($settings[$key]) && is_numeric($settings[$key])) {
                $declarations[] = $variable.':'.$this->length((float) $settings[$key], $key);
            }
        }

        foreach (self::BORDER_PROPERTIES as $key => $variable) {
            if (isset($settings[$key]) && is_numeric($settings[$key])) {
                $declarations[] = $variable.':'.$this->length((float) $settings[$key], $key);
            }
        }

        foreach (self::LAYOUT_PROPERTIES as $key => $variable) {
            if (isset($settings[$key]) && is_numeric($settings[$key])) {
                $declarations[] = $variable.':'.$this->length((float) $settings[$key], $key);
            }
        }

        foreach (self::TRANSITION_PROPERTIES as $key => $variable) {
            if (isset($settings[$key]) && is_numeric($settings[$key])) {
                $declarations[] = $variable.':'.$this->length((float) $settings[$key], $key);
            }
        }

        foreach (self::INTERACTION_PROPERTIES as $key => $variable) {
            if (isset($settings[$key]) && is_numeric($settings[$key])) {
                $declarations[] = $variable.':'.$this->length((float) $settings[$key], $key);
            }
        }

        foreach (self::TYPOGRAPHY_PROPERTIES as $key => $variable) {
            if (isset($settings[$key]) && is_numeric($settings[$key])) {
                $declarations[] = $variable.':'.$this->length((float) $settings[$key], $key);
            }
        }

        foreach (self::BACKGROUND_PROPERTIES as $key => $variable) {
            if (isset($settings[$key]) && is_numeric($settings[$key])) {
                $declarations[] = $variable.':'.$this->length((float) $settings[$key], $key);
            }
        }

        foreach (self::OUTLINE_PROPERTIES as $key => $variable) {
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
