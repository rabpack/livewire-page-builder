<?php

namespace Elearnac\PageBuilder\Livewire;

use Elearnac\PageBuilder\Support\FormSchema;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Elearnac\PageBuilder\ComponentRegistry;
use Elearnac\PageBuilder\Models\BuilderPage;
use Elearnac\PageBuilder\Services\AssetStorage;
use Elearnac\PageBuilder\Services\DocumentTree;
use Elearnac\PageBuilder\Services\FieldPresentation;
use Elearnac\PageBuilder\Services\FontRegistry;
use Elearnac\PageBuilder\Services\MenuSubmenuRefs;
use Elearnac\PageBuilder\Services\RevisionService;
use Elearnac\PageBuilder\Services\SliderSourceCatalog;
use Elearnac\PageBuilder\Services\UndoStack;
use Elearnac\PageBuilder\Support\DesignTokens;
use Elearnac\PageBuilder\Support\FormFieldCatalog;
use Elearnac\PageBuilder\Support\FreeCanvas;
use Elearnac\PageBuilder\Support\MenuItems;
use Elearnac\PageBuilder\Support\Notifier;
use Elearnac\PageBuilder\Support\PageWidth;
use Elearnac\PageBuilder\Support\SliderCardElements;
use Elearnac\PageBuilder\Support\SliderCardPresets;
use Elearnac\PageBuilder\Support\TableData;
use Elearnac\PageBuilder\Support\TailwindCatalog;

#[Layout('page-builder::layouts.builder')]
class Builder extends Component
{
    private const DEVICES = ['wide', 'desktop', 'tablet', 'mobile'];
    private const GRID_TYPES = ['grid', 'row'];
    private const GRID_OPTIONS = [1 => 1, 2 => 2, 3 => 3, 4 => 4, 6 => 6, 12 => 12];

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
    /**
     * Panel index chosen by clicking a filter-tab drop zone. It is paired with
     * `activeTabPath` so a stale panel number can never land in another tabs
     * element: the tab only applies while the add target is still that block.
     */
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

    public function mount(string $slug): void
    {
        $modelClass = config('page-builder.model', BuilderPage::class);
        $page = $modelClass::where('slug', $slug)->firstOrFail();

        $this->pageId = $page->id;
        $this->pageTitle = (string) $page->title;
        $this->pageSlug = (string) $page->slug;
        $documentColumn = config('page-builder.document_column', 'document');
        $this->document = $this->tree()->prune((array) ($page->{$documentColumn} ?? []));
        $this->syncAllGrids();
        $this->pageSettings['font'] = (string) config('page-builder.fonts.default', 'system');
        $storedSettings = (array) data_get($page, 'settings', []);
        $this->pageSettings = array_merge($this->pageSettings, $storedSettings);
        $this->normalizePageWidthUnits($storedSettings);
        $this->pageSettings = PageWidth::inheritUniformDeviceWidths($this->pageSettings);
        $this->inheritPageWidthUnits();
        if (! array_key_exists('container_mode', $storedSettings)) {
            // Older documents only had container_width, so keep them custom.
            $this->pageSettings['container_mode'] = PageWidth::isValid(
                $storedSettings['container_width'] ?? null,
                $storedSettings['container_unit'] ?? null
            ) ? 'custom' : 'site';
        }
        // Width mode is a page-level choice; device overrides are never kept.
        $this->clearResponsivePageOverride('container_mode');

        $editRoute = (string) config('page-builder.edit_route');
        $this->editUrl = $editRoute !== '' && Route::has($editRoute) ? route($editRoute, $this->pageSlug) : null;

        $viewRoute = (string) config('page-builder.view_route');
        $this->publicUrl = $viewRoute !== '' && Route::has($viewRoute) ? route($viewRoute, $this->pageSlug) : null;

        $this->selected = count($this->document) ? '0' : null;
        $this->activeParent = '';
        $this->ensureInitialRevision();
    }

    private function ensureInitialRevision(): void
    {
        $revisions = app(RevisionService::class);
        if ($this->document === [] || $revisions->forPage($this->pageId)->isNotEmpty()) {
            return;
        }
        $revisions->create($this->pageId, $this->document, $this->pageSettings, 'نسخه اولیه');
    }

    public function updatedPageSettings(mixed $value, ?string $key = null): void
    {
        if (! in_array($key, ['site_header', 'site_footer', 'container_mode'], true)) {
            return;
        }

        $this->clearResponsivePageOverride($key);
    }

    private function clearResponsivePageOverride(string $key): void
    {
        foreach (array_keys((array) ($this->pageSettings['responsive'] ?? [])) as $device) {
            unset($this->pageSettings['responsive'][$device][$key]);
        }
    }

    private function normalizePageWidthUnits(array $storedSettings): void
    {
        $this->normalizePageWidthAt('', Arr::has($storedSettings, 'container_unit'));

        foreach (array_keys((array) ($this->pageSettings['responsive'] ?? [])) as $device) {
            $this->normalizePageWidthAt(
                'responsive.'.$device.'.',
                Arr::has($storedSettings, 'responsive.'.$device.'.container_unit')
            );
        }
    }

    private function inheritPageWidthUnits(): void
    {
        $unit = (string) ($this->pageSettings['container_unit'] ?? PageWidth::DEFAULT_UNIT);

        foreach (array_keys((array) ($this->pageSettings['responsive'] ?? [])) as $device) {
            if (! Arr::has($this->pageSettings, 'responsive.'.$device.'.container_width')) {
                data_set($this->pageSettings, 'responsive.'.$device.'.container_unit', $unit);
            }
        }
    }

    private function normalizePageWidthAt(string $prefix, bool $unitWasStored): void
    {
        $parsed = PageWidth::parse(
            data_get($this->pageSettings, $prefix.'container_width'),
            $unitWasStored ? data_get($this->pageSettings, $prefix.'container_unit') : null
        );

        if ($parsed === null) {
            return;
        }

        data_set($this->pageSettings, $prefix.'container_width', $parsed['value']);
        data_set($this->pageSettings, $prefix.'container_unit', $parsed['unit']);
    }

    private function widthPairIsValid(string $name): bool
    {
        $relative = substr($name, strlen('pageSettings.'));
        $parent = (string) preg_replace('/\.?(container_width|container_unit)$/', '', $relative);
        $base = $parent === '' ? '' : $parent.'.';
        $width = data_get($this->pageSettings, $base.'container_width');
        $unit = data_get($this->pageSettings, $base.'container_unit');
        $widthKey = 'pageSettings.'.$base.'container_width';
        $unitKey = 'pageSettings.'.$base.'container_unit';

        $this->resetErrorBag($widthKey);
        $this->resetErrorBag($unitKey);

        if ($width === null || $width === '' || PageWidth::isValid($width, $unit)) {
            return true;
        }

        $this->addError($widthKey, PageWidth::INVALID_MESSAGE);

        return false;
    }

    private function markExplicitPageWidths(): void
    {
        foreach ((array) ($this->pageSettings['responsive'] ?? []) as $device => $settings) {
            if (! is_array($settings)) {
                continue;
            }

            $width = $settings['container_width'] ?? null;

            if ($width === null || $width === '') {
                unset($this->pageSettings['responsive'][$device]['container_override']);
                continue;
            }

            $this->pageSettings['responsive'][$device]['container_override'] = true;
        }
    }

