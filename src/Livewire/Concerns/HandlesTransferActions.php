<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Livewire\Concerns;

use Elearnac\PageBuilder\Services\Builder\EditorState;

/**
 * Thin Livewire entry points for templates, clipboard, import/export and page clearing.
 */
trait HandlesTransferActions
{
    public function applyTemplate(string $key): void
    {
        $error = $this->run(fn (EditorState $state) => $this->transfer->applyTemplate($state, $key));

        if ($error !== null) {
            $this->addError('template', $error);

            return;
        }

        $this->resetErrorBag();
    }

    public function copyBlock(): void
    {
        $block = $this->run(fn (EditorState $state) => $this->transfer->copyBlock($state));

        if ($block !== null) {
            $this->clipboard = $block;
        }
    }

    public function pasteBlock(): void
    {
        $error = $this->run(fn (EditorState $state) => $this->transfer->pasteBlock($state, $this->clipboard));

        if ($error !== null) {
            $this->addError('clipboard', $error);

            return;
        }

        $this->resetErrorBag();
    }

    public function prepareExport(): void
    {
        $this->exportText = (string) $this->run(fn (EditorState $state) => $this->transfer->prepareExport($state));
    }

    public function importDocument(): void
    {
        $error = $this->run(fn (EditorState $state) => $this->transfer->importDocument($state, $this->importText));

        if ($error !== null) {
            $this->addError('importText', $error);

            return;
        }

        $this->importText = '';
        $this->resetErrorBag();
    }

    public function clearPage(): void
    {
        $this->run(fn (EditorState $state) => $this->transfer->clearPage($state));
    }

    public function toggleDevice(string $path, string $device): void
    {
        $this->run(fn (EditorState $state) => $this->transfer->toggleDevice($state, $path, $device));
    }
}
