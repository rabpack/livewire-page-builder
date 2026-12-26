<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Livewire\Concerns;

use Elearnac\PageBuilder\Services\Builder\EditorState;

/**
 * Thin Livewire entry points for block operations.
 */
trait HandlesBlockActions
{
    public function dropBlock(string $type, int $index, string $parent = '', ?array $position = null, ?int $tab = null): void
    {
        $this->run(fn (EditorState $state) => $this->operations->dropBlock($state, $type, $index, $parent, $position, $tab));
    }

    public function nudgeCanvasPosition(string $axis, float $delta): void
    {
        $this->run(fn (EditorState $state) => $this->canvas->nudgeCanvasPosition($state, $axis, $delta));
    }

    public function setCanvasPlacement(string $placement): void
    {
        $this->run(fn (EditorState $state) => $this->canvas->setCanvasPlacement($state, $placement));
    }

    public function moveCanvasChild(string $path, float $x, float $y, string $unit = '%'): void
    {
        if ($this->run(fn (EditorState $state) => $this->canvas->moveCanvasChild($state, $path, $x, $y, $unit))) {
            $this->dispatch('pb-selected', path: $path);
        }
    }

    public function resizeCanvasChild(string $path, float $width, float $height): void
    {
        if ($this->run(fn (EditorState $state) => $this->canvas->resizeCanvasChild($state, $path, $width, $height))) {
            $this->dispatch('pb-selected', path: $path);
        }
    }

    public function resetCanvasPosition(): void
    {
        $this->run(fn (EditorState $state) => $this->canvas->resetCanvasPosition($state));
    }

    public function addBlock(string $type, ?string $parent = null): void
    {
        $this->run(fn (EditorState $state) => $this->operations->addBlock($state, $type, $parent));
    }

    public function addReadyColumns(string $path): void
    {
        $this->run(fn (EditorState $state) => $this->operations->addReadyColumns($state, $path));
    }

    public function selectBlock(string $path): void
    {
        if ($this->run(fn (EditorState $state) => $this->operations->selectBlock($state, $path))) {
            $this->dispatch('pb-selected', path: $path);
        }
    }

    public function deselect(): void
    {
        $this->run(fn (EditorState $state) => $this->operations->deselect($state));
        $this->dispatch('pb-selected', path: '');
    }

    public function selectRelative(int $delta): void
    {
        if ($this->run(fn (EditorState $state) => $this->operations->selectRelative($state, $delta))) {
            $this->dispatch('pb-selected', path: (string) $this->selected);
        }
    }

    public function removeBlock(string $path): void
    {
        $this->run(fn (EditorState $state) => $this->operations->removeBlock($state, $path));
    }

    public function moveBlock(string $path, int $direction): void
    {
        $this->run(fn (EditorState $state) => $this->operations->moveBlock($state, $path, $direction));
    }

    public function duplicateBlock(string $path): void
    {
        $this->run(fn (EditorState $state) => $this->operations->duplicateBlock($state, $path));
    }

    public function moveBlockTo(string $from, string $parent, int $index): ?string
    {
        return $this->run(fn (EditorState $state) => $this->operations->moveBlockTo($state, $from, $parent, $index));
    }

    public function toggleBlockVisibility(string $path): void
    {
        $this->run(fn (EditorState $state) => $this->operations->toggleBlockVisibility($state, $path));
    }

    public function renameBlock(string $path, string $label): void
    {
        $this->run(fn (EditorState $state) => $this->operations->renameBlock($state, $path, $label));
    }

    public function moveLayer(string $from, string $to, string $place): void
    {
        $this->run(fn (EditorState $state) => $this->operations->moveLayer($state, $from, $to, $place));
    }

    public function updateInlineValue(string $path, string $key, string $value): void
    {
        $this->run(fn (EditorState $state) => $this->operations->updateInlineValue($state, $path, $key, $value));
    }
}
