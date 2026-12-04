<?php

namespace Elearnac\PageBuilder\Services;

final class DynamicSliderAppearance
{
    public function css(string $id, array $settings, string $direction = 'horizontal'): string
    {
        $id = '#'.(preg_replace('/[^a-zA-Z0-9_-]/', '', $id) ?: 'pb-dynamic-slider');
        $arrowSize = $this->number($settings, 'arrow_size', 40, 24, 96);
        $iconSize = $this->number($settings, 'arrow_icon_size', 16, 10, 48);
        $arrowRadius = $this->number($settings, 'arrow_radius', 50, 0, 50);
        $arrowBorderWidth = $this->number($settings, 'arrow_border_width', 1, 0, 10);
        $arrowOffset = $this->number($settings, 'arrow_offset', 12, 0, 120);
        $arrowVertical = $this->number($settings, 'arrow_vertical', 50, 0, 100);
        $arrowGap = $this->number($settings, 'arrow_gap', 8, 0, 60);
        $headingGap = $this->number($settings, 'heading_gap', 16, 0, 80);
        $bulletSize = $this->number($settings, 'bullet_size', 8, 4, 30);
        $activeWidth = $this->number($settings, 'bullet_active_width', 22, 4, 80);
        $bulletGap = $this->number($settings, 'bullet_gap', 6, 0, 30);
        $paginationGap = $this->number($settings, 'pagination_gap', 14, 0, 80);
        $height = $settings['height'] ?? '';
        $height = is_numeric($height) ? max(160, min(1200, (int) $height)) : ($direction === 'vertical' ? 420 : 0);
        $arrowBackground = $this->color($settings['arrow_background'] ?? '', '#ffffff');
        $arrowColor = $this->color($settings['arrow_color'] ?? '', '#0f172a');
        $arrowBorder = $this->color($settings['arrow_border'] ?? '', '#e2e8f0');
        $hoverBackground = $this->color($settings['arrow_hover_background'] ?? '', '#f0fdfa');
        $hoverColor = $this->color($settings['arrow_hover_color'] ?? '', '#0f766e');
        $hoverBorder = $this->color($settings['arrow_hover_border'] ?? '', '#18b7a5');
        $bulletColor = $this->color($settings['bullet_color'] ?? '', '#cbd5e1');
        $activeColor = $this->color($settings['bullet_active_color'] ?? '', '#18b7a5');
        $paginationPosition = (string) ($settings['pagination_position'] ?? 'below');
        $arrowPosition = (string) ($settings['arrow_position'] ?? 'inside');
        $headingAlign = $this->choice($settings['heading_align'] ?? '', ['start', 'center', 'end'], 'start');

        // The slider no longer clips its own box: a free arrow may sit outside
        // it. Only the track (where the slides live) is clipped.
        $css = $id.'{position:relative}';
        $css .= $id.' > .swiper{overflow:hidden}';
        $css .= $id.' .pb-slider-header{display:flex;align-items:center;gap:12px;margin-bottom:'.$headingGap.'px}';
        $css .= $id.' .pb-slider-heading{min-width:0;flex:1;margin:0;text-align:'.$headingAlign.'}';
        $css .= $id.' .pb-slider-header .pb-slider-arrows{margin-inline-start:auto}';
        $css .= $id.' .swiper-wrapper{align-items:stretch}';
        $css .= $id.' .swiper-slide{height:auto}';
        $css .= $id.' .pb-dynamic-slider-card{height:100%}';

        if ($height > 0) {
            $css .= $id.' .swiper{height:'.$height.'px}';
        }

        $css .= $id.' .pb-slider-arrow{display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto;width:'.$arrowSize.'px;height:'.$arrowSize.'px;border-radius:'.$arrowRadius.'%;background:'.$arrowBackground.';color:'.$arrowColor.';border:'.$arrowBorderWidth.'px solid '.$arrowBorder.';font-size:'.$iconSize.'px;line-height:1;transition:background-color .2s,color .2s,border-color .2s,transform .2s}';
        $css .= $id.' .pb-slider-arrow:after{content:none!important}';
        $css .= $id.' .pb-slider-arrow i{font-size:'.$iconSize.'px;line-height:1;pointer-events:none}';
        $css .= $id.' .pb-slider-arrow:not(.swiper-button-disabled):hover{background:'.$hoverBackground.';color:'.$hoverColor.';border-color:'.$hoverBorder.';transform:scale(1.1)}';

        if ($arrowPosition === 'free') {
            $css .= $id.' .pb-slider-arrows{display:contents}';
            $css .= $this->freeArrow($id, 'prev', $settings);
            $css .= $this->freeArrow($id, 'next', $settings);
            // A free arrow is positioned by its centre; the shared hover lift
            // must keep that centring or the arrow jumps out of place.
            $css .= $id.' .pb-slider-arrow:not(.swiper-button-disabled):hover{transform:translate(-50%,-50%) scale(1.1)}';
        } elseif ($arrowPosition === 'inside') {
            $css .= $id.' .pb-slider-arrows{display:contents}';
            $css .= $id.' .pb-slider-arrow{position:absolute;top:'.$arrowVertical.'%;bottom:auto;z-index:20;transform:translateY(-50%);margin:0}';
            $css .= $id.' .pb-slider-prev{inset-inline-start:'.$arrowOffset.'px;inset-inline-end:auto}';
            $css .= $id.' .pb-slider-next{inset-inline-end:'.$arrowOffset.'px;inset-inline-start:auto}';
        } else {
            $alignment = $arrowPosition === 'header' ? 'flex-end' : $this->choice($settings['arrow_align'] ?? '', ['start', 'center', 'end', 'between'], 'center');
            $justify = ['start' => 'flex-start', 'center' => 'center', 'end' => 'flex-end', 'between' => 'space-between', 'flex-end' => 'flex-end'][$alignment];
            $margin = $arrowPosition === 'header' ? '0' : $paginationGap.'px 0 0';
            $css .= $id.' .pb-slider-arrows{display:flex;align-items:center;justify-content:'.$justify.';gap:'.$arrowGap.'px;margin:'.$margin.'}';
            $css .= $id.' .pb-slider-arrow{position:static;inset:auto;transform:none;margin:0}';
        }

        $css .= $this->arrowOverrides($id, 'prev', $settings);
        $css .= $this->arrowOverrides($id, 'next', $settings);

        $css .= $id.' .swiper-pagination-bullet{width:'.$bulletSize.'px;height:'.$bulletSize.'px;background:'.$bulletColor.';opacity:1;margin-inline:'.$bulletGap.'px!important}';
        $css .= $id.' .swiper-pagination-bullet-active{width:'.$activeWidth.'px;border-radius:999px;background:'.$activeColor.'}';
        $css .= $id.' .swiper-pagination-progressbar{background:'.$bulletColor.'}';
        $css .= $id.' .swiper-pagination-progressbar-fill{background:'.$activeColor.'}';
        $css .= $id.' .swiper-pagination-fraction{color:'.$activeColor.'}';
        $css .= $id.' .swiper-scrollbar{background:'.$bulletColor.'}';
        $css .= $id.' .swiper-scrollbar-drag{background:'.$activeColor.'}';

        if ($paginationPosition === 'inside') {
            $css .= $id.' .pb-slider-pagination{position:absolute;bottom:14px;z-index:20}';
        } elseif ($paginationPosition === 'top') {
            $css .= $id.' .pb-slider-pagination{position:absolute;top:14px;bottom:auto;z-index:20}';
        } else {
            $css .= $id.' .pb-slider-pagination{position:static;margin-top:'.$paginationGap.'px}';
            $css .= $id.' .pb-slider-scrollbar.swiper-scrollbar-horizontal{position:relative;inset:auto;width:100%;margin-top:8px}';
        }

        if (empty($settings['arrows_mobile'])) {
            $css .= '@media(max-width:640px){'.$id.' .pb-slider-arrow{display:none}}';
        }

        return $css;
    }

