<?php

namespace Elearnac\PageBuilder\Livewire\Components;

use Elearnac\PageBuilder\Services\SliderPromo;
use Livewire\Attributes\On;

/**
 * «اسلایدر ویژه» — the dynamic slider plus a time-boxed discount. Every
 * designer of the dynamic slider (card, pricing, swiper, arrows, appearance)
 * is inherited; only the discount state is added for the view to banner and
 * for the price partial to apply.
 */
class SpecialSliderBlock extends DynamicSliderBlock
{
    /**
     * The countdown script reports a zeroed clock; re-render so the phase
     * flips (blur in, blur out, discount on, «پایان یافت») server-side.
     * Livewire spreads the JS payload, so accept both the named and the
     * positional shape of `{ componentId, phase }`.
     */
    #[On('pb-special-slider-elapsed')]
    public function refreshPhase($componentId = null, $phase = null): void
    {
        if ($componentId !== null && $componentId !== $this->getId()) {
            return;
        }

        $this->dispatch('pb-special-slider-phase-changed');
    }

    public function render()
    {
        $data = parent::render()->getData();
        $data['promo'] = app(SliderPromo::class)->resolve($this->settings);

        return view('page-builder::components.universal.special-slider', $data);
    }
}
