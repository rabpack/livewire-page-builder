<?php

namespace Elearnac\PageBuilder\Livewire\Components;

use Elearnac\PageBuilder\Support\FormSchema;
use Livewire\Attributes\On;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

/**
 * One form field as an independent, draggable block.
 *
 * The field behaves exactly like a field built into a form: it owns its value,
 * its uploads and its validation errors, and forwards uploads to the closest
 * ancestor form so that one submission collects every field.
 */
class InputBlock extends UniversalBlock
{
    use WithFileUploads;

    /** Current value of the field (string, array for multi-value types). */
    public $value = null;

    /** Validation errors for this field, keyed by field name. */
    public array $fieldErrors = [];

    /** Uploaded files of this field (file / image types). */
    public array $uploads = [];

    public string $recaptchaToken = '';

    /**
     * The field definition this block renders, normalized with the defaults.
     *
     * @return array<string, mixed>
     */
    public function field(): array
    {
        return FormSchema::normalize([$this->settings])[0];
    }

    public function mount(
        array $settings = [],
        array $children = [],
        bool $editable = false,
        string $path = '',
        ?string $selectedPath = null,
        string $device = 'desktop',
        int $previewVersion = 0,
        string $type = '',
        string $view = '',
        bool $hosted = false
    ): void {
        parent::mount($settings, $children, $editable, $path, $selectedPath, $device, $previewVersion, $type, $view, $hosted);

        // A controlled input takes its value from the component state, so the
        // state has to start at the field's natural value (an empty array for
        // multi-value fields, the lower bound for a slider) — never null.
        $this->value = FormSchema::initialValues([$this->settings])[$this->fieldName()] ?? null;
    }

    public function updatedUploads($value, string $key): void
    {
        $serialized = $this->serializeUpload($value);

        if ($serialized === null) {
            return;
        }

        $this->dispatch('pb-form-upload', path: $this->path, name: $key, value: $serialized);
    }

    /** Field name this block submits under. */
    public function fieldName(): string
    {
        return (string) ($this->field()['name'] ?? '');
    }

    #[On('pb-form-errors')]
    public function applyFieldErrors(string $path, array $errors): void
    {
        if (! $this->isChildOfForm($path)) {
            return;
        }

        $name = $this->fieldName();
        $message = $errors[$name] ?? null;

        if (is_array($message)) {
            $message = (string) ($message[0] ?? '');
        }

        $this->fieldErrors = $message === null || $message === '' ? [] : [$name => (string) $message];
    }

    #[On('pb-form-reset')]
    public function clearAfterSubmit(string $path): void
    {
        if (! $this->isChildOfForm($path)) {
            return;
        }

        $this->value = FormSchema::initialValues([$this->settings])[$this->fieldName()] ?? null;
        $this->fieldErrors = [];
        $this->uploads = [];
    }

    /**
     * A dispatched form event only belongs to fields rendered inside that form.
     */
    private function isChildOfForm(string $formPath): bool
    {
        $prefix = $formPath === '' ? '.' : $formPath.'.';

        return str_starts_with($this->path, $prefix);
    }

    private function serializeUpload(mixed $files): ?string
    {
        if (is_string($files)) {
            return TemporaryUploadedFile::canUnserialize($files) ? $files : null;
        }

        if ($files instanceof TemporaryUploadedFile) {
            return $files->serializeForLivewireResponse();
        }

        if (is_array($files)) {
            $files = array_values(array_filter($files));

            if ($files === [] || ! $files[0] instanceof TemporaryUploadedFile) {
                return null;
            }

            return TemporaryUploadedFile::serializeMultipleForLivewireResponse($files);
        }

        return null;
    }
}
