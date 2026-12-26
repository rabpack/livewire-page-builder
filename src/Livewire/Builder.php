<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Livewire;

use Elearnac\PageBuilder\ComponentRegistry;
use Elearnac\PageBuilder\Livewire\Concerns\HandlesBlockActions;
use Elearnac\PageBuilder\Livewire\Concerns\HandlesDeviceActions;
use Elearnac\PageBuilder\Livewire\Concerns\HandlesFormActions;
use Elearnac\PageBuilder\Livewire\Concerns\HandlesMediaActions;
use Elearnac\PageBuilder\Livewire\Concerns\HandlesMenuActions;
use Elearnac\PageBuilder\Livewire\Concerns\HandlesSliderActions;
use Elearnac\PageBuilder\Livewire\Concerns\HandlesStyleActions;
use Elearnac\PageBuilder\Livewire\Concerns\HandlesTransferActions;
use Elearnac\PageBuilder\Models\BuilderPage;
use Elearnac\PageBuilder\Services\Builder\BlockFactory;
use Elearnac\PageBuilder\Services\Builder\BlockOperations;
use Elearnac\PageBuilder\Services\Builder\BlockTransfer;
use Elearnac\PageBuilder\Services\Builder\BuilderHistory;
use Elearnac\PageBuilder\Services\Builder\CanvasManager;
use Elearnac\PageBuilder\Services\Builder\DeviceManager;
use Elearnac\PageBuilder\Services\Builder\DocumentGrid;
use Elearnac\PageBuilder\Services\Builder\EditorState;
use Elearnac\PageBuilder\Services\Builder\FormFieldManager;
use Elearnac\PageBuilder\Services\Builder\MediaManager;
use Elearnac\PageBuilder\Services\Builder\MenuManager;
use Elearnac\PageBuilder\Services\Builder\PagePersistence;
use Elearnac\PageBuilder\Services\Builder\PageSettingsManager;
use Elearnac\PageBuilder\Services\Builder\RevisionManager;
use Elearnac\PageBuilder\Services\Builder\SelectionPresenter;
use Elearnac\PageBuilder\Services\Builder\SliderAppearanceManager;
use Elearnac\PageBuilder\Services\Builder\StyleManager;
use Elearnac\PageBuilder\Services\DocumentTree;
use Elearnac\PageBuilder\Services\FieldPresentation;
use Elearnac\PageBuilder\Services\FontRegistry;
use Elearnac\PageBuilder\Services\LayerNavigator;
use Elearnac\PageBuilder\Support\DesignTokens;
use Elearnac\PageBuilder\Support\Notifier;
use Elearnac\PageBuilder\Support\PageWidth;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('page-builder::layouts.builder')]
class Builder extends Component
{
    use HandlesBlockActions;
    use HandlesDeviceActions;
    use HandlesFormActions;
    use HandlesMediaActions;
    use HandlesMenuActions;
    use HandlesSliderActions;
    use HandlesStyleActions;
    use HandlesTransferActions;

    public ?int $pageId = null;
    public string $pageTitle = '';
    public string $pageSlug = '';
    public ?string $editUrl = null;
    public ?string $publicUrl = null;
    public array $document = [];
    public array $pageSettings = [
        'font' => 'system',
        'background' => '#f8fafc',
        'background_dark' => '#020617',
        'text' => '#0f172a',
        'text_dark' => '#e2e8f0',
        'accent' => '#18b7a5',
        'radius' => 12,
        'container_mode' => 'site',
        'container_width' => PageWidth::DEFAULT_VALUE,
        'container_unit' => PageWidth::DEFAULT_UNIT,
        'site_header' => true,
        'site_footer' => true,
    ];
    public ?string $selected = null;
    public string $activeParent = '';
    public ?int $activeTab = null;
    public string $activeTabPath = '';
    public string $fileKey = 'images';
    public string $filePath = 'settings.images';
    public string $device = 'desktop';
    public string $designDevice = 'desktop';
    public string $styleMode = 'light';
    public ?string $savedAt = null;
    public int $previewVersion = 0;
    public array $clipboard = [];
    public string $importText = '';
    public string $exportText = '';
    public string $revisionLabel = '';

    private DocumentTree $treeService;
    private ComponentRegistry $registryService;
    private PageSettingsManager $settings;
    private PagePersistence $persistence;
    private BuilderHistory $history;
    private RevisionManager $revisionsManager;
    private BlockFactory $factory;
    private BlockOperations $operations;
    private BlockTransfer $transfer;
    private CanvasManager $canvas;
    private DeviceManager $devices;
    private DocumentGrid $grid;
    private FormFieldManager $forms;
    private MediaManager $media;
    private MenuManager $menus;
    private SelectionPresenter $presenter;
    private SliderAppearanceManager $sliders;
    private StyleManager $styles;