    private function validatePageWidthPairs(): void
    {
        if (($this->pageSettings['container_mode'] ?? 'site') !== 'custom') {
            return;
        }

        $errors = [];

        foreach ($this->pageWidthScopes() as $path => $settings) {
            $width = $settings['container_width'] ?? null;

            if ($width === null || $width === '' || PageWidth::isValid($width, $settings['container_unit'] ?? null)) {
                continue;
            }

            $errors[$path.'.container_width'] = PageWidth::INVALID_MESSAGE;
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    private function pageWidthScopes(): array
    {
        $scopes = ['pageSettings' => $this->pageSettings];

        foreach ((array) ($this->pageSettings['responsive'] ?? []) as $device => $settings) {
            $scopes['pageSettings.responsive.'.$device] = (array) $settings;
        }

        return $scopes;
    }

    #[Computed]
    public function revisions()
    {
        return app(RevisionService::class)->forPage($this->pageId);
    }

    public function saveRevision(): void
    {
        $this->authorizeUpdate();
        $this->validate(['revisionLabel' => 'nullable|string|max:120']);
        $label = trim($this->revisionLabel);
        $label = $label !== '' ? $label : 'نسخه '.now()->format('Y/m/d H:i');
        app(RevisionService::class)->create($this->pageId, $this->document, $this->pageSettings, $label);
        $this->revisionLabel = '';
        unset($this->revisions);
        Notifier::success('نسخه جدید صفحه ذخیره شد.');
    }

    public function restoreRevision(string $id): void
    {
        $revision = $this->ownedRevision($id);
        if (! $revision) {
            Notifier::error('نسخه مورد نظر یافت نشد.');
            return;
        }
        $this->document = $revision->document ?? [];
        $revisionSettings = (array) ($revision->settings ?? []);
        $this->pageSettings = array_merge($this->pageSettings, $revisionSettings);
        $this->normalizePageWidthUnits($revisionSettings);
        $this->pageSettings = PageWidth::inheritUniformDeviceWidths($this->pageSettings);
        $this->inheritPageWidthUnits();
        $this->selected = count($this->document) ? '0' : null;
        $this->activeParent = '';
        $this->syncAllGrids();
        $this->persistPage();
        Notifier::success('نسخه صفحه بازیابی شد.');
    }

    public function deleteRevision(string $id): void
    {
        $this->authorizeUpdate();
        $revision = $this->ownedRevision($id);
        if (! $revision) {
            Notifier::error('نسخه مورد نظر یافت نشد.');
            return;
        }
        app(RevisionService::class)->delete($revision);
        unset($this->revisions);
        Notifier::success('نسخه حذف شد.');
    }

    private function ownedRevision(string $id): ?object
    {
        return app(RevisionService::class)->forPage($this->pageId)
            ->firstWhere('id', (int) $id);
    }

    public function updated(string $name, mixed $value = null): void
    {
        $this->coerceNumericAppearance($name, $value);
        $this->normalizeDocumentSetting($name);
        $this->normalizeTableData($name);
        $this->savedAt = null;
        $this->syncChangedGrid($name);

        if (str_starts_with($name, 'pageSettings.')) {
            $rules = $this->pageSettingRules();
            $settingKey = str_contains($name, '.responsive.')
                ? substr($name, (int) strrpos($name, '.') + 1)
                : substr($name, strlen('pageSettings.'));
            $rule = $rules['pageSettings.'.$settingKey] ?? null;

            if (! $rule) {
                return;
            }

            try {
                $this->validateOnly($name, [$name => $rule]);
            } catch (ValidationException) {
                return;
            }

            if (in_array($settingKey, ['container_width', 'container_unit'], true) && ! $this->widthPairIsValid($name)) {
                return;
            }
        }

        if (str_starts_with($name, 'pageSettings.') && str_contains($name, '.responsive.') && in_array($settingKey, ['container_width', 'container_unit'], true)) {
            $prefix = substr($name, 0, (int) strrpos($name, '.'));
            $width = data_get($this->pageSettings, $prefix.'.container_width');
            data_set($this->pageSettings, $prefix.'.container_override', $width !== null && $width !== '');
        }

        if (in_array($name, ['pageSettings.container_width', 'pageSettings.container_unit'], true)) {
            $this->inheritPageWidthUnits();
        }

        $this->normalizeSwiperCompatibility($name);
        $this->persistPage();
    }

    private function pushHistory(): void
    {
        $this->undoStack()->push($this->pageId, $this->document);
    }

    public function undo(): void
    {
        $entry = $this->undoStack()->restore($this->pageId, -1);

        if ($entry === null) {
            return;
        }

        $this->document = $entry;
        $this->selected = count($this->document) ? '0' : null;
        $this->activeParent = '';
        $this->persistPage();
    }

    public function redo(): void
    {
        $entry = $this->undoStack()->restore($this->pageId, 1);

        if ($entry === null) {
            return;
        }

        $this->document = $entry;
        $this->selected = count($this->document) ? '0' : null;
        $this->activeParent = '';
        $this->persistPage();
    }

    private function commitHistory(): void
    {
        $this->undoStack()->commit($this->pageId, $this->document);
    }

    /**
     * The undo stack is server state: sending it to the browser would put
     * thirty copies of the document into every Livewire response.
     */
    private function undoStack(): UndoStack
    {
        return app(UndoStack::class);
    }

    private function persistPage(): void
    {
        $this->authorizeUpdate();
        $this->commitHistory();

        if (! $this->pageId) {
            return;
        }

        $modelClass = config('page-builder.model', BuilderPage::class);
        $page = $modelClass::findOrFail($this->pageId);
        $attributes = [config('page-builder.document_column', 'document') => $this->document];
        $settingsColumn = config('page-builder.settings_column', 'settings');

        if (Schema::hasColumn($page->getTable(), $settingsColumn)) {
            $attributes[$settingsColumn] = $this->pageSettings;
        }

        $page->fill($attributes)->save();
        $this->savedAt = now()->format('H:i');
    }

    private function authorizeUpdate(): void
    {
        $permission = (string) config('page-builder.update_permission', '');

        abort_unless(
            auth()->check() && ($permission === '' || auth()->user()->can($permission)),
            403
        );
    }

    private function makeBlock(string $type, array $overrides = []): ?array
    {
        $definition = $this->registry()->get($type);

        if (! $definition) {
            return null;
        }

        $block = [
            'type' => $type,
            'settings' => array_replace_recursive($this->registry()->defaults($type), $overrides),
            'children' => [],
            'devices' => ['desktop' => true, 'tablet' => true, 'mobile' => true, 'wide' => true],
        ];

        if ($type === 'input') {
            $this->initializeInputBlock($block);
        }

        if (in_array($type, self::GRID_TYPES, true)) {
            $block['children'] = $this->gridSlots((int) ($block['settings']['columns'] ?? 3));
        }

        return $block;
    }

    /**
     * A standalone form field needs a name nobody else in the document uses
     * (it becomes the submission key) and a readable label in the tree.
     *
     * @param  array<string, mixed>  $block
     */
    private function initializeInputBlock(array &$block): void
    {
        $fieldType = (string) ($block['settings']['type'] ?? 'text');

        if (! isset(FormFieldCatalog::types()[$fieldType])) {
            $fieldType = 'text';
        }

        // The catalog knows what a usable field of this type looks like
        // (sample options, slider bounds, a readable label).
        $block['settings'] = array_replace(FormFieldCatalog::defaults($fieldType), $block['settings'], ['type' => $fieldType]);
        $block['settings']['name'] = $this->uniqueInputName($this->inputNameBase($fieldType));
        $block['label'] = FormFieldCatalog::label($fieldType);
    }

    private function inputNameBase(string $fieldType): string
    {
        $base = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '_', $fieldType));

        return trim($base, '_') !== '' ? trim($base, '_') : 'field';
    }

    /**
     * A name that no input block and no form field in the document uses yet.
     */
    private function uniqueInputName(string $base): string
    {
        $taken = $this->takenFieldNames();
        $candidate = $base;
        $counter = 2;

        while (in_array($candidate, $taken, true)) {
            $candidate = $base.'_'.$counter++;
        }

        return $candidate;
    }

    /**
     * Every field name already present in the document: standalone inputs and
     * the fields configured inside a form.
     *
     * @return array<int, string>
     */
    private function takenFieldNames(): array
    {
        $taken = [];

        $walk = function (array $blocks) use (&$walk, &$taken): void {
            foreach ($blocks as $block) {
                if (! is_array($block)) {
                    continue;
                }

                $type = (string) ($block['type'] ?? '');

                if ($type === 'input') {
                    $name = trim((string) data_get($block, 'settings.name', ''));

                    if ($name !== '') {
                        $taken[] = $name;
                    }
                }

                if ($type === 'form') {
                    foreach ((array) data_get($block, 'settings.fields', []) as $field) {
                        $name = trim((string) ($field['name'] ?? ''));

                        if ($name !== '') {
                            $taken[] = $name;
                        }
                    }
                }

                $walk((array) ($block['children'] ?? []));
            }
        };

        $walk($this->document);

        return array_values(array_unique($taken));
    }

    /**
     * Input blocks copied by «کپی المان» must not keep the name of the original.
     */
    private function refreshDuplicatedInputNames(string $path): void
    {
        foreach ($this->inputPathsUnder($path) as $inputPath) {
            $name = trim((string) $this->tree()->value($this->document, $inputPath.'.settings.name', ''));

            if ($name === '') {
                continue;
            }

            $this->tree()->setValue($this->document, $inputPath.'.settings.name', $this->uniqueInputName($name));
        }
    }

    /**
     * @return array<int, string>
     */
    private function inputPathsUnder(string $path): array
    {
        $node = $this->tree()->get($this->document, $path);
        $paths = [];

        if ($node === null) {
            return $paths;
        }

        if (($node['type'] ?? '') === 'input') {
            $paths[] = $path;
        }

        $walk = function (array $blocks, string $prefix) use (&$walk, &$paths): void {
            foreach ($blocks as $index => $block) {
                if (! is_array($block)) {
                    continue;
                }

                $childPath = $prefix.'.'.$index;

                if (($block['type'] ?? '') === 'input') {
                    $paths[] = $childPath;
                }

                $walk((array) ($block['children'] ?? []), $childPath.'.children');
            }
        };

        $walk((array) ($node['children'] ?? []), $path.'.children');

        return $paths;
    }

    /**
     * Palette payloads are "input:{fieldType}" so every field type can be
     * dropped without adding a registry entry per type.
     *
     * @return array{0: string, 1: array<string, mixed>}
     */
    private function parseDroppableType(string $type): array
    {
        if (! str_starts_with($type, 'input:')) {
            return [$type, []];
        }

        $fieldType = substr($type, strlen('input:'));

        if (! isset(FormFieldCatalog::types()[$fieldType])) {
            $fieldType = 'text';
        }

        return ['input', ['type' => $fieldType]];
    }

    private function gridSlots(int $columns): array
    {
        $slots = [];
        [$span, $extra] = $this->gridSpan($columns);

        for ($index = 0; $index < $columns; $index++) {
            $slots[] = $this->gridSlot($span + ($index < $extra ? 1 : 0));
        }

        return $slots;
    }

    private function gridSlot(int $span): array
    {
        return [
            'type' => 'column',
            'settings' => ['column_span' => $span],
            'children' => [],
            'devices' => ['desktop' => true, 'tablet' => true, 'mobile' => true, 'wide' => true],
            'slot' => true,
        ];
    }

    private function syncChangedGrid(string $name): void
    {
        if (! preg_match('/^document\.(.+)\.settings\.(?:responsive\.(wide|tablet|mobile)\.)?columns$/', $name, $matches)) {
            return;
        }

        $this->syncGridColumns($matches[1]);
    }

    private function syncGridColumns(string $path): void
    {
        $type = (string) data_get($this->document, $path.'.type');
        if (! in_array($type, self::GRID_TYPES, true)) {
            return;
        }

        $counts = $this->gridColumnCounts($path);
        $children = array_values((array) data_get($this->document, $path.'.children', []));
        $needed = max($counts);

        while (count($children) < $needed) {
            $children[] = $this->gridSlot(12);
        }

        while (count($children) > $needed && $this->isRemovableSlot(end($children))) {
            array_pop($children);
        }

        foreach (self::DEVICES as $device) {
            $columns = $counts[$device];
            [$span, $extra] = $this->gridSpan($columns);

            foreach ($children as $index => $child) {
                $value = $span + ($index < $extra ? 1 : 0);
                if ($device === 'desktop') {
                    $child['settings']['column_span'] = $value;
                } else {
                    $child['settings']['responsive'][$device]['column_span'] = $value;
                }
                $child['devices'][$device] = $index < $columns || ! $this->isRemovableSlot($child);
                $children[$index] = $child;
            }
        }

        data_set($this->document, $path.'.children', $children);
    }

    private function isRemovableSlot(mixed $child): bool
    {
        if (! is_array($child) || empty($child['slot']) || ! empty($child['children'])) {
            return false;
        }

        return count((array) ($child['settings'] ?? [])) <= 2;
    }

    private function syncAllGrids(): void
    {
        $this->syncGridTree('', $this->document);
    }

