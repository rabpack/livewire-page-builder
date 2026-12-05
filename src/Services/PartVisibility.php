<?php

namespace Elearnac\PageBuilder\Services;

/**
 * Per-device hiding of the parts inside a widget (the video and audio players).
 *
 * A per-device value lives in `settings.responsive.{device}.mobile_hide`, but a
 * published page is always rendered for the desktop device — so the value has
 * to reach the browser as CSS. Each device is a cumulative `max-width` query
 * (the same shape ResponsiveStyles uses): a part hidden on the tablet is hidden
 * on the phone too.
 */
final class PartVisibility
{
    /** @var array<string, string> device => media query */
    public const BREAKPOINTS = [
        'tablet' => 'max-width:1024px',
        'mobile' => 'max-width:640px',
    ];

    /**
     * The ticked parts per device, reduced to the keys the widget actually
     * renders — a stale or hand-edited document can name anything.
     *
     * @param  array<string, string>  $allowed
     * @return array<string, list<string>>
     */
    public function lists(array $settings, array $allowed): array
    {
        $lists = [];

        foreach (array_keys(self::BREAKPOINTS) as $device) {
            $value = data_get($settings, 'responsive.'.$device.'.mobile_hide', []);
            $lists[$device] = array_values(array_intersect($allowed, array_filter((array) $value, 'is_string')));
        }

        return $lists;
    }

    /**
     * Space separated list for the widget's own `data-…-hide-{device}` attribute.
     *
     * @param  array<string, list<string>>  $lists
     */
    public function attribute(array $lists, string $device): string
    {
        return implode(' ', $lists[$device] ?? []);
    }

    /**
     * One `display:none` rule per ticked part, scoped to the widget root.
     *
     * @param  array<string, list<string>>  $lists
     * @param  array<string, string>  $selectors  part key => CSS selector
     */
    public function css(array $lists, array $selectors, string $attribute): string
    {
        $css = '';

        foreach ($lists as $device => $parts) {
            $query = self::BREAKPOINTS[$device] ?? null;

            if ($query === null) {
                continue;
            }

            foreach ($parts as $part) {
                if (! isset($selectors[$part])) {
                    continue;
                }

                $rule = '['.$attribute.'-hide-'.$device.'~="'.$part.'"] '.$selectors[$part].'{display:none!important}';
                $css .= '@media('.$query.'){' . $rule . '}';
            }
        }

        return $css;
    }

    /**
     * The builder preview is rendered at desktop width, so a media query would
     * not fire while the designer is editing the mobile device. This applies
     * the previewed device's own list directly, no viewport involved.
     *
     * @param  list<string>  $parts
     * @param  array<string, string>  $selectors
     */
    public function previewCss(array $parts, array $selectors, string $attribute): string
    {
        $css = '';

        foreach ($parts as $part) {
            if (! isset($selectors[$part])) {
                continue;
            }

            $css .= '['.$attribute.'-hide-preview~="'.$part.'"] '.$selectors[$part].'{display:none!important}';
        }

        return $css;
    }
}