    public function boot(): void
    {
        $this->treeService = app(DocumentTree::class);
        $this->registryService = app(ComponentRegistry::class);
        $this->settings = app(PageSettingsManager::class);
        $this->persistence = app(PagePersistence::class);
        $this->history = app(BuilderHistory::class);
        $this->revisionsManager = app(RevisionManager::class);
        $this->factory = app(BlockFactory::class);
        $this->operations = app(BlockOperations::class);
        $this->transfer = app(BlockTransfer::class);
        $this->canvas = app(CanvasManager::class);
        $this->devices = app(DeviceManager::class);
        $this->grid = app(DocumentGrid::class);
        $this->forms = app(FormFieldManager::class);
        $this->media = app(MediaManager::class);
        $this->menus = app(MenuManager::class);
        $this->presenter = app(SelectionPresenter::class);
        $this->sliders = app(SliderAppearanceManager::class);
        $this->styles = app(StyleManager::class);
    }

    private function state(): EditorState
    {
        return new EditorState(
            pageId: $this->pageId,
            document: $this->document,
            pageSettings: $this->pageSettings,
            selected: $this->selected,
            activeParent: $this->activeParent,
            activeTab: $this->activeTab,
            activeTabPath: $this->activeTabPath,
            fileKey: $this->fileKey,
            filePath: $this->filePath,
            device: $this->device,
            designDevice: $this->designDevice,
            styleMode: $this->styleMode,
            savedAt: $this->savedAt,
        );
    }

    private function sync(EditorState $state): void
    {
        $this->document = $state->document;
        $this->pageSettings = $state->pageSettings;
        $this->selected = $state->selected;
        $this->activeParent = $state->activeParent;
        $this->activeTab = $state->activeTab;
        $this->activeTabPath = $state->activeTabPath;
        $this->fileKey = $state->fileKey;
        $this->filePath = $state->filePath;
        $this->device = $state->device;
        $this->designDevice = $state->designDevice;
        $this->styleMode = $state->styleMode;
        $this->savedAt = $state->savedAt;
    }

    private function run(callable $action): mixed
    {
        $state = $this->state();
        $result = $action($state);
        $this->sync($state);

        return $result;
    }

    public function mount(string $slug): void
    {
        $modelClass = config('page-builder.model', BuilderPage::class);
        $page = $modelClass::where('slug', $slug)->firstOrFail();

        $this->pageId = $page->id;
        $this->pageTitle = (string) $page->title;
        $this->pageSlug = (string) $page->slug;
        $documentColumn = config('page-builder.document_column', 'document');
        $storedSettings = (array) data_get($page, 'settings', []);
        $state = new EditorState(
            pageId: $this->pageId,
            document: $this->treeService->prune((array) ($page->{$documentColumn} ?? [])),
            pageSettings: $this->settings->prepare($storedSettings, (string) config('page-builder.fonts.default', 'system')),
        );
        $this->grid->syncAllGrids($state);
        $state->selected = count($state->document) ? '0' : null;
        $state->activeParent = '';

        $editRoute = (string) config('page-builder.edit_route');
        $this->editUrl = $editRoute !== '' && Route::has($editRoute) ? route($editRoute, $this->pageSlug) : null;
        $viewRoute = (string) config('page-builder.view_route');
        $this->publicUrl = $viewRoute !== '' && Route::has($viewRoute) ? route($viewRoute, $this->pageSlug) : null;

        $this->sync($state);
        $this->revisionsManager->ensureInitialRevision($state);
    }

    public function updatedPageSettings(mixed $value, ?string $key = null): void
    {
        if (! in_array($key, ['site_header', 'site_footer', 'container_mode'], true)) {
            return;
        }

        $this->settings->clearResponsiveOverride($this->pageSettings, $key);
    }

    #[Computed]
    public function revisions()
    {
        return $this->revisionsManager->forPage($this->state());
    }

    public function saveRevision(): void
    {
        $this->persistence->authorizeUpdate();
        $this->validate(['revisionLabel' => 'nullable|string|max:120']);
        $label = trim($this->revisionLabel);
        $label = $label !== '' ? $label : 'نسخه '.now()->format('Y/m/d H:i');
        $this->run(fn (EditorState $state) => $this->revisionsManager->create($state, $label));
        $this->revisionLabel = '';
        unset($this->revisions);
        Notifier::success('نسخه جدید صفحه ذخیره شد.');
    }

