<?php

namespace Elearnac\PageBuilder\Services;

/**
 * Compiles the menu-specific appearance settings into one scoped CSS
 * string. Every value is sanitised here, so the blade can emit the result
 * with a single {!! !!} and never parse colour or size input itself.
 *
 * Three shapes share the item/panel skin:
 *  - bar      horizontal list that folds into a burger + drawer under 768px;
 *  - vertical accordion tree (standalone or hung under a bar item);
 *  - mega     multi-column block (standalone or hung under a bar item).
 *
 * Colour settings always come in a light/dark pair: the second half of the
 * pair is emitted under `.dark`, so one menu stays readable in both themes.
 */
final class MenuStyle
{
    /** Hover treatments offered in the sidebar, in menu order. */
    public const HOVER_STYLES = ['background', 'underline', 'pill', 'color'];

    public const VARIANTS = ['bar', 'vertical', 'mega'];

    /** Below this width the horizontal menu folds into a drawer. */
    public const MOBILE_QUERY = 'max-width:767px';

    /**
     * Open/close animation presets. `null` (the «none» preset) means no
     * transition at all. Every entry drives BOTH sides of the pair: the CSS
     * below and the Alpine `x-transition` attributes from
     * transitionAttributes().
     */
    public const ANIMATIONS = [
        'fade' => ['duration' => '200ms', 'easing' => 'ease', 'from' => 'opacity:0'],
        'soft' => ['duration' => '320ms', 'easing' => 'cubic-bezier(.22,1,.36,1)', 'from' => 'opacity:0;transform:translateY(-12px)'],
        'zoom' => ['duration' => '220ms', 'easing' => 'cubic-bezier(.4,0,.2,1)', 'from' => 'opacity:0;transform:scale(.94)'],
        'slide' => ['duration' => '280ms', 'easing' => 'ease-out', 'from' => 'opacity:0;transform:translateX(var(--pbm-anim-x,-24px))'],
        'hard' => ['duration' => '90ms', 'easing' => 'linear', 'from' => 'opacity:0'],
        'none' => null,
    ];

    public function css(string $scope, array $settings, string $variant): string
    {
        $variant = in_array($variant, self::VARIANTS, true) ? $variant : 'bar';
        $hoverStyle = in_array($settings['hover_style'] ?? '', self::HOVER_STYLES, true)
            ? $settings['hover_style']
            : 'background';

        $rules = [
            $scope.'{'.$this->variables($settings).'}',
            $scope.' [x-cloak]{display:none!important}',
            $scope.' .pb-menu-empty{padding:10px 14px;font-size:14px;color:#64748b;list-style:none}',
            $this->itemRules($scope, $hoverStyle, $settings),
            $this->rowsRules($scope),
            $this->chevronRules($scope),
            $this->labelRules($scope, $settings),
        ];

        if ($variant === 'bar') {
            $rules[] = $this->panelRules($scope);
            $rules[] = $this->barRules($scope, $settings);
            $rules[] = $this->burgerRules($scope);
            $rules[] = $this->drawerRules($scope);
            $rules[] = $this->animationRules($scope, $settings);
        } elseif ($variant === 'vertical') {
            $rules[] = $this->verticalRules($scope);
            $rules[] = $this->animationRules($scope, $settings);
        } else {
            $rules[] = $this->megaRules($scope, $settings);
        }

        return implode("\n", $rules);
    }

    /**
     * The Alpine attributes that animate one open/close, for the preset the
     * owner picked. They are emitted as one pre-escaped string so the blade
     * never has to chain two @if directives back to back.
     */
    public function transitionAttributes(string $preset): string
    {
        if (! array_key_exists($preset, self::ANIMATIONS) || self::ANIMATIONS[$preset] === null) {
            return '';
        }

        return ' x-transition:enter="pb-anim pb-anim-'.$preset.'"'
            .' x-transition:enter-start="pb-anim-'.$preset.'-start"'
            .' x-transition:enter-end="pb-anim-end"'
            .' x-transition:leave="pb-anim pb-anim-'.$preset.'"'
            .' x-transition:leave-start="pb-anim-end"'
            .' x-transition:leave-end="pb-anim-'.$preset.'-start"';
    }

