<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Livewire\Concerns;

use Elearnac\PageBuilder\Services\Builder\EditorState;

/**
 * Thin Livewire entry points for form fields, repeaters and tables.
 */
trait HandlesFormActions
{
    public function tableAction(string $action, int $index = 0): void
    {
        $this->run(fn (EditorState $state) => $this->transfer->tableAction($state, $action, $index));
    }

    public function addRepeaterItem(string $key): void
    {
        $this->run(fn (EditorState $state) => $this->forms->addRepeaterItem($state, $key));
    }

    public function removeRepeaterItem(string $key, int $index): void
    {
        $this->run(fn (EditorState $state) => $this->forms->removeRepeaterItem($state, $key, $index));
    }

    public function addFormField(string $type = 'text'): void
    {
        $index = $this->run(fn (EditorState $state) => $this->forms->addFormField($state, $type));

        if ($index !== null) {
            $this->dispatch('pb-form-field-added', index: $index);
        }
    }

    public function removeFormField(int $index): void
    {
        $this->run(fn (EditorState $state) => $this->forms->removeFormField($state, $index));
    }

    public function duplicateFormField(int $index): void
    {
        $this->run(fn (EditorState $state) => $this->forms->duplicateFormField($state, $index));
    }

    public function moveFormField(int $index, int $direction): void
    {
        $this->run(fn (EditorState $state) => $this->forms->moveFormField($state, $index, $direction));
    }

    public function changeFormFieldType(int $index, string $type): void
    {
        $this->run(fn (EditorState $state) => $this->forms->changeFormFieldType($state, $index, $type));
    }

    public function addFormOption(int $index): void
    {
        $this->run(fn (EditorState $state) => $this->forms->addFormOption($state, $index));
    }

    public function removeFormOption(int $index, int $optionIndex): void
    {
        $this->run(fn (EditorState $state) => $this->forms->removeFormOption($state, $index, $optionIndex));
    }

    public function clearFormFields(): void
    {
        $this->run(fn (EditorState $state) => $this->forms->clearFormFields($state));
    }

    public function resetFormFieldStyles(int $index): void
    {
        $this->run(fn (EditorState $state) => $this->forms->resetFormFieldStyles($state, $index));
    }
}