    private function syncGridTree(string $parent, array $blocks): void
    {
        foreach (array_keys($blocks) as $index) {
            $path = $parent === '' ? (string) $index : $parent.'.children.'.$index;

            if (in_array((string) data_get($this->document, $path.'.type'), self::GRID_TYPES, true)) {
                $this->syncGridColumns($path);
            }

            $this->syncGridTree($path.'.children', (array) data_get($this->document, $path.'.children', []));
        }
    }

    /** @return array<string, int> */
    private function gridColumnCounts(string $path): array
    {
        $base = (int) data_get($this->document, $path.'.settings.columns', 3);
        $counts = [];

        foreach (self::DEVICES as $device) {
            $value = $device === 'desktop'
                ? $base
                : data_get($this->document, $path.'.settings.responsive.'.$device.'.columns', $base);
            $counts[$device] = max(1, min(12, (int) $value));
        }

        return $counts;
    }

    /** @return array{0: int, 1: int} */
    private function gridSpan(int $columns): array
    {
        $columns = max(1, min(12, $columns));

        return [intdiv(12, $columns), 12 % $columns];
    }

    public function tree(): DocumentTree
    {
        return app(DocumentTree::class);
    }

    public function dropBlock(string $type, int $index, string $parent = '', ?array $position = null, ?int $tab = null): void
    {
        if ($this->sliderRootForCardPath($parent) !== null && ! str_starts_with($type, 'move:')) {
            $this->addSliderCardElement($type, $parent, $index);
            return;
        }

        $this->pushHistory();
        if (str_starts_with($type, 'move:')) {
            $moving = substr($type, 5);

            if ($position !== null) {
                // Dropping an item on its own canvas only moves it: keeping the
                // current index stops the layer list from shuffling each drag.
                $this->placeCanvasChild($moving, $position);

                if ((string) ($this->tree()->parent($moving) ?? '') === $parent) {
                    $index = $this->tree()->index($moving);
                }
            }

            $landed = $this->moveBlockTo($moving, $parent, $index);
            // Only a move that actually landed in the panel may claim it, and
            // it must be written to the NEW path — the old one is gone.
            if ($tab !== null && $landed !== null) {
                $this->tree()->setValue($this->document, $landed.'.settings.tab', $tab);
            }
            return;
        }

        [$type, $overrides] = $this->parseDroppableType($type);
        $block = $this->makeBlock($type, $overrides);
        if (! $block) {
            return;
        }

        if ($tab !== null) {
            $block['settings']['tab'] = $tab;
        }

        $this->adjustMenuSubmenus($parent, fn (array $items) => MenuSubmenuRefs::childInserted($items, $index));
        $this->selected = $this->tree()->insert($this->document, $parent, $index, $block);
        if ($position !== null) {
            $this->placeCanvasChild($this->selected, $position);
        }
        $this->activeParent = $this->canHaveChildren($type) ? $this->selected : $parent;
        $this->syncGridColumns($parent);
        $this->syncSelection();
        $this->persistPage();
    }

    /**
     * Position controls of the selected free-canvas child: nudge by one unit,
     * jump to a preset point, or go back to the top-start corner.
     */
    public function nudgeCanvasPosition(string $axis, float $delta): void
    {
        if (! $this->isCanvasChild($this->selected) || ! in_array($axis, ['x', 'y'], true)) {
            return;
        }

        $position = FreeCanvas::position((array) $this->tree()->value($this->document, $this->selected.'.settings', []));
        $position[$axis] += $delta;
        $point = FreeCanvas::fromDrop($position['unit'], $position['x'], $position['y']);

        $this->pushHistory();
        $this->tree()->setValue($this->document, $this->selected.'.settings.canvas_x', $point['x']);
        $this->tree()->setValue($this->document, $this->selected.'.settings.canvas_y', $point['y']);
        $this->persistPage();
    }

    public function setCanvasPlacement(string $placement): void
    {
        $presets = [
            'above' => ['canvas_y' => -100],
            'below' => ['canvas_y' => 100],
            'start' => ['canvas_x' => -100, 'canvas_y' => 0],
            'end' => ['canvas_x' => 100, 'canvas_y' => 0],
        ];

        if (! isset($presets[$placement]) || ! $this->isCanvasChild($this->selected)) {
            return;
        }

        $this->pushHistory();
        $this->tree()->setValue($this->document, $this->selected.'.settings.canvas_unit', FreeCanvas::DEFAULT_UNIT);

        foreach ($presets[$placement] as $key => $value) {
            $this->tree()->setValue($this->document, $this->selected.'.settings.'.$key, $value);
        }

        $this->persistPage();
    }

    /**
     * Persist the point a free-canvas child was dragged to in the preview.
     *
     * The pointer drag works with the unit the element already uses, so the
     * stored numbers stay predictable (percentages for responsive boards,
     * pixels for fine adjustments).
     */
    public function moveCanvasChild(string $path, float $x, float $y, string $unit = '%'): void
    {
        if (! $this->isCanvasChild($path)) {
            return;
        }

        $point = FreeCanvas::fromDrop($unit, $x, $y);
        $current = FreeCanvas::position((array) $this->tree()->value($this->document, $path.'.settings', []));

        if ($current['unit'] === $point['unit'] && $current['x'] === $point['x'] && $current['y'] === $point['y']) {
            return;
        }

        $this->pushHistory();
        $this->placeCanvasChild($path, $point);
        $this->selected = $path;
        $this->activeParent = (string) ($this->tree()->parent($path) ?? '');
        $this->syncSelection();
        $this->persistPage();
        $this->dispatch('pb-selected', path: $path);
    }

    /**
     * Persist the box a free-canvas child was resized to in the preview.
     *
     * The grips report the same unit the element already uses, so 0 keeps an
     * axis on "auto" and any other number becomes that axis' exact size.
     */
    public function resizeCanvasChild(string $path, float $width, float $height): void
    {
        if (! $this->isCanvasChild($path)) {
            return;
        }

        $box = FreeCanvas::fromResize($width, $height);
        $current = FreeCanvas::position((array) $this->tree()->value($this->document, $path.'.settings', []));

        if ($current['width'] === $box['width'] && $current['height'] === $box['height']) {
            return;
        }

        $this->pushHistory();
        $this->tree()->setValue($this->document, $path.'.settings.canvas_w', $box['width']);
        $this->tree()->setValue($this->document, $path.'.settings.canvas_h', $box['height']);
        $this->selected = $path;
        $this->activeParent = (string) ($this->tree()->parent($path) ?? '');
        $this->syncSelection();
        $this->persistPage();
        $this->dispatch('pb-selected', path: $path);
    }

    public function resetCanvasPosition(): void
    {
        if (! $this->isCanvasChild($this->selected)) {
            return;
        }

        $this->pushHistory();

        foreach (FreeCanvas::DEFAULTS as $key => $value) {
            $this->tree()->setValue($this->document, $this->selected.'.settings.'.$key, $value);
        }

        $this->persistPage();
    }

    /**
     * Writes the drop point reported by a canvas board onto the child.
     *
     * @param  array<string, mixed>  $position
     */
    private function placeCanvasChild(string $path, array $position): void
    {
        if (! $this->isCanvasChild($path)) {
            return;
        }

        $point = FreeCanvas::fromDrop($position['unit'] ?? FreeCanvas::DEFAULT_UNIT, $position['x'] ?? 0, $position['y'] ?? 0);

        $this->tree()->setValue($this->document, $path.'.settings.canvas_unit', $point['unit']);
        $this->tree()->setValue($this->document, $path.'.settings.canvas_x', $point['x']);
        $this->tree()->setValue($this->document, $path.'.settings.canvas_y', $point['y']);
    }

    private function isCanvasChild(?string $path): bool
    {
        if ($path === null || $path === '') {
            return false;
        }

        $parent = $this->tree()->parent($path);

        return $parent !== null && $this->tree()->value($this->document, $parent.'.type') === 'canvas';
    }

    public function setFileKey(string $key): void
    {
        $this->fileKey = preg_replace('/[^a-zA-Z0-9_]/', '', $key) ?: 'images';
        $this->filePath = $this->fileSettingPath($this->fileKey);
    }

    private function fileSettingPath(string $key): string
    {
        if ($this->selected === null) {
            return '';
        }

        $path = $this->selected.'.settings.';
        $field = $this->fileField($key);
        if ($this->designDevice !== 'desktop' && empty($field['base_only'])) {
            $path .= 'responsive.'.$this->designDevice.'.';
        }

        return $path.$key;
    }

    private function fileField(string $key): ?array
    {
        if ($this->selected === null) {
            return null;
        }

        $type = (string) $this->tree()->value($this->document, $this->selected.'.type');
        $cardRoot = $this->sliderRootForCardPath($this->selected);
        if ($cardRoot === null) {
            $field = data_get($this->registry()->get($type), 'fields.'.$key);

            return is_array($field) ? $field : null;
        }

        $source = (string) $this->tree()->value($this->document, $cardRoot.'.settings.source', 'manual');
        $sourceFields = app(SliderSourceCatalog::class)->fields($source);
        $options = array_map(fn (array $field): string => $field['label'], $sourceFields);
        $types = array_map(fn (array $field): string => $field['type'], $sourceFields);
        $settings = (array) $this->tree()->value($this->document, $this->selected.'.settings', []);
        $fields = SliderCardElements::fields($type, $settings, $options, $types);

        return isset($fields[$key]) && is_array($fields[$key]) ? $fields[$key] : null;
    }

    private function fileTarget(): ?array
    {
        if ($this->selected === null || ! $this->tree()->get($this->document, $this->selected)) {
            return null;
        }

        if (\Elearnac\PageBuilder\Support\SliderTypes::isSlider($this->tree()->value($this->document, $this->selected.'.type'))
            && preg_match('/^items_(\d+)_image$/', $this->fileKey, $matches)) {
            $index = (int) $matches[1];
            if (! is_array($this->tree()->value($this->document, $this->selected.'.settings.items.'.$index))) {
                return null;
            }

            return ['path' => $this->selected.'.settings.items.'.$index.'.image', 'multiple' => false];
        }

        $field = $this->fileField($this->fileKey);
        if (($field['type'] ?? '') !== 'files') {
            return null;
        }

        return [
            'path' => $this->fileSettingPath($this->fileKey),
            'multiple' => (bool) ($field['multiple'] ?? false),
        ];
    }