    /**
     * A free arrow keeps its own coordinate, unit and identifier, so it can be
     * placed at any point — including negative values that put it outside the
     * slider box. The point is the centre of the arrow.
     */
    private function freeArrow(string $id, string $direction, array $settings): string
    {
        $unit = ($settings[$direction.'_unit'] ?? '%') === 'px' ? 'px' : '%';
        $x = $this->coordinate($settings, $direction.'_x', $direction === 'prev' ? 90 : 10);
        $y = $this->coordinate($settings, $direction.'_y', 50);

        return $id.' .pb-slider-'.$direction.'{position:absolute;left:'.$x.$unit.';right:auto;top:'.$y.$unit.';bottom:auto;z-index:30;transform:translate(-50%,-50%);margin:0}';
    }

    /**
     * Optional per-arrow overrides: an empty value means "inherit the shared
     * arrow style".
     */
    private function arrowOverrides(string $id, string $direction, array $settings): string
    {
        $rules = [];
        $size = $this->optionalNumber($settings, $direction.'_size', 8, 200);

        if ($size !== null) {
            $rules[] = 'width:'.$size.'px';
            $rules[] = 'height:'.$size.'px';
        }

        $radius = $this->optionalNumber($settings, $direction.'_radius', 0, 50);

        if ($radius !== null) {
            $rules[] = 'border-radius:'.$radius.'%';
        }

        foreach (['background' => 'background', 'color' => 'color', 'border' => 'border-color'] as $key => $property) {
            $value = $this->optionalColor($settings[$direction.'_'.$key] ?? '');

            if ($value !== null) {
                $rules[] = $property.':'.$value;
            }
        }

        $css = $rules === [] ? '' : $id.' .pb-slider-'.$direction.'{'.implode(';', $rules).'}';
        $iconSize = $this->optionalNumber($settings, $direction.'_icon_size', 8, 80);

        if ($iconSize !== null) {
            $css .= $id.' .pb-slider-'.$direction.' i{font-size:'.$iconSize.'px}';
        }

        return $css;
    }

    private function coordinate(array $settings, string $key, int $default): int
    {
        $value = $settings[$key] ?? $default;

        return is_numeric($value) ? max(-2000, min(2000, (int) round((float) $value))) : $default;
    }

    private function optionalNumber(array $settings, string $key, int $min, int $max): ?int
    {
        $value = $settings[$key] ?? '';

        return is_numeric($value) ? max($min, min($max, (int) round((float) $value))) : null;
    }

    private function optionalColor(mixed $value): ?string
    {
        $value = (string) $value;

        return preg_match('/^#[0-9a-fA-F]{6}$/', $value) === 1 ? $value : null;
    }

    private function number(array $settings, string $key, int $default, int $min, int $max): int
    {
        $value = $settings[$key] ?? $default;

        return is_numeric($value) ? max($min, min($max, (int) $value)) : $default;
    }

    private function color(mixed $value, string $fallback): string
    {
        $value = (string) $value;

        return preg_match('/^#[0-9a-fA-F]{6}$/', $value) ? $value : $fallback;
    }

    private function choice(mixed $value, array $allowed, string $fallback): string
    {
        return in_array($value, $allowed, true) ? $value : $fallback;
    }
}
