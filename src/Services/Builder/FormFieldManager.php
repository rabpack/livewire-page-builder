<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Services\Builder;

use Elearnac\PageBuilder\ComponentRegistry;
use Elearnac\PageBuilder\Services\DocumentTree;
use Elearnac\PageBuilder\Support\FormFieldCatalog;
use Elearnac\PageBuilder\Support\FormSchema;

/**
 * Visual form-field editor operations: fields, options, styles, repeaters and
 * filter-tab child remapping.
 */
final class FormFieldManager
{
    public function __construct(
        private readonly ComponentRegistry $registry,
        private readonly DocumentTree $tree,
        private readonly PagePersistence $persistence,
    ) {
    }

    public function addFormField(EditorState $state, string $type = 'text'): ?int
    {
        if ($state->selected === null) {
            return null;
        }

        $path = $state->selected.'.settings.fields';
        $fields = array_values((array) $this->tree->value($state->document, $path, []));
        $fields[] = FormFieldCatalog::defaults($type, $this->uniqueFieldName('field_'.(count($fields) + 1), $fields, ''));
        $this->tree->setValue($state->document, $path, $fields);
        $this->persistence->save($state);

        return count($fields) - 1;
    }

    public function removeFormField(EditorState $state, int $index): void
    {
        $this->removeRepeaterItem($state, 'fields', $index);
    }

    public function duplicateFormField(EditorState $state, int $index): void
    {
        $fields = $this->formFields($state);
        if (! isset($fields[$index])) {
            return;
        }

        $copy = $fields[$index];
        $copy['label'] = trim((string) ($copy['label'] ?? '')).' (کپی)';
        $copy['name'] = $this->uniqueFieldName((string) ($copy['name'] ?? 'field'), $fields);
        $fields[] = $copy;
        $this->storeFormFields($state, $fields);
    }

    public function moveFormField(EditorState $state, int $index, int $direction): void
    {
        $fields = $this->formFields($state);
        $target = $index + ($direction < 0 ? -1 : 1);

        if (! isset($fields[$index], $fields[$target])) {
            return;
        }

        [$fields[$index], $fields[$target]] = [$fields[$target], $fields[$index]];
        $this->storeFormFields($state, $fields);
    }

    public function changeFormFieldType(EditorState $state, int $index, string $type): void
    {
        $fields = $this->formFields($state);
        if (! isset($fields[$index]) || ! array_key_exists($type, FormFieldCatalog::types())) {
            return;
        }

        $current = $fields[$index];
        $previousType = (string) ($current['type'] ?? 'text');
        $field = FormFieldCatalog::defaults($type, (string) ($current['name'] ?? ''));

        foreach (['name', 'required', 'disabled', 'readonly', 'width', 'help_text', 'placeholder', 'default_value'] as $keep) {
            if (array_key_exists($keep, $current)) {
                $field[$keep] = $current[$keep];
            }
        }

        $modifiedLabel = trim((string) ($current['label'] ?? '')) !== ''
            && trim((string) $current['label']) !== FormFieldCatalog::label($previousType);

        if ($modifiedLabel) {
            $field['label'] = $current['label'];
        }

        if (FormFieldCatalog::isChoice($type) && ! empty($current['options'])) {
            $field['options'] = $current['options'];
        }

        $fields[$index] = $field;
        $this->storeFormFields($state, $fields);
    }

    public function addFormOption(EditorState $state, int $index): void
    {
        $fields = $this->formFields($state);
        if (! isset($fields[$index])) {
            return;
        }

        $options = array_values((array) ($fields[$index]['options'] ?? []));
        $number = count($options) + 1;
        $options[] = [
            'value' => $this->uniqueOptionValue('option_'.$number, $options),
            'label' => 'گزینه '.$number,
            'selected' => false,
            'disabled' => false,
        ];
        $fields[$index]['options'] = $options;
        $this->storeFormFields($state, $fields);
    }

    public function removeFormOption(EditorState $state, int $index, int $optionIndex): void
    {
        $fields = $this->formFields($state);
        if (! isset($fields[$index])) {
            return;
        }

        $options = array_values((array) ($fields[$index]['options'] ?? []));
        unset($options[$optionIndex]);
        $fields[$index]['options'] = array_values($options);
        $this->storeFormFields($state, $fields);
    }