    public function setDevice(string $device): void
    {
        if (! in_array($device, self::DEVICES, true)) {
            return;
        }

        $this->device = $device;
        $this->setDesignDevice($device);
    }

    public function setDesignDevice(string $device): void
    {
        if (! in_array($device, self::DEVICES, true)) {
            return;
        }

        $this->designDevice = $device;
        // The preview canvas follows the device being edited: media queries
        // inside the builder evaluate against the browser window (always wide),
        // so the only way a tablet/phone edit is visible is to render the
        // preview at that width too. `setDevice()` already syncs the other way.
        $this->device = $device;
        if ($device === 'desktop') {
            return;
        }

        if ($this->selected && $this->sliderRootForCardPath($this->selected) === null) {
            $type = (string) data_get($this->document, $this->selected.'.type');
            // `auto` elements own their responsive behaviour, so no per-device
            // copy is ever made for them — the values would be dead data that
            // nothing is allowed to write or read.
            $fields = $this->registry()->responsiveMode($type) === 'auto'
                ? []
                : (array) ($this->registry()->get($type)['fields'] ?? []);
            foreach ($fields as $key => $field) {
                if (! empty($field['base_only'])) {
                    continue;
                }
                // A field that does not exist on the target device (a tablet/
                // phone-only switch, say) must not be copied there either.
                if (is_array($field['devices'] ?? null) && ! in_array($device, $field['devices'], true)) {
                    continue;
                }
                $base = $this->selected.'.settings.'.$key;
                $override = $this->selected.'.settings.responsive.'.$device.'.'.$key;
                if (! Arr::has($this->document, $override)) {
                    data_set($this->document, $override, data_get($this->document, $base));
                }
            }
        }

        foreach (array_keys($this->pageSettings) as $key) {
            if (in_array($key, ['responsive', 'container_mode', 'container_width'], true)) {
                continue;
            }
            $override = 'responsive.'.$device.'.'.$key;
            if (! Arr::has($this->pageSettings, $override)) {
                data_set($this->pageSettings, $override, $this->pageSettings[$key]);
            }
        }

        if ($this->selected !== null) {
            $this->syncGridColumns($this->selected);
        }

        $this->syncSelection();
        $this->persistPage();
    }

    public function setAddTarget(string $path, ?int $tab = null): void
    {
        $this->activeParent = $this->tree()->get($this->document, $path) && $this->canHaveChildren((string) data_get($this->document, $path.'.type')) ? $path : '';
        $this->activeTab = $this->activeParent === '' ? null : $tab;
        $this->activeTabPath = $this->activeTab === null ? '' : $this->activeParent;
    }

    public function clearAddTarget(): void
    {
        $this->activeParent = '';
        $this->activeTab = null;
        $this->activeTabPath = '';
    }

    /**
     * Stamp the panel a click-added block belongs to. Only the tabs element
     * that owns the clicked drop zone qualifies, so a leftover panel number
     * can never redirect an add somewhere else.
     */
    private function applyActiveTab(array $block, string $parent): array
    {
        if ($this->activeTab === null || $parent === '' || $parent !== $this->activeTabPath) {
            return $block;
        }

        if ((string) data_get($this->document, $parent.'.type') !== 'filter-tabs') {
            return $block;
        }

        $block['settings']['tab'] = $this->activeTab;

        return $block;
    }

    public function canHaveChildren(string $type): bool
    {
        $definition = $this->registry()->get($type);

        return (bool) data_get($definition, 'children')
            || (string) data_get($definition, 'view') === 'layout';
    }

    #[On('pb-file')]
    public function selectFile(array $data): void
    {
        $payload = $data['payload'] ?? $data;
        $id = $payload['id'] ?? null;
        $target = $this->fileTarget();

        if (! is_numeric($id) || (int) $id < 1 || $target === null) {
            return;
        }

        $id = (int) $id;
        $images = $target['multiple']
            ? array_values(array_filter((array) $this->tree()->value($this->document, $target['path'], []), 'is_numeric'))
            : [];
        if (! $target['multiple'] || ! in_array($id, array_map('intval', $images), true)) {
            $images[] = $id;
        }

        $this->tree()->setValue($this->document, $target['path'], $target['multiple'] ? $images : [$id]);
        $this->persistPage();
    }

    #[On('pb-remove-file')]
    public function removeSelectedFile(int $id): void
    {
        $target = $this->fileTarget();
        if ($target === null) {
            return;
        }

        $images = array_values(array_filter(
            (array) $this->tree()->value($this->document, $target['path'], []),
            fn ($image) => (int) $image !== $id
        ));
        $this->tree()->setValue($this->document, $target['path'], $images);
        $this->persistPage();
    }

    public function removeImage(int $index, ?string $key = null): void
    {
        if ($key !== null) {
            $this->setFileKey($key);
        }
        $target = $this->fileTarget();
        if ($target === null) {
            return;
        }

        $images = (array) $this->tree()->value($this->document, $target['path'], []);
        unset($images[$index]);
        $this->tree()->setValue($this->document, $target['path'], array_values($images));
        $this->persistPage();
    }

    /**
     * جدول — every button of the table editor (add/remove/move a column or a
     * row) funnels through here. The list math lives in `TableData`; this only
     * owns the document write, so history and persistence stay in one place.
     */
    public function tableAction(string $action, int $index = 0): void
    {
        $path = $this->selectedTablePath();

        if ($path === null) {
            return;
        }

        $key = $path.'.settings.'.TableData::KEY;
        $before = (array) $this->tree()->value($this->document, $key, []);
        $after = TableData::apply($before, $action, $index);

        if ($after === $before) {
            return;
        }

        $this->pushHistory();
        $this->tree()->setValue($this->document, $key, $after);
        $this->persistPage();
    }

    /**
     * The sidebar binds every column title and every cell by index, so a
     * request that still carries an index from before a column was removed
     * would otherwise append a phantom cell and break the grid.
     */
    private function normalizeTableData(string $name): void
    {
        if (preg_match('/^document\.(.+?)\.settings\.'.TableData::KEY.'(?:\.|$)/', $name, $matches) !== 1) {
            return;
        }

        $key = $matches[1].'.settings.'.TableData::KEY;
        $current = $this->tree()->value($this->document, $key, []);
        $normalized = TableData::normalize($current);

        if ($normalized !== $current) {
            $this->tree()->setValue($this->document, $key, $normalized);
        }
    }

    private function selectedTablePath(): ?string
    {
        if ($this->selected === null
            || $this->tree()->value($this->document, $this->selected.'.type') !== TableData::TYPE) {
            return null;
        }

        return $this->selected;
    }

    public function addRepeaterItem(string $key): void
    {
        if ($this->selected === null) {
            return;
        }
        $type = (string) $this->tree()->value($this->document, $this->selected.'.type');
        $field = data_get($this->registry()->get($type), 'fields.'.$key, []);
        $item = [];
        foreach ((array) data_get($field, 'subfields', []) as $subfield => $fieldType) {
            // A subfield is either a plain type string (legacy) or a full
            // definition that carries its own default value.
            if (is_array($fieldType)) {
                $item[$subfield] = $fieldType['default'] ?? (($fieldType['type'] ?? 'text') === 'number' ? 0 : '');

                continue;
            }
            $item[$subfield] = $fieldType === 'number' ? 0 : '';
        }
        $path = $this->selected.'.settings.'.$key;
        $items = (array) $this->tree()->value($this->document, $path, []);
        $items[] = $item;
        $this->tree()->setValue($this->document, $path, $items);
        $this->remapTabChildren($this->selected, $key);
        $this->persistPage();
    }

    public function removeRepeaterItem(string $key, int $index): void
    {
        if ($this->selected === null) {
            return;
        }
        $path = $this->selected.'.settings.'.$key;
        $items = (array) $this->tree()->value($this->document, $path, []);
        unset($items[$index]);
        $this->tree()->setValue($this->document, $path, array_values($items));
        $this->remapTabChildren($this->selected, $key, $index);
        $this->persistPage();
    }

    /**
     * A tab panel is addressed by index, and every child of a «تبهای
     * دستهبندی» remembers that index in its own `settings.tab`. Removing a
     * tab therefore has to move the children of the deleted panel onto the
     * panel that takes its place, and clamp every index to the new count —
     * otherwise content silently disappears from the page.
     *
     * @param  string  $key  the repeater field being edited (`tabs` for this
     *                       element, anything else for every other widget)
     * @param  int|null  $index  the removed row, null when a row was added
     */
    private function remapTabChildren(string $blockPath, string $key, ?int $removedIndex = null): void
    {
        if ($key !== 'tabs' || (string) $this->tree()->value($this->document, $blockPath.'.type') !== 'filter-tabs') {
            return;
        }

        $count = count((array) $this->tree()->value($this->document, $blockPath.'.settings.tabs', []));
        if ($count === 0) {
            return;
        }

        foreach (array_keys((array) $this->tree()->value($this->document, $blockPath.'.children', [])) as $childIndex) {
            $childPath = $blockPath.'.children.'.$childIndex;
            $stored = (int) $this->tree()->value($this->document, $childPath.'.settings.tab', 0);
            $tab = $stored;

            if ($removedIndex !== null && $tab > $removedIndex) {
                $tab--;
            } elseif ($removedIndex !== null && $tab === $removedIndex) {
                $tab = min($removedIndex, $count - 1);
            }

            $tab = max(0, min($tab, $count - 1));

            if ($tab !== $stored) {
                $this->tree()->setValue($this->document, $childPath.'.settings.tab', $tab);
            }
        }
    }

    /**
     * The flat list stored under the selected block's `settings.$key`
     * (menu items and interaction rules both live there).
     */
    private function selectedList(string $key): array
    {
        if ($this->selected === null) {
            return [];
        }

        return array_values((array) $this->tree()->value($this->document, $this->selected.'.settings.'.$key, []));
    }

    private function writeSelectedList(string $key, array $items): void
    {
        if ($this->selected === null) {
            return;
        }

        $this->tree()->setValue($this->document, $this->selected.'.settings.'.$key, $items);
        $this->persistPage();
    }

