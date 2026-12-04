<?php

namespace Elearnac\PageBuilder\Livewire\Components;

use Elearnac\PageBuilder\ComponentRegistry;
use Elearnac\PageBuilder\Services\DynamicSliderAppearance;
use Elearnac\PageBuilder\Services\DynamicSliderData;
use Elearnac\PageBuilder\Services\ResponsiveSettings;
use Elearnac\PageBuilder\Services\StyleCompiler;
use Elearnac\PageBuilder\Support\ElementAttributes;
use Elearnac\PageBuilder\Support\FontAwesomeIcon;
use Elearnac\PageBuilder\Support\SwiperOptions;
use Elearnac\PageBuilder\Support\TailwindCatalog;

class DynamicSliderBlock extends UniversalBlock
{
    public function render()
    {
        $defaults = app(ComponentRegistry::class)->defaults('dynamic-slider');
        $settings = app(ResponsiveSettings::class)->resolve(
            array_replace($defaults, $this->settings),
            $this->device
        );
        $items = app(DynamicSliderData::class)->items($settings);
        $id = 'pb-dynamic-slider-'.trim((string) preg_replace('/[^a-zA-Z0-9_-]/', '-', $this->path), '-');
        $id = $id === 'pb-dynamic-slider-' ? 'pb-dynamic-slider-'.substr(md5(json_encode($settings)), 0, 8) : $id;
        $id = $this->sliderIdentifier($settings, $id);
        $appearance = (array) ($settings['appearance'] ?? []);
        $previousArrowId = $this->arrowIdentifier($appearance, 'prev', $id.'-prev');
        $nextArrowId = $this->arrowIdentifier($appearance, 'next', $id.'-next');
        $arrowTargetsJson = $this->arrowTargetsJson($appearance);
        $swiper = SwiperOptions::make((array) ($settings['swiper'] ?? []), $id, $items->count());
        $swiper = $this->bindArrowIdentifiers($swiper, $previousArrowId, $nextArrowId);
        $isRtl = app()->getLocale() === 'fa' || (request()->header('X-Direction') ?? '') === 'rtl';
        $appearanceCss = app(DynamicSliderAppearance::class)->css($id, $appearance, (string) ($swiper['direction'] ?? 'horizontal'));
        $arrowPosition = (string) ($appearance['arrow_position'] ?? 'inside');
        $arrowPosition = in_array($arrowPosition, ['inside', 'below', 'header', 'free'], true) ? $arrowPosition : 'inside';
        $headingTag = (string) ($settings['heading_level'] ?? 'h2');
        $headingTag = in_array($headingTag, ['h2', 'h3', 'h4', 'p'], true) ? $headingTag : 'h2';

        $prevIcon = $this->arrowIcon($appearance, (array) ($defaults['appearance'] ?? []), 'prev', $isRtl);
        $nextIcon = $this->arrowIcon($appearance, (array) ($defaults['appearance'] ?? []), 'next', $isRtl);

        return view('page-builder::components.universal.dynamic-slider', [
            'settings' => $settings,
            'items' => $items,
            'sliderId' => $id,
            'swiper' => $swiper,
            'appearance' => $appearance,
            'appearanceCss' => $appearanceCss,
            'arrowPosition' => $arrowPosition,
            'headingTag' => $headingTag,
            'previousIcon' => $prevIcon,
            'nextIcon' => $nextIcon,
            'previousArrowId' => $previousArrowId,
            'nextArrowId' => $nextArrowId,
            'arrowTargetsJson' => $arrowTargetsJson,
            'isRtl' => $isRtl,
            'card' => (array) ($settings['card'] ?? []),
            'pricing' => (array) ($settings['pricing'] ?? []),
            'classes' => app(TailwindCatalog::class)->classes($settings),
            'style' => app(StyleCompiler::class)->variables($this->settings, $this->device),
            'editable' => $this->editable,
            'spaLinks' => ! $this->editable && ($settings['link_navigation'] ?? 'reload') === 'spa',
            'path' => $this->path,
            'device' => $this->device,
        ]);
    }

    /**
     * An administrator may give the slider its own stable identifier so an
     * icon placed anywhere else on the page can control it.
     */
    private function sliderIdentifier(array $settings, string $fallback): string
    {
        $identifier = $this->sanitizeIdentifier($settings['slider_key'] ?? '');

        return $identifier !== '' ? $identifier : $fallback;
    }

    private function arrowIdentifier(array $appearance, string $direction, string $fallback): string
    {
        $identifier = $this->sanitizeIdentifier($appearance[$direction.'_id'] ?? '');

        return $identifier !== '' ? $identifier : $fallback;
    }

    /**
     * An external element (an icon, a button, a heading — anything that owns
     * an HTML id) is connected to one arrow by that id; the runtime tags it so
     * the delegated click handler fires. The id is normalized exactly like the
     * id rendered on the element, so a value pasted with a stray space still
     * connects.
     */
    private function arrowTargetsJson(array $appearance): string
    {
        $targets = [
            'prev' => ElementAttributes::normalizeId((string) ($appearance['prev_target'] ?? '')),
            'next' => ElementAttributes::normalizeId((string) ($appearance['next_target'] ?? '')),
        ];

        if ($targets['prev'] === '' && $targets['next'] === '') {
            return '';
        }

        return (string) json_encode($targets);
    }

    private function sanitizeIdentifier(mixed $value): string
    {
        return trim((string) preg_replace('/[^a-zA-Z0-9_-]/', '-', trim((string) $value)), '-');
    }

    /**
     * Swiper has to look the arrows up by their identifier, not by a class.
     *
     * @param  array<string, mixed>  $swiper
     * @return array<string, mixed>
     */
    private function bindArrowIdentifiers(array $swiper, string $previousArrowId, string $nextArrowId): array
    {
        if (! isset($swiper['navigation']['prevEl'], $swiper['navigation']['nextEl'])) {
            return $swiper;
        }

        $swiper['navigation']['prevEl'] = '#'.$previousArrowId;
        $swiper['navigation']['nextEl'] = '#'.$nextArrowId;

        return $swiper;
    }

    /**
     * A direction-specific icon wins only when it was actually customised;
     * the registry defaults always carry an RTL pair, so treating them as an
     * override would ignore every custom primary icon in Persian pages.
     */
    private function arrowIcon(array $appearance, array $defaults, string $direction, bool $isRtl): string
    {
        $primary = (string) ($appearance[$direction.'_icon'] ?? $defaults[$direction.'_icon'] ?? '');
        $rtl = $appearance[$direction.'_icon_rtl'] ?? null;
        $rtlDefault = $defaults[$direction.'_icon_rtl'] ?? null;

        if ($isRtl && is_string($rtl) && $rtl !== '' && $rtl !== $rtlDefault) {
            return FontAwesomeIcon::normalize($rtl);
        }

        return FontAwesomeIcon::normalize($primary);
    }
}