    /** The preset actually in force: an unknown value behaves like «fade». */
    public function animation(array $settings): string
    {
        $preset = $settings['animation'] ?? 'fade';

        if (! is_string($preset) || ! array_key_exists($preset, self::ANIMATIONS)) {
            return 'fade';
        }

        return $preset;
    }

    private function variables(array $settings): string
    {
        $columns = max(0, min(8, (int) ($settings['columns'] ?? 0)));

        return implode('', [
            '--pbm-px:'.self::px($settings['item_padding_x'] ?? null, 14).';',
            '--pbm-py:'.self::px($settings['item_padding_y'] ?? null, 9).';',
            '--pbm-gap:'.self::px($settings['item_gap'] ?? null, 4).';',
            '--pbm-radius:'.self::px($settings['item_radius'] ?? null, 10).';',
            '--pbm-font:'.self::px($settings['item_font_size'] ?? null, 15).';',
            '--pbm-indent:'.self::px($settings['indent'] ?? null, 14).';',
            '--pbm-hover:'.self::color($settings['hover_color'] ?? '', '#18b7a5').';',
            '--pbm-hover-dark:'.self::color($settings['hover_color_dark'] ?? '', '#2dd4bf').';',
            '--pbm-panel-w:'.self::px($settings['panel_width'] ?? null, 0).';',
            '--pbm-panel-pad:'.self::px($settings['panel_padding'] ?? null, 10).';',
            '--pbm-panel-radius:'.self::px($settings['panel_radius'] ?? null, 14).';',
            '--pbm-panel-bg:'.self::color($settings['panel_bg'] ?? '', '#ffffff').';',
            '--pbm-panel-bg-dark:'.self::color($settings['panel_bg_dark'] ?? '', '#0f172a').';',
            '--pbm-panel-border:'.self::color($settings['panel_border'] ?? '', '#e2e8f0').';',
            '--pbm-panel-border-dark:'.self::color($settings['panel_border_dark'] ?? '', '#334155').';',
            '--pbm-drawer-w:'.self::px($settings['drawer_width'] ?? null, 320).';',
            '--pbm-burger-bg:'.self::color($settings['burger_bg'] ?? '', '#ffffff').';',
            '--pbm-burger-bg-dark:'.self::color($settings['burger_bg_dark'] ?? '', '#0f172a').';',
            '--pbm-burger-color:'.self::color($settings['burger_color'] ?? '', '#0f172a').';',
            '--pbm-burger-color-dark:'.self::color($settings['burger_color_dark'] ?? '', '#e2e8f0').';',
            '--pbm-col-min:'.self::px($settings['column_min'] ?? null, 200).';',
            '--pbm-heading-color:'.self::color($settings['heading_color'] ?? '', '#0f172a').';',
            '--pbm-heading-color-dark:'.self::color($settings['heading_color_dark'] ?? '', '#e2e8f0').';',
            '--pbm-heading-size:'.self::px($settings['heading_size'] ?? null, 15).';',
            $columns > 0 ? '--pbm-cols:'.$columns.';' : '',
        ]);
    }