    /**
     * Rewrites the `submenu` child indexes of the menu at $menuPath so every
     * item keeps pointing at the same child element after $change reshuffles
     * that menu's children. Must run BEFORE the document mutation: all paths
     * and indexes are still the pre-move ones.
     *
     * @param  callable(array<int, array<string, mixed>>): array<int, array<string, mixed>>  $change
     */
    private function adjustMenuSubmenus(string $menuPath, callable $change): void
    {
        if ($menuPath === '' || (string) $this->tree()->value($this->document, $menuPath.'.type') !== 'menu') {
            return;
        }

        $items = (array) $this->tree()->value($this->document, $menuPath.'.settings.menu_items', []);
        $changed = $change($items);
        if ($changed !== $items) {
            $this->tree()->setValue($this->document, $menuPath.'.settings.menu_items', $changed);
        }
    }

    /**
     * The same adjustment for a drag: both menus are read in their pre-move
     * state, so a source and a target that live in one list are handled as a
     * single move instead of a removal followed by an insertion.
     */
    private function adjustMenuSubmenusForMove(string $from, string $parent, int $index): void
    {
        // Mirrors the refusals DocumentTree::move() makes, so a move that is
        // about to be rejected never rewrites the indexes first.
        if ($from === '' || $from === $parent
            || $this->tree()->get($this->document, $from) === null
            || $this->tree()->isDescendant($parent, $from)) {
            return;
        }

        $sourceParent = (string) ($this->tree()->parent($from) ?? '');
        $sourceIndex = $this->tree()->index($from);

        if ($sourceParent === $parent) {
            $this->adjustMenuSubmenus($parent, fn (array $items) => MenuSubmenuRefs::childMoved(
                $items,
                $sourceIndex,
                $sourceIndex < $index ? $index - 1 : $index,
            ));

            return;
        }

        $this->adjustMenuSubmenus($sourceParent, fn (array $items) => MenuSubmenuRefs::childRemoved($items, $sourceIndex));
        $this->adjustMenuSubmenus($parent, fn (array $items) => MenuSubmenuRefs::childInserted($items, $index));
    }

    public function addMenuItem(): void
    {
        $items = $this->selectedList('menu_items');
        $items[] = ['label' => 'آیتم جدید', 'url' => '#', 'icon' => '', 'depth' => 0, 'submenu' => null];
        $this->writeSelectedList('menu_items', $items);
    }

    public function removeMenuItem(int $index): void
    {
        $items = $this->selectedList('menu_items');
        unset($items[$index]);
        $this->writeSelectedList('menu_items', $items);
    }

    public function indentMenuItem(int $index): void
    {
        $items = $this->selectedList('menu_items');
        if (! MenuItems::canIndent($items, $index)) {
            return;
        }

        $items[$index]['depth'] = min(MenuItems::MAX_DEPTH, (int) ($items[$index]['depth'] ?? 0) + 1);
        $this->writeSelectedList('menu_items', $items);
    }

    public function outdentMenuItem(int $index): void
    {
        $items = $this->selectedList('menu_items');
        if (! MenuItems::canOutdent($items, $index)) {
            return;
        }

        $items[$index]['depth'] = max(0, (int) ($items[$index]['depth'] ?? 0) - 1);
        $this->writeSelectedList('menu_items', $items);
    }

    public function addInteraction(): void
    {
        $rules = $this->selectedList('interactions');
        $rules[] = ['trigger' => 'click', 'action' => 'toggle', 'target' => '', 'class' => ''];
        $this->writeSelectedList('interactions', $rules);
    }

    public function removeInteraction(int $index): void
    {
        $rules = $this->selectedList('interactions');
        unset($rules[$index]);
        $this->writeSelectedList('interactions', $rules);
    }

    public function setSliderItemImage(int $index): void
    {
        if ($this->selected === null || ! \Elearnac\PageBuilder\Support\SliderTypes::isSlider($this->tree()->value($this->document, $this->selected.'.type'))) {
            return;
        }
        if (! is_array($this->tree()->value($this->document, $this->selected.'.settings.items.'.$index))) {
            return;
        }

        $this->fileKey = 'items_'.$index.'_image';
        $this->filePath = $this->selected.'.settings.items.'.$index.'.image';
        $this->dispatch('pb-open-file-manager');
    }

    public function removeSliderItemImage(int $index): void
    {
        if ($this->selected === null || ! \Elearnac\PageBuilder\Support\SliderTypes::isSlider($this->tree()->value($this->document, $this->selected.'.type'))) {
            return;
        }

        $this->tree()->setValue($this->document, $this->selected.'.settings.items.'.$index.'.image', []);
        $this->persistPage();
    }

    public function addFormField(string $type = 'text'): void
    {
        if ($this->selected === null) {
            return;
        }

        $path = $this->selected.'.settings.fields';
        $fields = array_values((array) $this->tree()->value($this->document, $path, []));
        $fields[] = FormFieldCatalog::defaults($type, $this->uniqueFieldName('field_'.(count($fields) + 1), $fields, ''));
        $this->tree()->setValue($this->document, $path, $fields);
        $this->persistPage();
        $this->dispatch('pb-form-field-added', index: count($fields) - 1);
    }

    public function removeFormField(int $index): void
    {
        $this->removeRepeaterItem('fields', $index);
    }

    public function duplicateFormField(int $index): void
    {
        $fields = $this->formFields();
        if (! isset($fields[$index])) {
            return;
        }

        $copy = $fields[$index];
        $copy['label'] = trim((string) ($copy['label'] ?? '')).' (کپی)';
        $copy['name'] = $this->uniqueFieldName((string) ($copy['name'] ?? 'field'), $fields);
        $fields[] = $copy;
        $this->storeFormFields($fields);
    }

    public function moveFormField(int $index, int $direction): void
    {
        $fields = $this->formFields();
        $target = $index + ($direction < 0 ? -1 : 1);

        if (! isset($fields[$index], $fields[$target])) {
            return;
        }

        [$fields[$index], $fields[$target]] = [$fields[$target], $fields[$index]];
        $this->storeFormFields($fields);
    }

    public function changeFormFieldType(int $index, string $type): void
    {
        $fields = $this->formFields();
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
        $this->storeFormFields($fields);
    }

    public function addFormOption(int $index): void
    {
        $fields = $this->formFields();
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
        $this->storeFormFields($fields);
    }

    public function removeFormOption(int $index, int $optionIndex): void
    {
        $fields = $this->formFields();
        if (! isset($fields[$index])) {
            return;
        }

        $options = array_values((array) ($fields[$index]['options'] ?? []));
        unset($options[$optionIndex]);
        $fields[$index]['options'] = array_values($options);
        $this->storeFormFields($fields);
    }

    public function clearFormFields(): void
    {
        $this->storeFormFields([]);
    }