    public function restoreRevision(string $id): void
    {
        if (! $this->run(fn (EditorState $state) => $this->revisionsManager->restore($state, $id))) {
            Notifier::error('نسخه مورد نظر یافت نشد.');

            return;
        }
        Notifier::success('نسخه صفحه بازیابی شد.');
    }

    public function deleteRevision(string $id): void
    {
        if (! $this->run(fn (EditorState $state) => $this->revisionsManager->delete($state, $id))) {
            Notifier::error('نسخه مورد نظر یافت نشد.');

            return;
        }
        unset($this->revisions);
        Notifier::success('نسخه حذف شد.');
    }

    public function updated(string $name, mixed $value = null): void
    {
        $state = $this->state();
        $this->sliders->coerceNumericAppearance($state, $name, $value);
        $this->sliders->normalizeDocumentSetting($state, $name);
        $this->transfer->normalizeTableData($state, $name);
        $state->savedAt = null;
        $this->grid->syncChangedGrid($state, $name);
        $this->sync($state);

        if (str_starts_with($name, 'pageSettings.')) {
            $settingKey = $this->settings->settingKey($name);
            $rule = $this->settings->ruleFor($name);

            if (! $rule) {
                return;
            }

            try {
                $this->validateOnly($name, [$name => $rule]);
            } catch (ValidationException) {
                return;
            }

            if (in_array($settingKey, ['container_width', 'container_unit'], true)) {
                $pair = $this->settings->widthPairValidation($this->pageSettings, $name);

                foreach ($pair['reset'] as $errorKey) {
                    $this->resetErrorBag($errorKey);
                }

                if ($pair['errors'] !== []) {
                    foreach ($pair['errors'] as $errorKey => $message) {
                        $this->addError($errorKey, $message);
                    }

                    return;
                }
            }

            if (str_contains($name, '.responsive.') && in_array($settingKey, ['container_width', 'container_unit'], true)) {
                $this->settings->applyResponsiveWidthOverride($this->pageSettings, $name);
            }
        }

        if (in_array($name, ['pageSettings.container_width', 'pageSettings.container_unit'], true)) {
            $this->settings->inheritWidthUnits($this->pageSettings);
        }

        $state = $this->state();
        $this->sliders->normalizeSwiperCompatibility($state, $name);
        $this->persistence->save($state);
        $this->sync($state);
    }

    public function undo(): void
    {
        $this->restoreHistory(-1);
    }

    public function redo(): void
    {
        $this->restoreHistory(1);
    }

    private function restoreHistory(int $delta): void
    {
        $state = $this->state();

        if (! $this->history->restore($state, $delta)) {
            return;
        }

        $state->selected = count($state->document) ? '0' : null;
        $state->activeParent = '';
        $this->persistence->save($state);
        $this->sync($state);
    }

    public function tree(): DocumentTree
    {
        return $this->treeService;
    }

    public function registry(): ComponentRegistry
    {
        return $this->registryService;
    }

    public function selectedTrail(): array
    {
        return $this->presenter->selectedTrail($this->state());
    }

    public function activeParentLabel(): string
    {
        return $this->presenter->activeParentLabel($this->state());
    }

    public function save(): void
    {
        $this->validate($this->settings->rules());
        $this->settings->validateWidthPairs($this->pageSettings);
        $this->settings->markExplicitWidths($this->pageSettings);
        $this->run(fn (EditorState $state) => $this->persistence->save($state));
        Notifier::success('تغییرات صفحه با موفقیت ذخیره شد.');
    }

    public function back()
    {
        $editRoute = (string) config('page-builder.edit_route');

        if ($this->pageId && $editRoute !== '' && Route::has($editRoute)) {
            return redirect()->route($editRoute, $this->pageSlug);
        }

        $backRoute = (string) config('page-builder.back_route');

        if ($backRoute !== '' && Route::has($backRoute)) {
            return redirect()->route($backRoute);
        }

        return redirect('/');
    }

    public function render()
    {
        return view('page-builder::builder.builder', [
            'components' => $this->registryService->all(),
            'groups' => $this->registryService->paletteGroups(),
            'categories' => $this->registryService->categories(),
            'fonts' => app(FontRegistry::class)->options(),
            'fieldPresentation' => app(FieldPresentation::class),
            'selectionTrail' => $this->selectedTrail(),
            'activeParentLabel' => $this->activeParentLabel(),
            'designDevice' => $this->designDevice,
            'designTokens' => DesignTokens::normalize($this->pageSettings['design_tokens'] ?? []),
            'layers' => app(LayerNavigator::class)->tree($this->document),
        ]);
    }
}