    private function itemRules(string $scope, string $hoverStyle, array $settings): string
    {
        $rule = $scope.' .pb-menu-item{display:flex;align-items:center;gap:6px;color:inherit;text-decoration:none;'
            .'cursor:pointer;white-space:nowrap;padding:var(--pbm-py) var(--pbm-px);border-radius:var(--pbm-radius);'
            .'font-size:var(--pbm-font);transition:background .18s ease,color .18s ease,box-shadow .18s ease}';

        $light = self::color($settings['hover_color'] ?? '', '#18b7a5');
        $dark = self::color($settings['hover_color_dark'] ?? '', '#2dd4bf');

        [$lightRule, $darkRule] = match ($hoverStyle) {
            'underline' => [
                $scope.' .pb-menu-item:hover{box-shadow:inset 0 -2px 0 '.$light.'}',
                '.dark '.$scope.' .pb-menu-item:hover{box-shadow:inset 0 -2px 0 '.$dark.'}',
            ],
            'color' => [
                $scope.' .pb-menu-item:hover{color:'.$light.'}',
                '.dark '.$scope.' .pb-menu-item:hover{color:'.$dark.'}',
            ],
            default => [
                $scope.' .pb-menu-item:hover{background:'.$light.';color:#fff}',
                '.dark '.$scope.' .pb-menu-item:hover{background:'.$dark.';color:#fff}',
            ],
        };

        return $rule.$lightRule.$darkRule;
    }

    /**
     * Nested rows are always expanded: they fill a bar panel when no child
     * element is attached, and they are a mega column's link list.
     */
    private function rowsRules(string $scope): string
    {
        return $scope.' .pb-menu-rows{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:2px}'
            .$scope.' .pb-menu-rows .pb-menu-rows{padding-inline-start:var(--pbm-indent)}'
            .$scope.' .pb-menu-rows .pb-menu-item{font-size:calc(var(--pbm-font) - 1px);opacity:.92;white-space:normal}';
    }

    /** One chevron rule shared by the bar and the accordion. */
    private function chevronRules(string $scope): string
    {
        return $scope.' .pb-menu-chevron{margin-inline-start:auto;transition:transform .18s ease}'
            .$scope.' .pb-menu-item[aria-expanded="true"] .pb-menu-chevron{transform:rotate(180deg)}';
    }

    /**
     * «نمایش متن» off = an icon-only menu. The label travels in a span on
     * every surface (item, row, mega heading, burger), so one rule hides all
     * of them while the icon and the chevron stay.
     */
    private function labelRules(string $scope, array $settings): string
    {
        if ((bool) ($settings['show_text'] ?? true)) {
            return '';
        }

        return $scope.' .pb-menu-label{display:none}';
    }

    private function panelRules(string $scope): string
    {
        return $scope.' .pb-menu-panel{padding:var(--pbm-panel-pad);border-radius:var(--pbm-panel-radius);'
            .'background:var(--pbm-panel-bg);border:1px solid var(--pbm-panel-border)}'
            .'.dark '.$scope.' .pb-menu-panel{background:var(--pbm-panel-bg-dark);border-color:var(--pbm-panel-border-dark)}'
            .$scope.' .pb-menu-panel .pb-menu-item{width:100%}'
            .$scope.' .pb-menu-hint{margin:0;font-size:13px;line-height:1.9;color:#64748b}'
            .'.dark '.$scope.' .pb-menu-hint{color:#94a3b8}';
    }

    private function barRules(string $scope, array $settings): string
    {
        $width = (int) ($settings['panel_width'] ?? 0);
        $widthRule = $width > 0 ? 'min-width:var(--pbm-panel-w);' : '';

        return $scope.'{position:relative}'
            .$scope.' .pb-menu-bar-list{display:flex;flex-wrap:wrap;align-items:center;gap:var(--pbm-gap);'
                .'list-style:none;margin:0;padding:0}'
            .$scope.' .pb-menu-node{position:relative;list-style:none}'
            // A mega child stops being the anchor: its panel then resolves
            // against the bar root, so it spans the whole navigation width
            // instead of the width of one item.
            .$scope.' .pb-menu-node-mega{position:static}'
            .$scope.' .pb-menu-panel{position:absolute;top:100%;inset-inline-start:0;'.$widthRule
                .'box-shadow:0 18px 40px rgba(15,23,42,.16);z-index:40}'
            .$scope.' .pb-menu-node-mega>.pb-menu-panel{inset-inline:0;min-width:0}'
            .$scope.' .pb-mega-cols{display:flex;flex-wrap:wrap;gap:20px}'
            .$scope.' .pb-mega-col{min-width:var(--pbm-col-min);flex:1 1 var(--pbm-col-min);'
                .'display:flex;flex-direction:column;gap:4px}'
            .$scope.' .pb-mega-heading{font-weight:700;color:var(--pbm-heading-color);font-size:var(--pbm-heading-size)}'
            .'.dark '.$scope.' .pb-mega-heading{color:var(--pbm-heading-color-dark)}';
    }