    public function resetFormFieldStyles(int $index): void
    {
        $fields = $this->formFields();
        if (! isset($fields[$index])) {
            return;
        }

        foreach (FormSchema::STYLE_KEYS as $key) {
            $fields[$index][$key] = FormSchema::DEFAULTS[$key] ?? '';
        }
        $this->storeFormFields($fields);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function formFields(): array
    {
        if ($this->selected === null) {
            return [];
        }

        return array_values((array) $this->tree()->value($this->document, $this->selected.'.settings.fields', []));
    }

    /**
     * @param array<int, array<string, mixed>> $fields
     */
    private function storeFormFields(array $fields): void
    {
        if ($this->selected === null) {
            return;
        }

        $this->tree()->setValue($this->document, $this->selected.'.settings.fields', array_values($fields));
        $this->persistPage();
    }

    private function uniqueFieldName(string $name, array $fields, string $suffix = '_copy'): string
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

    private function uniqueOptionValue(string $value, array $options): string
    {
        $taken = array_map(fn (array $option): string => (string) ($option['value'] ?? ''), $options);
        $candidate = $value;
        $suffix = 2;

        while (in_array($candidate, $taken, true)) {
            $candidate = $value.'_'.$suffix++;
        }

        return $candidate;
    }

    public function registry(): ComponentRegistry
    {
        return app(ComponentRegistry::class);
    }

    public function addSliderCardElement(string $type, string $parent, int $index = PHP_INT_MAX): void
    {
        $root = $this->sliderRootForCardPath($parent);
        if ($root === null || ! isset(SliderCardElements::options()[$type])) {
            return;
        }

        $isCardRoot = $parent === $root.'.settings.card';
        if (! $isCardRoot && $this->tree()->value($this->document, $parent.'.type') !== 'container') {
            return;
        }

        $block = SliderCardElements::make($type);
        if ($block === null) {
            return;
        }

        $this->pushHistory();
        $this->selected = $this->tree()->insert($this->document, $parent, $index, $block);
        $this->activeParent = $type === 'container' ? $this->selected : $parent;
        $this->syncSelection();
        $this->persistPage();
    }

    /**
     * A per-arrow override is optional: an empty value means "use the shared
     * arrow style", so the editor needs a way to clear a single override.
     */
    public function resetSliderAppearanceValue(string $key): void
    {
        if ($this->selected === null || ! \Elearnac\PageBuilder\Support\SliderTypes::isSlider($this->tree()->value($this->document, $this->selected.'.type'))) {
            return;
        }

        $sliderType = (string) $this->tree()->value($this->document, $this->selected.'.type');
        $defaults = (array) data_get($this->registry()->get($sliderType), 'fields.appearance.default', []);

        if (! array_key_exists($key, $defaults)) {
            return;
        }

        $path = $this->selected.'.settings.appearance.'.$key;
        $current = $this->tree()->value($this->document, $path, $defaults[$key]);

        if ($current === $defaults[$key]) {
            return;
        }

        $this->pushHistory();
        $this->tree()->setValue($this->document, $path, $defaults[$key]);
        $this->persistPage();
    }

    /**
     * HTML inputs deliver every number as a string; numeric appearance settings
     * must keep their numeric type so the stored document (and comparisons such
     * as the shared-style reset) stay correct.
     */
    private function coerceNumericAppearance(string $name, mixed $value): void
    {
        if (! is_string($value) || ! preg_match('/^document\.(.+)\.settings\.appearance\.([A-Za-z0-9_]+)$/', $name, $matches)) {
            return;
        }

        if (! is_numeric($value)) {
            return;
        }

        $sliderType = (string) $this->tree()->value($this->document, $matches[1].'.type');
        $default = data_get($this->registry()->get($sliderType), 'fields.appearance.default.'.$matches[2]);
        if (! is_int($default) && ! is_float($default)) {
            return;
        }

        $typedValue = str_contains($value, '.') ? (float) $value : (int) $value;
        data_set($this->document, $matches[1].'.settings.appearance.'.$matches[2], $typedValue);
    }

    /**
     * Keeps a size setting numeric and a colour setting a colour. A value of
     * the wrong shape only ever arrives from a mis-routed binding, and storing
     * it would silently collapse the element on the output page (a colour read
     * as a size is 0px), so the field is put back on its own default.
     */
    private function normalizeDocumentSetting(string $name): void
    {
        if (preg_match('/^document\.(.+?)\.settings\.((?:responsive\.[^.]+\.)?)([A-Za-z0-9_]+)$/', $name, $matches) !== 1) {
            return;
        }

        $blockPath = $matches[1];
        $fieldPath = $blockPath.'.settings.'.$matches[2].$matches[3];
        $field = data_get($this->registry()->get((string) data_get($this->document, $blockPath.'.type')), 'fields.'.$matches[3]);

        if (! is_array($field) || ! in_array($field['type'] ?? '', ['number', 'color'], true)) {
            return;
        }

        if ($this->valueFitsField((string) $field['type'], data_get($this->document, $fieldPath))) {
            return;
        }

        data_set($this->document, $fieldPath, $field['default'] ?? ($field['type'] === 'number' ? 0 : '#ffffff'));
    }

    /**
     * Deliberately permissive: a control being typed into is briefly empty or
     * half-written ("#", "-"), and that must never be snapped back mid-edit.
     */
    private function valueFitsField(string $type, mixed $value): bool
    {
        if (! is_string($value)) {
            return $type === 'number' ? is_numeric($value) : $value === null;
        }

        return $type === 'number'
            ? preg_match('/^-?\d*\.?\d*$/', $value) === 1
            : preg_match('/^(?:|#[0-9a-fA-F]{0,6})$/', $value) === 1;
    }

    public function applySliderCardPreset(string $preset): void    {
        if ($this->selected === null || ! \Elearnac\PageBuilder\Support\SliderTypes::isSlider($this->tree()->value($this->document, $this->selected.'.type'))) {
            return;
        }
        if (! array_key_exists($preset, SliderCardPresets::options())) {
            return;
        }

        $this->pushHistory();
        $this->tree()->setValue($this->document, $this->selected.'.settings.card', SliderCardPresets::make($preset));
        $this->persistPage();
    }

    private function sliderRootForCardPath(string $path): ?string
    {
        $marker = '.settings.card';
        $position = strpos($path, $marker);
        if ($position === false) {
            return null;
        }

        $root = substr($path, 0, $position);

        return \Elearnac\PageBuilder\Support\SliderTypes::isSlider($this->tree()->value($this->document, $root.'.type')) ? $root : null;
    }

    private function normalizeSwiperCompatibility(string $name): void
    {
        if (! preg_match('/^document\.(.+\.settings\.swiper)\.(effect|loop|centeredSlides)$/', $name, $matches)) {
            return;
        }

        $base = $matches[1];
        if (data_get($this->document, $base.'.effect') === 'cards') {
            data_set($this->document, $base.'.loop', false);
        }
        if (filter_var(data_get($this->document, $base.'.loop'), FILTER_VALIDATE_BOOLEAN)) {
            data_set($this->document, $base.'.centeredSlides', false);
        }
        if ($matches[2] === 'centeredSlides' && filter_var(data_get($this->document, $base.'.centeredSlides'), FILTER_VALIDATE_BOOLEAN)) {
            data_set($this->document, $base.'.loop', false);
        }
    }

    public function addBlock(string $type, ?string $parent = null): void
    {
        $parent ??= $this->activeParent;
        if ($this->sliderRootForCardPath($parent) !== null) {
            $this->addSliderCardElement($type, $parent);
            return;
        }

        $this->pushHistory();
        [$type, $overrides] = $this->parseDroppableType($type);
        $block = $this->makeBlock($type, $overrides);
        if (! $block) {
            return;
        }

        $block = $this->applyActiveTab($block, (string) $parent);

        $this->selected = $this->tree()->insert($this->document, $parent, PHP_INT_MAX, $block);
        $this->activeParent = $this->canHaveChildren($type) ? $this->selected : $parent;
        $this->syncGridColumns($parent);
        $this->syncSelection();
        $this->persistPage();
    }

    /**
     * Create ready-made columns inside a row: the current device's track count
     * becomes N columns whose spans split the 12-track system evenly (rest to
     * the first columns). Only an empty row (or one holding empty columns) is
     * touched, so the action stays idempotent and never destroys content.
     */
    public function addReadyColumns(string $path): void
    {
        $row = $this->tree()->get($this->document, $path);
        if (! is_array($row) || ($row['type'] ?? '') !== 'row') {
            return;
        }

        $children = array_values((array) ($row['children'] ?? []));
        foreach ($children as $child) {
            $isFillerColumn = ($child['type'] ?? '') === 'column'
                && count((array) ($child['children'] ?? [])) === 0
                && count((array) ($child['settings']['styles'] ?? [])) === 0;
            if (! $isFillerColumn) {
                return;
            }
        }

        $responsive = app(\Elearnac\PageBuilder\Services\ResponsiveSettings::class);
        // The row's desktop track count decides how many equal columns to build;
        // every column spans ONE track of its own row so the layout is exact.
        $count = (int) $responsive->value((array) $row['settings'], 'columns', '12', 'desktop');
        $count = max(1, min(12, $count));

        $columns = [];
        for ($i = 0; $i < $count; $i++) {
            // One track on desktop; on the single-track mobile row a one-track
            // span keeps the column full width and simply stacks.
            $columns[] = $this->makeBlock('column', ['span' => '1', 'responsive' => ['mobile' => ['span' => '1'], 'tablet' => ['span' => '1']]]);
        }

        $this->pushHistory();
        $this->tree()->setValue($this->document, $path.'.children', $columns);
        // Stack the columns on phones unless the user already chose a track
        // count there — one track + a full-width span reads as a simple stack.
        if (($row['settings']['responsive']['mobile']['columns'] ?? null) === null) {
            $this->tree()->setValue($this->document, $path.'.settings.responsive.mobile.columns', '1');
        }
        $this->persistPage();
    }

    public function selectBlock(string $path): void
    {
        if (! $this->tree()->get($this->document, $path)) {
            return;
        }

        $this->selected = $path;
        $type = (string) $this->tree()->value($this->document, $path.'.type');
        $this->activeParent = $this->canHaveChildren($type) ? $path : (string) ($this->tree()->parent($path) ?? '');
        $this->syncSelection();
        $this->dispatch('pb-selected', path: $path);
    }

    public function deselect(): void
    {
        $this->selected = null;
        $this->activeParent = '';
        $this->dispatch('pb-selected', path: '');
    }

    public function selectRelative(int $delta): void
    {
        $paths = $this->flattenLayerPaths(
            app(\Elearnac\PageBuilder\Services\LayerNavigator::class)->tree($this->document)
        );
        if ($paths === []) {
            return;
        }
        $current = $this->selected === null ? -1 : (int) array_search($this->selected, $paths, true);
        $next = max(0, min(count($paths) - 1, $current + $delta));
        $this->selectBlock($paths[$next]);
    }

    /** @return array<int, string> */
    private function flattenLayerPaths(array $nodes): array
    {
        $paths = [];
        foreach ($nodes as $node) {
            $paths[] = $node['path'];
            foreach ($this->flattenLayerPaths((array) ($node['children'] ?? [])) as $child) {
                $paths[] = $child;
            }
        }

        return $paths;
    }

    private function syncSelection(): void
    {
        $type = $this->selected === null ? '' : (string) $this->tree()->value($this->document, $this->selected.'.type');
        $this->setFileKey($this->firstFileField($type));
    }

    private function firstFileField(string $type): string
    {
        foreach ((array) data_get($this->registry()->get($type), 'fields', []) as $key => $field) {
            if (($field['type'] ?? '') === 'files') {
                return $key;
            }
        }

        return 'images';
    }

    public function removeBlock(string $path): void
    {
        if ($this->tree()->get($this->document, $path) === null) {
            return;
        }

        $this->pushHistory();
        $this->adjustMenuSubmenus(
            (string) ($this->tree()->parent($path) ?? ''),
            fn (array $items) => MenuSubmenuRefs::childRemoved($items, $this->tree()->index($path)),
        );
        $removed = $this->tree()->remove($this->document, $path);
        if (! $removed) {
            return;
        }

        $parent = (string) $removed['parent'];
        $this->selected = $this->tree()->siblingAfterRemoval(
            $parent,
            $removed['index'],
            $this->tree()->countChildren($this->document, $parent)
        );
        if ($this->selected === null || ! $this->tree()->get($this->document, $this->selected)) {
            $this->selected = match (true) {
                $parent !== '' && $this->tree()->get($this->document, $parent) => $parent,
                $this->sliderRootForCardPath($parent) !== null => $this->sliderRootForCardPath($parent),
                default => null,
            };
        }
        $this->activeParent = $parent;
        $this->syncSelection();
        $this->persistPage();
    }

    public function moveBlock(string $path, int $direction): void
    {
        if ($this->tree()->get($this->document, $path) === null) {
            return;
        }

        $parent = (string) ($this->tree()->parent($path) ?? '');
        $index = $this->tree()->index($path);
        $target = $index + $direction;
        if ($this->tree()->get($this->document, $this->tree()->childPath($parent, $target)) === null) {
            return;
        }

        $this->pushHistory();
        $this->adjustMenuSubmenus(
            $parent,
            fn (array $items) => MenuSubmenuRefs::childrenSwapped($items, $index, $target),
        );
        $moved = $this->tree()->swap($this->document, $path, $direction);
        if ($moved === null) {
            return;
        }
        $this->selected = $moved;
        $this->persistPage();
    }

    public function duplicateBlock(string $path): void
    {
        if ($this->tree()->get($this->document, $path) === null) {
            return;
        }

        $parent = (string) ($this->tree()->parent($path) ?? '');
        $this->pushHistory();
        $this->adjustMenuSubmenus(
            $parent,
            fn (array $items) => MenuSubmenuRefs::childInserted($items, $this->tree()->index($path) + 1),
        );
        $copy = $this->tree()->duplicate($this->document, $path);
        if ($copy === null) {
            return;
        }
        $this->refreshDuplicatedInputNames($copy);
        $this->selected = $copy;
        $this->syncSelection();
        $this->persistPage();
    }

    /**
     * @return string|null the path the block landed on, null when nothing moved
     */
    public function moveBlockTo(string $from, string $parent, int $index): ?string
    {
        $sourceCard = $this->sliderRootForCardPath($from);
        $targetCard = $this->sliderRootForCardPath($parent);
        if ($sourceCard !== $targetCard) {
            return null;
        }
        if ($sourceCard !== null && $parent !== $sourceCard.'.settings.card'
            && $this->tree()->value($this->document, $parent.'.type') !== 'container') {
            return null;
        }

        $this->adjustMenuSubmenusForMove($from, $parent, $index);
        $moved = $this->tree()->move($this->document, $from, $parent, $index);
        if ($moved === null) {
            return null;
        }
        $this->selected = $moved;
        $this->activeParent = $parent;
        $this->syncSelection();
        $this->persistPage();

        return $moved;
    }

    public function toggleBlockVisibility(string $path): void
    {
        $block = $this->tree()->get($this->document, $path);
        if (! $block) {
            return;
        }

        $this->pushHistory();
        $this->tree()->setValue($this->document, $path.'.hidden', ! ($block['hidden'] ?? false));
        $this->persistPage();
    }

    public function renameBlock(string $path, string $label): void
    {
        if (! $this->tree()->get($this->document, $path)) {
            return;
        }

        $this->tree()->setValue($this->document, $path.'.label', trim(mb_substr($label, 0, 60)));
        $this->persistPage();
    }

    public function moveLayer(string $from, string $to, string $place): void
    {
        if ($from === '' || $from === $to || ! $this->tree()->get($this->document, $from)) {
            return;
        }
        if ($this->tree()->isDescendant($to, $from)) {
            return;
        }

        if ($place === 'end') {
            $parent = $to;
            $index = PHP_INT_MAX;
        } else {
            $parent = (string) ($this->tree()->parent($to) ?? '');
            $index = $this->tree()->index($to);
        }

        $this->pushHistory();
        $this->adjustMenuSubmenusForMove($from, $parent, $index);
        $moved = $this->tree()->move($this->document, $from, $parent, $index);
        if ($moved === null) {
            return;
        }
        $this->selected = $moved;
        $this->activeParent = $parent;
        $this->syncSelection();
        $this->persistPage();
    }

    public function updateInlineValue(string $path, string $key, string $value): void
    {
        if (! in_array($key, ['title', 'subtitle', 'body', 'label'], true)) {
            return;
        }
        if (! $this->tree()->get($this->document, $path)) {
            return;
        }

        $value = trim(mb_substr($value, 0, 2000));
        $previous = (string) $this->tree()->value($this->document, $path.'.settings.'.$key, '');
        if ($value === $previous) {
            return;
        }

        $this->pushHistory();
        $this->tree()->setValue($this->document, $path.'.settings.'.$key, $value);
        $this->persistPage();
    }

    /**
     * Writes an uploaded file path (video, poster, …) into a block's settings.
     *
     * Only `upload` fields of the target block are accepted, and the value must
     * sit inside the configured upload directory — the event itself can be
     * forged from the browser, so it validates everything before touching the
     * document. The replaced file is deleted once nothing references it.
     */
    #[On('pb-field-set')]
    public function setUploadedField(string $block, string $key, string $value): void
    {
        $node = $this->tree()->get($this->document, $block);

        if (! is_array($node)) {
            return;
        }

        $field = $this->uploadFieldOf((string) ($node['type'] ?? ''), $key);

        if (! is_array($field) || ($field['type'] ?? '') !== 'upload') {
            return;
        }

        if (! is_string($value)) {
            return;
        }

        $kind = (string) ($field['kind'] ?? AssetStorage::KIND_VIDEO);
        $storage = app(AssetStorage::class);

        if ($value !== '' && ! $storage->isStored($value, $kind)) {
            return;
        }

        $previous = (string) $this->tree()->value($this->document, $block.'.settings.'.$key, '');

        if ($value === $previous) {
            return;
        }

        $this->pushHistory();
        $this->tree()->setValue($this->document, $block.'.settings.'.$key, $value);
        $this->persistPage();

        if ($previous !== '' && ! $this->documentReferences($previous)) {
            $storage->delete($previous, $kind);
        }
    }

    /**
     * Resolve the upload field a `pb-field-set` key points at: a plain
     * top-level key ("video") or a repeater slot ("ads.0.video"). Any other
     * shape returns null, so a forged key can never reach the document.
     */
    private function uploadFieldOf(string $type, string $key): ?array
    {
        $fields = app(ComponentRegistry::class)->get($type)['fields'] ?? [];
        $segments = explode('.', $key);
        $field = is_array($fields) ? ($fields[$segments[0]] ?? null) : null;

        if (count($segments) === 1) {
            return is_array($field) ? $field : null;
        }

        if (count($segments) !== 3 || ! is_array($field) || ($field['type'] ?? '') !== 'repeater' || ! is_numeric($segments[1])) {
            return null;
        }

        $subfield = data_get($field, 'subfields.'.$segments[2]);

        return is_array($subfield) ? $subfield : null;
    }

    /**
     * Does any part of the document still point at this stored path?
     */
    private function documentReferences(string $needle): bool
    {
        $walk = function (array $values) use (&$walk, $needle): bool {
            foreach ($values as $value) {
                if (is_string($value) && $value === $needle) {
                    return true;
                }

                if (is_array($value) && $walk($value)) {
                    return true;
                }
            }

            return false;
        };

        return $walk($this->document);
    }

    public function applyTemplate(string $key): void
    {
        $template = config("page-builder.templates.{$key}");

        if (! is_array($template)) {
            $this->addError('template', 'الگوی درخواستی یافت نشد.');
            return;
        }

        $this->pushHistory();
        $this->document = [];

        foreach ((array) data_get($template, 'blocks', []) as $definition) {
            $block = $this->makeBlock((string) data_get($definition, 'type', ''), (array) data_get($definition, 'settings', []));
            if ($block) {
                $this->document[] = $block;
            }
        }

        $this->selected = count($this->document) ? '0' : null;
        $this->activeParent = '';
        $this->resetErrorBag();
        $this->persistPage();
    }

    public function copyBlock(): void
    {
        if ($this->selected === null) {
            return;
        }
        $this->clipboard = $this->tree()->get($this->document, $this->selected) ?? [];
    }

    public function pasteBlock(): void
    {
        if (! $this->clipboard || ! isset($this->clipboard['type'])) {
            $this->addError('clipboard', 'ابتدا یک المان را کپی کنید.');
            return;
        }

        $this->pushHistory();
        $parent = $this->activeParent;
        if ($this->selected !== null) {
            $parent = (string) ($this->tree()->parent($this->selected) ?? '');
        }
        $copy = json_decode(json_encode($this->clipboard), true);
        $cardRoot = $this->sliderRootForCardPath($parent);
        if ($cardRoot !== null && (! $this->isValidSliderCardTree([$copy])
            || ($parent !== $cardRoot.'.settings.card' && $this->tree()->value($this->document, $parent.'.type') !== 'container'))) {
            $this->addError('clipboard', 'فقط المانهای مجاز کارت را میتوانید در این بخش قرار دهید.');
            return;
        }

        $index = $this->selected === null ? PHP_INT_MAX : $this->tree()->index($this->selected) + 1;
        $this->adjustMenuSubmenus($parent, fn (array $items) => MenuSubmenuRefs::childInserted($items, $index));
        $this->selected = $this->tree()->insert($this->document, $parent, $index, $copy);
        $this->resetErrorBag();
        $this->persistPage();
    }

    private function isValidSliderCardTree(array $blocks): bool
    {
        $allowed = ['container', 'heading', 'text', 'image', 'button', 'icon', 'divider', 'spacer'];
        foreach ($blocks as $block) {
            if (! is_array($block) || ! in_array($block['type'] ?? null, $allowed, true)) {
                return false;
            }

            $children = $block['children'] ?? [];
            if (! is_array($children) || ($block['type'] !== 'container' && $children !== [])) {
                return false;
            }
            if (! $this->isValidSliderCardTree($children)) {
                return false;
            }
        }

        return true;
    }

    public function prepareExport(): void
    {
        $this->exportText = (string) json_encode([
            'settings' => $this->pageSettings,
            'document' => $this->document,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public function importDocument(): void
    {
        $payload = json_decode($this->importText, true);

        if (! is_array($payload) || ! is_array(data_get($payload, 'document')) || count(data_get($payload, 'document')) > 100) {
            $this->addError('importText', 'ساختار فایل معتبر نیست.');
            return;
        }

        $blocks = [];
        foreach (data_get($payload, 'document') as $definition) {
            if (! is_array($definition) || ! $this->registry()->get((string) data_get($definition, 'type', ''))) {
                $this->addError('importText', 'یکی از المانهای فایل شناخته شده نیست.');
                return;
            }
            $block = $this->makeBlock((string) $definition['type'], (array) data_get($definition, 'settings', []));
            if ($block) {
                $blocks[] = $block;
            }
        }

        $this->pushHistory();
        $this->document = $blocks;
        $this->pageSettings = array_merge($this->pageSettings, (array) data_get($payload, 'settings', []));
        $this->selected = count($blocks) ? '0' : null;
        $this->activeParent = '';
        $this->importText = '';
        $this->resetErrorBag();
        $this->persistPage();
    }

    public function clearPage(): void
    {
        $this->pushHistory();
        $this->document = [];
        $this->selected = null;
        $this->activeParent = '';
        $this->persistPage();
    }

    public function toggleDevice(string $path, string $device): void
    {
        $current = (bool) $this->tree()->value($this->document, $path.'.devices.'.$device, true);
        $this->tree()->setValue($this->document, $path.'.devices.'.$device, ! $current);
        $this->persistPage();
    }

    public function addStyleItem(string $path): void
    {
        $styles = (array) $this->tree()->value($this->document, $path.'.settings.styles', []);
        $styles[] = ['property' => 'width', 'breakpoint' => '', 'dark' => false, 'value' => '', 'unit' => ''];
        $this->tree()->setValue($this->document, $path.'.settings.styles', array_values($styles));
        $this->persistPage();
    }

    /** Builder device => breakpoint the declaration stores its value under. */
    private const DEVICE_BREAKPOINTS = ['mobile' => 'max-sm', 'tablet' => 'md', 'desktop' => 'xl', 'wide' => '2xl'];

    /** The styles panel edits one mode at a time; anything but dark means light. */
    public function setStyleMode(string $mode): void
    {
        if (! in_array($mode, ['light', 'dark'], true)) {
            return;
        }

        $this->styleMode = $mode;
    }

    /**
     * One named control in the styles panel: find-or-create the declaration
     * for (property, device, dark) and write the value. No index arithmetic in
     * the UI — the panel always targets a property, never a row.
     */
    public function setStyleValue(string $path, string $property, string $device, string $mode, string $value, string $unit = ''): void
    {
        $definition = app(TailwindCatalog::class)->property($property);
        if ($definition === null || ! $this->tree()->get($this->document, $path)) {
            return;
        }

        $breakpoint = self::DEVICE_BREAKPOINTS[$device] ?? '';
        $dark = $mode === 'dark';
        $value = trim($value);

        $styles = (array) $this->tree()->value($this->document, $path.'.settings.styles', []);

        if ($value === '') {
            // An emptied control removes the declaration — like Elementor's reset.
            $styles = array_values(array_filter($styles, fn (array $item): bool => ! (
                ($item['property'] ?? '') === $property && ($item['breakpoint'] ?? '') === $breakpoint && (bool) ($item['dark'] ?? false) === $dark
            ), ARRAY_FILTER_USE_BOTH));
            $this->tree()->setValue($this->document, $path.'.settings.styles', $styles);
            $this->persistPage();
            return;
        }

        $index = $this->findStyleIndex($styles, $property, $breakpoint, $dark);
        if ($index === null) {
            $styles[] = ['property' => $property, 'breakpoint' => $breakpoint, 'dark' => $dark, 'value' => '', 'unit' => ''];
            $index = count($styles) - 1;
        }

        $styles[$index]['value'] = $definition['kind'] === 'scale' && $unit !== '' ? (string) (float) $value : $value;
        $styles[$index]['unit'] = $unit;
        $this->tree()->setValue($this->document, $path.'.settings.styles', array_values($styles));
        $this->persistPage();
    }

    /** Remove every declaration (light + dark) of one property for a device. */
    public function clearStyleValue(string $path, string $property, string $device): void
    {
        if (! $this->tree()->get($this->document, $path)) {
            return;
        }

        $breakpoint = self::DEVICE_BREAKPOINTS[$device] ?? '';
        $styles = (array) $this->tree()->value($this->document, $path.'.settings.styles', []);
        $styles = array_values(array_filter($styles, fn (array $item): bool => ! (
            ($item['property'] ?? '') === $property && ($item['breakpoint'] ?? '') === $breakpoint
        ), ARRAY_FILTER_USE_BOTH));
        $this->tree()->setValue($this->document, $path.'.settings.styles', $styles);
        $this->persistPage();
    }

    /** @return int|null */
    private function findStyleIndex(array $styles, string $property, string $breakpoint, bool $dark): ?int
    {
        foreach ($styles as $index => $item) {
            if (($item['property'] ?? '') === $property
                && ($item['breakpoint'] ?? '') === $breakpoint
                && (bool) ($item['dark'] ?? false) === $dark) {
                return (int) $index;
            }
        }

        return null;
    }

    public function removeStyleItem(string $path, int $index): void
    {
        $styles = (array) $this->tree()->value($this->document, $path.'.settings.styles', []);
        unset($styles[$index]);
        $this->tree()->setValue($this->document, $path.'.settings.styles', array_values($styles));
        $this->persistPage();
    }

    /** Changing the property invalidates a value captured for the previous one. */
    public function setStyleProperty(string $path, int $index, string $property): void
    {
        $styles = (array) $this->tree()->value($this->document, $path.'.settings.styles', []);
        if (! isset($styles[$index])) {
            return;
        }

        $styles[$index]['property'] = $property;
        $styles[$index]['value'] = '';
        $styles[$index]['unit'] = '';
        $this->tree()->setValue($this->document, $path.'.settings.styles', array_values($styles));
        $this->persistPage();
    }

    /** A preset token carries no unit — picking one must drop the old unit. */
    public function setStylePreset(string $path, int $index, string $preset): void
    {
        $styles = (array) $this->tree()->value($this->document, $path.'.settings.styles', []);
        if (! isset($styles[$index])) {
            return;
        }

        $styles[$index]['value'] = $preset;
        $styles[$index]['unit'] = '';
        $this->tree()->setValue($this->document, $path.'.settings.styles', array_values($styles));
        $this->persistPage();
    }

    public function setTokenValue(string $type, string $id, string $field, mixed $value): void
    {
        if (! array_key_exists($type, DesignTokens::TYPES) || ! in_array($field, ['label', 'value'], true)) {
            return;
        }
        $cleanId = preg_replace('/[^a-zA-Z0-9\-]/', '', $id) ?? '';
        if ($cleanId === '') {
            return;
        }
        $tokens = DesignTokens::normalize($this->pageSettings['design_tokens'] ?? []);
        if (! isset($tokens[$type][$cleanId])) {
            $tokens[$type][$cleanId] = ['label' => $cleanId, 'value' => ''];
        }
        $tokens[$type][$cleanId][$field] = (string) $value;
        $this->pageSettings['design_tokens'] = $tokens;
        $this->persistPage();
    }

    public function addToken(string $type): void
    {
        if (! array_key_exists($type, DesignTokens::TYPES)) {
            return;
        }
        $tokens = DesignTokens::normalize($this->pageSettings['design_tokens'] ?? []);
        $id = 'token-'.substr(md5(uniqid('', true)), 0, 8);
        $tokens[$type][$id] = [
            'label' => 'توکن جدید',
            'value' => $type === 'color' ? '#18b7a5' : ($type === 'size' ? '16px' : (string) config('page-builder.fonts.default', 'system')),
        ];
        $this->pageSettings['design_tokens'] = $tokens;
        $this->persistPage();
    }

    public function removeToken(string $type, string $id): void
    {
        if (! array_key_exists($type, DesignTokens::TYPES)) {
            return;
        }
        $tokens = DesignTokens::normalize($this->pageSettings['design_tokens'] ?? []);
        unset($tokens[$type][$id]);
        $this->pageSettings['design_tokens'] = $tokens;
        $this->persistPage();
    }

    public function selectedTrail(): array
    {
        $trail = [['path' => '', 'label' => 'صفحه']];
        $cardRoot = $this->selected === null ? null : $this->sliderRootForCardPath($this->selected);
        if ($cardRoot !== null) {
            $trail[] = ['path' => $cardRoot, 'label' => 'اسلایدر پیشرفته داینامیک'];
            $remainder = substr($this->selected, strlen($cardRoot.'.settings.card.'));
            $path = $cardRoot.'.settings.card';
            foreach (explode('.children.', $remainder) as $segment) {
                $path .= ($path === $cardRoot.'.settings.card' ? '.' : '.children.').$segment;
                $settings = (array) $this->tree()->value($this->document, $path.'.settings', []);
                $type = (string) $this->tree()->value($this->document, $path.'.type');
                $trail[] = ['path' => $path, 'label' => SliderCardElements::label($type, $settings)];
            }

            return $trail;
        }

        $segments = $this->selected === null ? [] : explode('.children.', $this->selected);
        $path = '';

        foreach ($segments as $segment) {
            $path = $path === '' ? $segment : $path.'.children.'.$segment;
            $type = (string) $this->tree()->value($this->document, $path.'.type');
            $trail[] = [
                'path' => $path,
                'label' => (string) data_get($this->registry()->get($type), 'label', $type),
            ];
        }

        return $trail;
    }

    public function activeParentLabel(): string
    {
        if ($this->activeParent === '') {
            return 'صفحه';
        }

        if (str_ends_with($this->activeParent, '.settings.card')) {
            return 'قالب کارت اسلایدر';
        }

        $type = (string) $this->tree()->value($this->document, $this->activeParent.'.type');
        if ($this->sliderRootForCardPath($this->activeParent) !== null) {
            return SliderCardElements::label($type, (array) $this->tree()->value($this->document, $this->activeParent.'.settings', []));
        }

        return (string) data_get($this->registry()->get($type), 'label', $type);
    }

    private function pageSettingRules(): array
    {
        $color = ['nullable', 'string', 'max:40', 'regex:/^(#[0-9a-fA-F]{3,8}|rgba?\([0-9.,\s%]+\))$/'];

        return [
            'pageSettings.font' => ['nullable', Rule::in(array_keys(app(FontRegistry::class)->options()))],
            'pageSettings.background' => $color,
            'pageSettings.background_dark' => $color,
            'pageSettings.text' => $color,
            'pageSettings.text_dark' => $color,
            'pageSettings.accent' => $color,
            'pageSettings.radius' => 'nullable|numeric|min:0|max:120',
            'pageSettings.container_mode' => ['nullable', Rule::in(['site', 'custom'])],
            'pageSettings.container_width' => ['nullable', static function (string $attribute, mixed $value, \Closure $fail): void {
                if (! PageWidth::isValid($value)) {
                    $fail(PageWidth::INVALID_MESSAGE);
                }
            }],
            'pageSettings.container_unit' => ['nullable', Rule::in(PageWidth::UNITS)],
            'pageSettings.site_header' => 'nullable|boolean',
            'pageSettings.site_footer' => 'nullable|boolean',
        ];
    }

    public function save(): void
    {
        $this->validate($this->pageSettingRules());
        $this->validatePageWidthPairs();
        $this->markExplicitPageWidths();
        $this->persistPage();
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
            'components' => $this->registry()->all(),
            'groups' => $this->registry()->paletteGroups(),
            'categories' => $this->registry()->categories(),
            'fonts' => app(FontRegistry::class)->options(),
            'fieldPresentation' => app(FieldPresentation::class),
            'selectionTrail' => $this->selectedTrail(),
            'activeParentLabel' => $this->activeParentLabel(),
            'designDevice' => $this->designDevice,
            'designTokens' => DesignTokens::normalize($this->pageSettings['design_tokens'] ?? []),
            'layers' => app(\Elearnac\PageBuilder\Services\LayerNavigator::class)->tree($this->document),
        ]);
    }
}
