<?php

namespace Elearnac\PageBuilder\Livewire\Components;

use Elearnac\PageBuilder\ComponentRegistry;
use Elearnac\PageBuilder\Models\BuilderPage;
use Elearnac\PageBuilder\Models\FormSubmission;
use Elearnac\PageBuilder\Services\FormSubmissionService;
use Elearnac\PageBuilder\Services\RecaptchaVerifier;
use Elearnac\PageBuilder\Services\ResponsiveSettings;
use Elearnac\PageBuilder\Services\StyleCompiler;
use Elearnac\PageBuilder\Support\FormSchema;
use Elearnac\PageBuilder\Support\TailwindCatalog;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class FormBlock extends UniversalBlock
{
    use WithFileUploads;

    public array $formData = [];

    public array $uploads = [];

    public string $recaptchaToken = '';

    public ?string $statusMessage = null;

    public bool $submittedSuccessfully = false;

    public bool $showSubmissions = false;

    public int $submissionPage = 1;

    public int $submissionTotal = 0;

    public array $submissions = [];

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
        $this->resetForm();
    }

    public function render()
    {
        $fields = FormSchema::normalize($this->settings['fields'] ?? []);
        $settings = array_replace(
            app(ComponentRegistry::class)->defaults('form'),
            $this->settings,
            ['fields' => $fields]
        );
        $settings = app(ResponsiveSettings::class)->resolve($settings, $this->device);

        return view('page-builder::components.universal.form', [
            'settings' => $settings,
            'fields' => $fields,
            'children' => $this->children,
            'components' => app(ComponentRegistry::class)->all(),
            'selected' => $this->selectedPath,
            'previewVersion' => $this->previewVersion,
            'fieldCount' => count($fields) + count($this->childFieldSettings()),
            'formId' => $this->formId(),
            'classes' => app(TailwindCatalog::class)->classes($settings),
            'style' => app(StyleCompiler::class)->variables($this->settings, $this->device),
            'editable' => $this->editable,
            'path' => $this->path,
            'device' => $this->device,
            'exportUrl' => $this->canManageSubmissions()
                ? route('page-builder.form-submissions.export', [
                    'form' => $this->formId(),
                    'page_id' => $this->resolvePageId(),
                ])
                : null,
            'exportExcelUrl' => $this->canManageSubmissions()
                ? route('page-builder.form-submissions.export', [
                    'form' => $this->formId(),
                    'page_id' => $this->resolvePageId(),
                    'format' => 'xlsx',
                ])
                : null,
        ]);
    }

    public function formId(): string
    {
        return (string) ($this->settings['form_id'] ?: 'form-'.$this->path);
    }

    /**
     * One submission path for every form: the values collected in the browser
     * (legacy fields and standalone input blocks alike) are merged first, then
     * validated against the merged field list.
     *
     * @param  array<string, mixed>  $payload
     */
    public function submit(array $payload = []): void
    {
        if ($this->editable) {
            return;
        }

        $this->submittedSuccessfully = false;
        $this->statusMessage = null;
        $this->formData = $this->mergePayload($payload);

        if ($this->honeypotIsFilled()) {
            $this->submittedSuccessfully = true;
            $this->statusMessage = $this->setting('success_message', 'فرم با موفقیت ارسال شد.');

            return;
        }

        $fields = $this->fields();
        $this->formData = FormSchema::coerceForValidation($fields, $this->formData);
        $rules = FormSchema::rules($fields);

        if ($this->usesRecaptcha($fields)) {
            $rules['recaptchaToken'] = ['required', 'string'];
        }

        try {
            $validated = $this->validate(
                $rules,
                $this->validationMessages(),
                FormSchema::attributes($fields)
            );
        } catch (ValidationException $exception) {
            $this->dispatchFieldErrors($exception);

            throw $exception;
        }

        if ($this->usesRecaptcha($fields)
            && ! app(RecaptchaVerifier::class)->verify($validated['recaptchaToken'] ?? null, $this->settings['recaptcha_secret_key'] ?? null)) {
            $this->addError('recaptchaToken', 'اعتبارسنجی reCAPTCHA ناموفق بود.');

            return;
        }

        $submission = app(FormSubmissionService::class)->store(
            $fields,
            array_merge($validated['formData'] ?? [], $validated['uploads'] ?? []),
            $this->resolvePageId(),
            $this->path,
            $this->formId()
        );

        $this->resetForm();
        $this->submittedSuccessfully = true;
        $this->statusMessage = $this->setting('success_message', 'فرم با موفقیت ارسال شد.');
        $this->dispatch('pb-form-submitted', formId: $this->formId(), submissionId: $submission->getKey());
        $this->dispatch('pb-form-reset', path: $this->path);

        $redirect = trim((string) $this->setting('redirect_url', ''));

        if ($redirect !== '') {
            $this->redirect($redirect);
        }
    }

    /**
     * Every field that takes part in one submission: the fields configured
     * inside the form plus every standalone input block dropped into it.
     *
     * @return array<int, array<string, mixed>>
     */
    public function fields(): array
    {
        return FormSchema::normalize([
            ...array_values((array) ($this->settings['fields'] ?? [])),
            ...$this->childFieldSettings(),
        ]);
    }

    /**
     * A standalone input block forwards its upload to the form it belongs to.
     */
    #[On('pb-form-upload')]
    public function attachChildUpload(string $path, string $name, string $value): void
    {
        if (! $this->isChildPath($path) || ! array_key_exists($name, $this->fieldNames())) {
            return;
        }

        $this->uploads[$name] = TemporaryUploadedFile::unserializeFromLivewireRequest($value);
    }

    public function canManageSubmissions(): bool
    {
        $permission = (string) config('page-builder.submissions.permission', '');

        return auth()->check() && ($permission === '' || auth()->user()->can($permission));
    }

    public function openSubmissions(): void
    {
        $this->authorizeSubmissionManagement();
        $this->submissionPage = 1;
        $this->showSubmissions = true;
        $this->loadSubmissions();
    }

    public function closeSubmissions(): void
    {
        $this->showSubmissions = false;
        $this->submissions = [];
        $this->submissionPage = 1;
        $this->submissionTotal = 0;
    }

    public function gotoSubmissionPage(int $page): void
    {
        $this->authorizeSubmissionManagement();
        $this->submissionPage = max(1, $page);
        $this->loadSubmissions();
    }

    public function deleteSubmission(int $submissionId): void
    {
        $this->authorizeSubmissionManagement();

        $this->scopedSubmissions()->whereKey($submissionId)->first()?->delete();
        $this->loadSubmissions();
    }

    public function exportUrl(): string
    {
        $this->authorizeSubmissionManagement();

        return route('page-builder.form-submissions.export', [
            'form' => $this->formId(),
            'page_id' => $this->resolvePageId(),
        ]);
    }

    private function loadSubmissions(): void
    {
        $query = $this->scopedSubmissions();
        $perPage = 10;
        $this->submissionTotal = (clone $query)->count();
        $this->submissions = $query
            ->forPage($this->submissionPage, $perPage)
            ->get()
            ->map(fn (FormSubmission $submission): array => [
                'id' => $submission->getKey(),
                'payload' => (array) $submission->payload,
                'status' => (string) $submission->status,
                'created_at' => optional($submission->created_at)->format('Y/m/d H:i'),
            ])
            ->all();
    }

    private function scopedSubmissions()
    {
        return FormSubmission::query()
            ->where('form_id', $this->formId())
            ->where('block_path', $this->path)
            ->when($this->resolvePageId(), fn ($query, int $pageId) => $query->where('page_id', $pageId))
            ->latest();
    }

    private function authorizeSubmissionManagement(): void
    {
        abort_unless($this->canManageSubmissions(), 403);
    }

    private function usesRecaptcha(array $fields): bool
    {
        return (bool) $this->setting('show_recaptcha', false)
            || in_array('recaptcha', array_column($fields, 'type'), true);
    }

    private function honeypotIsFilled(): bool
    {
        foreach ($this->fields() as $field) {
            if ($field['type'] === 'honeypot' && trim((string) ($this->formData[$field['name']] ?? '')) !== '') {
                return true;
            }
        }

        return false;
    }

    /**
     * The browser is the source of truth for a submission: the collector reads
     * every rendered field (legacy and standalone) and hands the values over.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function mergePayload(array $payload): array
    {
        foreach ($payload as $name => $value) {
            if (is_string($name)) {
                $this->formData[$name] = $value;
            }
        }

        return $this->formData;
    }

    /**
     * Field settings of every input block inside this form, nested ones too.
     *
     * @return array<int, array<string, mixed>>
     */
    private function childFieldSettings(?array $children = null): array
    {
        $settings = [];

        foreach ($children ?? $this->children as $child) {
            if (! is_array($child)) {
                continue;
            }

            $definition = app(ComponentRegistry::class)->get((string) ($child['type'] ?? ''));

            if ($definition === null || ! empty($child['hidden'])) {
                continue;
            }

            if (! empty($definition['input'])) {
                $settings[] = (array) ($child['settings'] ?? []);

                continue;
            }

            $settings = [...$settings, ...$this->childFieldSettings((array) ($child['children'] ?? []))];
        }

        return $settings;
    }

    /**
     * @return array<string, true>
     */
    private function fieldNames(): array
    {
        $names = [];

        foreach ($this->fields() as $field) {
            $names[$field['name']] = true;
        }

        return $names;
    }

    /**
     * Standalone inputs live at "{formPath}.children.…".
     */
    private function isChildPath(string $path): bool
    {
        $prefix = $this->path === '' ? '.' : $this->path.'.';

        return str_starts_with($path, $prefix);
    }

    /**
     * Hand the per-field messages to the input blocks that produced them, then
     * let Livewire render the usual form-level error summary as well.
     */
    private function dispatchFieldErrors(ValidationException $exception): void
    {
        $map = [];

        foreach ($exception->validator?->errors()->toArray() as $key => $messages) {
            foreach (['formData.', 'uploads.'] as $prefix) {
                if (str_starts_with((string) $key, $prefix)) {
                    $map[substr((string) $key, strlen($prefix))] = (string) ($messages[0] ?? '');
                }
            }
        }

        if ($map !== []) {
            $this->dispatch('pb-form-errors', path: $this->path, errors: $map);
        }
    }

    private function validationMessages(): array
    {
        return [
            'required' => ':attribute الزامی است.',
            'email' => ':attribute معتبر نیست.',
            'url' => ':attribute معتبر نیست.',
            'numeric' => ':attribute باید عدد باشد.',
            'min' => ':attribute کمتر از حد مجاز است.',
            'max' => ':attribute بیش از حد مجاز است.',
            'in' => 'مقدار انتخابی :attribute مجاز نیست.',
            'date' => ':attribute معتبر نیست.',
            'date_format' => 'قالب :attribute معتبر نیست.',
            'mimetypes' => 'نوع فایل :attribute مجاز نیست.',
            'image' => ':attribute باید تصویر باشد.',
            'file' => ':attribute معتبر نیست.',
            'uploaded' => 'آپلود :attribute ناموفق بود.',
        ];
    }

    private function resolvePageId(): ?int
    {
        $configured = $this->settings['page_id'] ?? null;

        if (filled($configured)) {
            return (int) $configured;
        }

        $routePage = request()->route('page') ?? request()->route('slug');

        if (is_object($routePage) && isset($routePage->id)) {
            return (int) $routePage->id;
        }

        if (blank($routePage)) {
            return null;
        }

        $model = config('page-builder.model') ?: BuilderPage::class;

        if (! class_exists($model)) {
            return null;
        }

        return $model::where('slug', $routePage)->value('id');
    }

    private function resetForm(): void
    {
        $fields = $this->fields();
        $this->formData = FormSchema::initialValues($fields);
        $this->uploads = [];
        $this->recaptchaToken = '';

        foreach ($fields as $field) {
            if (in_array($field['type'], ['file', 'image'], true)) {
                $this->uploads[$field['name']] = $field['multiple_files'] ? [] : null;
            }
        }

        $this->resetErrorBag();
    }
}