    private function burgerRules(string $scope): string
    {
        // The backdrop carries no default display: x-cloak hides it before
        // Alpine boots and x-show owns it from then on.
        return $scope.' .pb-menu-burger{display:none;align-items:center;gap:8px;padding:10px 16px;'
            .'border:1px solid var(--pbm-panel-border);border-radius:var(--pbm-radius);'
            .'background:var(--pbm-burger-bg);color:var(--pbm-burger-color);font-size:var(--pbm-font);cursor:pointer}'
            .'.dark '.$scope.' .pb-menu-burger{background:var(--pbm-burger-bg-dark);color:var(--pbm-burger-color-dark);'
                .'border-color:var(--pbm-panel-border-dark)}'
            .$scope.' .pb-menu-backdrop{position:fixed;inset:0;background:rgba(15,23,42,.5);z-index:55}';
    }

    /**
     * Under 768px the horizontal list becomes a fixed drawer. The transform
     * is decided by three rules of equal specificity, so their order is
     * load-bearing: base → RTL mirror → open state → builder edit mode.
     */
    private function drawerRules(string $scope): string
    {
        $flush = 'position:static;inset-block:auto;width:auto;flex-direction:row;flex-wrap:wrap;'
            .'align-items:center;gap:var(--pbm-gap);padding:0;overflow:visible;background:transparent;'
            .'box-shadow:none;transform:none;transition:none';

        return '@media('.self::MOBILE_QUERY.'){'
            .$scope.' .pb-menu-burger{display:flex}'
            .$scope.' .pb-menu-bar-list{position:fixed;inset-block:0;inset-inline-start:0;width:var(--pbm-drawer-w);'
                .'flex-direction:column;align-items:stretch;gap:2px;padding:14px;overflow-y:auto;'
                .'background:var(--pbm-panel-bg);box-shadow:0 0 40px rgba(15,23,42,.25);'
                .'transform:translateX(-100%);transition:transform .25s ease;z-index:60}'
            .'.dark '.$scope.' .pb-menu-bar-list{background:var(--pbm-panel-bg-dark)}'
            .'[dir="rtl"] '.$scope.' .pb-menu-bar-list{transform:translateX(100%)}'
            .$scope.' .pb-menu-bar-list.pb-menu-is-open{transform:none}'
            .$scope.' .pb-menu-node{width:100%}'
            .$scope.' .pb-menu-panel{position:static;box-shadow:none;margin-top:4px}'
            // The builder always previews the desktop row, whatever its width.
            .$scope.'.pb-menu-edit .pb-menu-bar-list{'.$flush.'}'
            .$scope.'.pb-menu-edit .pb-menu-node{width:auto}'
            .$scope.'.pb-menu-edit .pb-menu-panel{position:absolute;box-shadow:0 18px 40px rgba(15,23,42,.16);margin-top:0}'
            .$scope.'.pb-menu-edit .pb-menu-burger,.pb-menu-edit .pb-menu-backdrop{display:none!important}'
            .'}';
    }

