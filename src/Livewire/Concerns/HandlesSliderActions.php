<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Livewire\Concerns;

use Elearnac\PageBuilder\Services\Builder\EditorState;

/**
 * Thin Livewire entry points for dynamic slider card appearance.
 */
trait HandlesSliderActions
{
    public function addSliderCardElement(string $type, string $parent, int $index = PHP_INT_MAX): void
    {
        $this->run(fn (EditorState $state) => $this->sliders->addSliderCardElement($state, $type, $parent, $index));
    }

    public function resetSliderAppearanceValue(string $key): void
    {
        $this->run(fn (EditorState $state) => $this->sliders->resetSliderAppearanceValue($state, $key));
    }

    public function applySliderCardPreset(string $preset): void
    {
        $this->run(fn (EditorState $state) => $this->sliders->applySliderCardPreset($state, $preset));
    }
}
