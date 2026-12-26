<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Livewire\Concerns;

use Elearnac\PageBuilder\Services\Builder\EditorState;

/**
 * Thin Livewire entry points for preview devices and panel targets.
 */
trait HandlesDeviceActions
{
    public function setDevice(string $device): void
    {
        $this->run(fn (EditorState $state) => $this->devices->setDevice($state, $device));
    }

    public function setDesignDevice(string $device): void
    {
        $this->run(fn (EditorState $state) => $this->devices->setDesignDevice($state, $device));
    }

    public function setAddTarget(string $path, ?int $tab = null): void
    {
        $this->run(fn (EditorState $state) => $this->devices->setAddTarget($state, $path, $tab));
    }

    public function clearAddTarget(): void
    {
        $this->run(fn (EditorState $state) => $this->devices->clearAddTarget($state));
    }

    public function canHaveChildren(string $type): bool
    {
        return $this->devices->canHaveChildren($type);
    }
}