    private function verticalRules(string $scope): string
    {
        return $scope.' .pb-menu-list{gap:var(--pbm-gap);list-style:none;margin:0;padding:0;'
            .'display:flex;flex-direction:column}'
            .$scope.' .pb-menu-children{list-style:none;margin:0;padding-inline-start:var(--pbm-indent);'
                .'display:flex;flex-direction:column;gap:2px}'
            .$scope.' .pb-menu-node{display:flex;flex-direction:column;gap:2px;list-style:none}'
            .$scope.' .pb-menu-item{justify-content:flex-start;width:100%;white-space:normal}'
            .$scope.' .pb-menu-item[aria-expanded="true"] .pb-menu-chevron{transform:rotate(-90deg)}';
    }

    private function megaRules(string $scope, array $settings): string
    {
        $columns = max(0, min(8, (int) ($settings['columns'] ?? 0)));
        $fixed = $columns > 0
            ? $scope.' .pb-mega-col{flex:0 0 calc((100% - 20px * (var(--pbm-cols) - 1)) / var(--pbm-cols));min-width:0}'
            : '';

        // Standalone, the mega is its own card (light + dark). Hung under a
        // bar item the host panel already paints it, so the last rule — the
        // most specific one, deliberately last — hands the skin back.
        return $scope.'{background:var(--pbm-panel-bg);border:1px solid var(--pbm-panel-border);'
                .'border-radius:var(--pbm-panel-radius);padding:var(--pbm-panel-pad)}'
            .'.dark '.$scope.'{background:var(--pbm-panel-bg-dark);border-color:var(--pbm-panel-border-dark)}'
            .$scope.' .pb-mega-cols{display:flex;flex-wrap:wrap;gap:20px}'
            .$scope.' .pb-mega-col{min-width:var(--pbm-col-min);flex:1 1 var(--pbm-col-min);'
                .'display:flex;flex-direction:column;gap:4px}'
            .$fixed
            .$scope.' .pb-mega-heading{font-weight:700;color:var(--pbm-heading-color);font-size:var(--pbm-heading-size)}'
            .'.dark '.$scope.' .pb-mega-heading{color:var(--pbm-heading-color-dark)}'
            .$scope.' .pb-menu-item{white-space:normal}'
            .'.pb-menu-panel '.$scope.'{background:transparent;border:0;padding:0}';
    }

    /**
     * The paired CSS for transitionAttributes(): Alpine adds these classes
     * around the x-show toggle, so the during-class carries the timing and
     * the start/end classes carry the two ends of the move.
     */
    private function animationRules(string $scope, array $settings): string
    {
        $preset = $this->animation($settings);
        $spec = self::ANIMATIONS[$preset];

        if ($spec === null) {
            return '';
        }

        $rtl = $preset === 'slide' ? '[dir="rtl"] '.$scope.'{--pbm-anim-x:24px}' : '';

        return $rtl
            .$scope.' .pb-anim{transition-property:opacity,transform;'
                .'transition-duration:'.$spec['duration'].';transition-timing-function:'.$spec['easing'].'}'
            .$scope.' .pb-anim-'.$preset.'-start{'.$spec['from'].'}'
            .$scope.' .pb-anim-end{opacity:1;transform:none}';
    }

    /**
     * A size setting, in px. Anything that is not a number — a colour that
     * drifted into a size field, an empty box — falls back to the field's
     * default instead of collapsing the element to 0px.
     */
    private static function px(mixed $value, int $fallback): string
    {
        if (is_int($value) || is_float($value)) {
            return max(0, min(1200, (int) $value)).'px';
        }

        $trimmed = is_string($value) ? trim($value) : '';

        if ($trimmed === '' || preg_match('/^-?\d+(\.\d+)?$/', $trimmed) !== 1) {
            return $fallback.'px';
        }

        return max(0, min(1200, (int) $trimmed)).'px';
    }

    private static function color(mixed $value, string $fallback = '#ffffff'): string
    {
        $value = trim((string) $value);

        if (preg_match('/^#[0-9a-fA-F]{3,8}$/', $value) === 1) {
            return strtolower($value);
        }

        return $fallback;
    }
}
