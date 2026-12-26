<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Livewire\Concerns;

use Elearnac\PageBuilder\Services\Builder\EditorState;
use Livewire\Attributes\On;

/**
 * Thin Livewire entry points for media, file and upload fields.
 */
trait HandlesMediaActions
{
    public function setFileKey(string $key): void
    {
        $this->run(fn (EditorState $state) => $this->media->setFileKey($state, $key));
    }

    #[On('pb-file')]
    public function selectFile(array $data): void
    {
        $this->run(fn (EditorState $state) => $this->media->selectFile($state, $data));
    }

    #[On('pb-remove-file')]
    public function removeSelectedFile(int $id): void
    {
        $this->run(fn (EditorState $state) => $this->media->removeSelectedFile($state, $id));
    }

    public function removeImage(int $index, ?string $key = null): void
    {
        $this->run(fn (EditorState $state) => $this->media->removeImage($state, $index, $key));
    }

    public function setSliderItemImage(int $index): void
    {
        if ($this->run(fn (EditorState $state) => $this->media->setSliderItemImage($state, $index))) {
            $this->dispatch('pb-open-file-manager');
        }
    }

    public function removeSliderItemImage(int $index): void
    {
        $this->run(fn (EditorState $state) => $this->media->removeSliderItemImage($state, $index));
    }

    #[On('pb-field-set')]
    public function setUploadedField(string $block, string $key, string $value): void
    {
        $this->run(fn (EditorState $state) => $this->media->setUploadedField($state, $block, $key, $value));
    }
}
