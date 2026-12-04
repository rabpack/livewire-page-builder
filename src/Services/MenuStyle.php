<?php

namespace Elearnac\PageBuilder\Services;

/**
 * Compiles the menu-specific appearance settings into one scoped CSS
 * string. Every value is sanitised here, so the blade can emit the result
 * with a single {!! !!} and never parse colour or size input itself.
 */
final class MenuStyle
{
    /** Hover treatments offered in the sidebar, in menu order. */
    public const HOVER_STYLES = ['background', 'underline', 'pill', 'color'];

    public function css(string $scope, array $settings, string $variant): string
    {
        $hoverStyle = in_array($settings['hover_style'] ?? '', self::HOVER_STYLES, true)
            ? $settings['hover_style']
            : 'background';

        $vars = $this->variables($settings);
        $rules = [$scope.'{'.$vars.'}', $scope.' [x-cloak]{display:none!important}'];
        $rules[] = $scope.' .pb-menu-empty{padding:10px 14px;font-size:14px;color:#64748b;list-style:none}';
        $rules[] = $this->itemRules($scope, $hoverStyle, $settings);
        $rules[] = $this->panelRules($scope, $settings);

        if ($variant === 'bar') {
            $rules[] = $this->barRules($scope, $settings);
        } else {
            $rules[] = $this->sideRules($scope, $settings);
        }

        return implode("\n", $rules);
    }

    private function variables(array $settings): string
    {
        return implode('', [
            '--pbm-px:'.self::px($settings['item_padding_x'] ?? 14).';',
            '--pbm-py:'.self::px($settings['item_padding_y'] ?? 9).';',
            '--pbm-gap:'.self::px($settings['item_gap'] ?? 4).';',
            '--pbm-radius:'.self::px($settings['item_radius'] ?? 10).';',
            '--pbm-font:'.self::px($settings['item_font_size'] ?? 15).';',
            '--pbm-indent:'.self::px($settings['indent'] ?? 14).';',
            '--pbm-hover:'.self::color($settings['hover_color'] ?? '', '#18b7a5').';',
            '--pbm-panel-w:'.self::px($settings['panel_width'] ?? 0).';',
            '--pbm-panel-pad:'.self::px($settings['panel_padding'] ?? 10).';',
            '--pbm-panel-radius:'.self::px($settings['panel_radius'] ?? 14).';',
            '--pbm-panel-bg:'.self::color($settings['panel_bg'] ?? '', '#ffffff').';',
            '--pbm-panel-bg-dark:'.self::color($settings['panel_bg_dark'] ?? '', '#0f172a').';',
            '--pbm-panel-border:'.self::color($settings['panel_border'] ?? '', '#e2e8f0').';',
        ]);
    }

    private function itemRules(string $scope, string $hoverStyle, array $settings): string
    {
        $rule = $scope.' .pb-menu-item{display:flex;align-items:center;gap:6px;color:inherit;text-decoration:none;'
            .'cursor:pointer;white-space:nowrap;padding:var(--pbm-py) var(--pbm-px);border-radius:var(--pbm-radius);'
            .'font-size:var(--pbm-font);transition:background .18s ease,color .18s ease,box-shadow .18s ease}';

        $hoverColor = self::color($settings['hover_color'] ?? '', '#18b7a5');
        $rule .= match ($hoverStyle) {
            'underline' => $scope.' .pb-menu-item:hover{box-shadow:inset 0 -2px 0 '.$hoverColor.'}',
            'pill' => $scope.' .pb-menu-item:hover{background:'.$hoverColor.';color:#fff}',
            'color' => $scope.' .pb-menu-item:hover{color:'.$hoverColor.'}',
            default => $scope.' .pb-menu-item:hover{background:'.$hoverColor.';color:#fff}',
        };

        return $rule;
    }

    private function panelRules(string $scope, array $settings): string
    {
        return $scope.' .pb-menu-panel{padding:var(--pbm-panel-pad);border-radius:var(--pbm-panel-radius);'
            .'background:var(--pbm-panel-bg);border:1px solid var(--pbm-panel-border)}'
            .'.dark '.$scope.' .pb-menu-panel{background:var(--pbm-panel-bg-dark)}'
            .$scope.' .pb-menu-panel .pb-menu-item{width:100%}';
    }

    private function barRules(string $scope, array $settings): string
    {
        $width = (int) ($settings['panel_width'] ?? 0);
        $widthRule = $width > 0 ? 'min-width:var(--pbm-panel-w);' : '';

        return $scope.' .pb-menu-bar-list{display:flex;flex-wrap:wrap;align-items:center;gap:var(--pbm-gap);list-style:none;margin:0;padding:0}'
            .$scope.' .pb-menu-node{position:relative;list-style:none}'
            .$scope.' [aria-expanded="true"]>.pb-menu-item .pb-menu-chevron{transform:rotate(180deg)}'
            .$scope.' .pb-menu-panel{position:absolute;top:100%;inset-inline-start:0;'.$widthRule
            .'margin-top:8px;box-shadow:0 18px 40px rgba(15,23,42,.16);z-index:40}'
            .$scope.' .pb-menu-mega{display:flex;gap:18px}'
            .$scope.' .pb-menu-col{min-width:190px;display:flex;flex-direction:column;gap:2px}'
            .$scope.' .pb-menu-col>.pb-menu-item{font-weight:700}'
            .$scope.' .pb-menu-sub{display:flex;flex-direction:column;gap:2px}'
            .$scope.' .pb-menu-group{display:flex;flex-direction:column;gap:2px}'
            .$scope.' .pb-menu-sub .pb-menu-item{padding-inline-start:calc(var(--pbm-px) + 10px)}'
            .$scope.' .pb-menu-subsub .pb-menu-item{padding-inline-start:calc(var(--pbm-px) + 26px);font-size:13px;opacity:.85}';
    }

    private function sideRules(string $scope, array $settings): string
    {
        return $scope.' .pb-menu-list{gap:var(--pbm-gap);list-style:none;margin:0;padding:0}'
            .$scope.' .pb-menu-node{display:flex;flex-direction:column;gap:2px;list-style:none}'
            .$scope.' .pb-menu-children{list-style:none;margin:0;padding-inline-start:var(--pbm-indent);display:flex;flex-direction:column;gap:2px}'
            .$scope.' .pb-menu-item{justify-content:flex-start;width:100%}'
            .$scope.' .pb-menu-chevron{margin-inline-start:auto;transition:transform .18s ease}'
            .$scope.' [aria-expanded="true"]>.pb-menu-item .pb-menu-chevron{transform:rotate(-90deg)}';
    }

    private static function px(mixed $value): string
    {
        $number = (int) $value;

        return max(0, min(400, $number)).'px';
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