    public function clearFormFields(EditorState $state): void
    {
        $this->storeFormFields($state, []);
    }

    public function resetFormFieldStyles(EditorState $state, int $index): void
    {
        $fields = $this->formFields($state);
        if (! isset($fields[$index])) {
            return;
        }

        foreach (FormSchema::STYLE_KEYS as $key) {
            $fields[$index][$key] = FormSchema::DEFAULTS[$key] ?? '';
        }
        $this->storeFormFields($state, $fields);
    }

    /** @return array<int, array<string, mixed>> */
    public function formFields(EditorState $state): array
    {
        if ($state->selected === null) {
            return [];
        }

        return array_values((array) $this->tree->value($state->document, $state->selected.'.settings.fields', []));
    }

    public function storeFormFields(EditorState $state, array $fields): void
    {
        if ($state->selected === null) {
            return;
        }

        $this->tree->setValue($state->document, $state->selected.'.settings.fields', array_values($fields));
        $this->persistence->save($state);
    }

    public function uniqueFieldName(string $name, array $fields, string $suffix = '_copy'): string
    {
        $taken = array_map(fn (array $field): string => (string) ($field['name'] ?? ''), $fields);
        $base = $name !== '' ? $name : 'field';
        $candidate = $suffix === '' ? $base : $base.$suffix;
        $counter = 2;

        while (in_array($candidate, $taken, true)) {
            $candidate = $suffix === '' ? $base.'_'.$counter++ : $base.$suffix.'_'.$counter++;
        }

        return $candidate;
    }

    public function uniqueOptionValue(string $value, array $options): string
    {
        $taken = array_map(fn (array $option): string => (string) ($option['value'] ?? ''), $options);
        $candidate = $value;
        $suffix = 2;

        while (in_array($candidate, $taken, true)) {
            $candidate = $value.'_'.$suffix++;
        }

        return $candidate;
    }

    public function addRepeaterItem(EditorState $state, string $key): void
    {
        if ($state->selected === null) {
            return;
        }
        $type = (string) $this->tree->value($state->document, $state->selected.'.type');
        $field = data_get($this->registry->get($type), 'fields.'.$key, []);
        $item = [];
        foreach ((array) data_get($field, 'subfields', []) as $subfield => $fieldType) {
            if (is_array($fieldType)) {
                $item[$subfield] = $fieldType['default'] ?? (($fieldType['type'] ?? 'text') === 'number' ? 0 : '');

                continue;
            }
            $item[$subfield] = $fieldType === 'number' ? 0 : '';
        }
        $path = $state->selected.'.settings.'.$key;
        $items = (array) $this->tree->value($state->document, $path, []);
        $items[] = $item;
        $this->tree->setValue($state->document, $path, $items);
        $this->remapTabChildren($state, $state->selected, $key);
        $this->persistence->save($state);
    }

    public function removeRepeaterItem(EditorState $state, string $key, int $index): void
    {
        if ($state->selected === null) {
            return;
        }
        $path = $state->selected.'.settings.'.$key;
        $items = (array) $this->tree->value($state->document, $path, []);
        unset($items[$index]);
        $this->tree->setValue($state->document, $path, array_values($items));
        $this->remapTabChildren($state, $state->selected, $key, $index);
        $this->persistence->save($state);
    }

    public function remapTabChildren(EditorState $state, string $blockPath, string $key, ?int $removedIndex = null): void
    {
        if ($key !== 'tabs' || (string) $this->tree->value($state->document, $blockPath.'.type') !== 'filter-tabs') {
            return;
        }

        $count = count((array) $this->tree->value($state->document, $blockPath.'.settings.tabs', []));
        if ($count === 0) {
            return;
        }

        foreach (array_keys((array) $this->tree->value($state->document, $blockPath.'.children', [])) as $childIndex) {
            $childPath = $blockPath.'.children.'.$childIndex;
            $stored = (int) $this->tree->value($state->document, $childPath.'.settings.tab', 0);
            $tab = $stored;

            if ($removedIndex !== null && $tab > $removedIndex) {
                $tab--;
            } elseif ($removedIndex !== null && $tab === $removedIndex) {
                $tab = min($removedIndex, $count - 1);
            }

            $tab = max(0, min($tab, $count - 1));

            if ($tab !== $stored) {
                $this->tree->setValue($state->document, $childPath.'.settings.tab', $tab);
            }
        }
    }
}
