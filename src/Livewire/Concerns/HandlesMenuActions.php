<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Livewire\Concerns;

use Elearnac\PageBuilder\Services\Builder\EditorState;

/**
 * Thin Livewire entry points for menu items and interactions.
 */
trait HandlesMenuActions
{
    public function addMenuItem(): void
    {
        $this->run(fn (EditorState $state) => $this->menus->addMenuItem($state));
    }

    public function removeMenuItem(int $index): void
    {
        $this->run(fn (EditorState $state) => $this->menus->removeMenuItem($state, $index));
    }

    public function indentMenuItem(int $index): void
    {
        $this->run(fn (EditorState $state) => $this->menus->indentMenuItem($state, $index));
    }

    public function outdentMenuItem(int $index): void
    {
        $this->run(fn (EditorState $state) => $this->menus->outdentMenuItem($state, $index));
    }

    public function addInteraction(): void
    {
        $this->run(fn (EditorState $state) => $this->menus->addInteraction($state));
    }

    public function removeInteraction(int $index): void
    {
        $this->run(fn (EditorState $state) => $this->menus->removeInteraction($state, $index));
    }
}
