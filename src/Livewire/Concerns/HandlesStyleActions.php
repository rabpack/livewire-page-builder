<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Livewire\Concerns;

use Elearnac\PageBuilder\Services\Builder\EditorState;

/**
 * Thin Livewire entry points for block styles and design tokens.
 */
trait HandlesStyleActions
{
    public function addStyleItem(string $path): void
    {
        $this->run(fn (EditorState $state) => $this->styles->addStyleItem($state, $path));
    }

    public function setStyleMode(string $mode): void
    {
        if (! in_array($mode, ['light', 'dark'], true)) {
            return;
        }

        $this->styleMode = $mode;
    }

    public function setStyleValue(string $path, string $property, string $device, string $mode, string $value, string $unit = ''): void
    {
        $this->run(fn (EditorState $state) => $this->styles->setStyleValue($state, $path, $property, $device, $mode, $value, $unit));
    }

    public function clearStyleValue(string $path, string $property, string $device): void
    {
        $this->run(fn (EditorState $state) => $this->styles->clearStyleValue($state, $path, $property, $device));
    }

    public function removeStyleItem(string $path, int $index): void
    {
        $this->run(fn (EditorState $state) => $this->styles->removeStyleItem($state, $path, $index));
    }

    public function setStyleProperty(string $path, int $index, string $property): void
    {
        $this->run(fn (EditorState $state) => $this->styles->setStyleProperty($state, $path, $index, $property));
    }

    public function setStylePreset(string $path, int $index, string $preset): void
    {
        $this->run(fn (EditorState $state) => $this->styles->setStylePreset($state, $path, $index, $preset));
    }

    public function setTokenValue(string $type, string $id, string $field, mixed $value): void
    {
        $this->run(fn (EditorState $state) => $this->styles->setTokenValue($state, $type, $id, $field, $value));
    }

    public function addToken(string $type): void
    {
        $this->run(fn (EditorState $state) => $this->styles->addToken($state, $type));
    }

    public function removeToken(string $type, string $id): void
    {
        $this->run(fn (EditorState $state) => $this->styles->removeToken($state, $type, $id));
    }
}
