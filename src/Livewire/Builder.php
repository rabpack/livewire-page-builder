<?php

namespace Elearnac\PageBuilder\Livewire;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Masmerise\Toaster\Toaster;
use Elearnac\PageBuilder\ComponentRegistry;
use Elearnac\PageBuilder\Models\BuilderPage;
use Elearnac\PageBuilder\Services\DocumentTree;
use Elearnac\PageBuilder\Services\FieldPresentation;
use Elearnac\PageBuilder\Services\FontRegistry;
use Elearnac\PageBuilder\Services\RevisionService;
use Elearnac\PageBuilder\Support\DesignTokens;
use Elearnac\PageBuilder\Support\PageWidth;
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
        'font' => 'site',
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
    public string $fileKey = 'images';
    public string $filePath = 'settings.images';
    public string $device = 'desktop';
    public string $designDevice = 'desktop';
    public string $styleMode = 'light';
    public ?string $savedAt = null;
    public int $previewVersion = 0;
    public array $history = [];
    public int $historyIndex = -1;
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

        $editRoute = (string) config('page-builder.edit_route', 'panel.page.edit');
        $this->editUrl = Route::has($editRoute) ? route($editRoute, $this->pageSlug) : null;

        $viewRoute = (string) config('page-builder.view_route', 'page.index');
        $this->publicUrl = Route::has($viewRoute) ? route($viewRoute, $this->pageSlug) : null;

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
        $this->validate(['revisionLabel' => 'nullable|string|max:120']);
        $label = trim($this->revisionLabel);
        $label = $label !== '' ? $label : 'نسخه '.now()->format('Y/m/d H:i');
        app(RevisionService::class)->create($this->pageId, $this->document, $this->pageSettings, $label);
        $this->revisionLabel = '';
        unset($this->revisions);
        Toaster::success('نسخه جدید صفحه ذخیره شد.');
    }

    public function restoreRevision(string $id): void
    {
        $revision = $this->ownedRevision($id);
        if (! $revision) {
            Toaster::error('نسخه مورد نظر یافت نشد.');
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
        Toaster::success('نسخه صفحه بازیابی شد.');
    }

    public function deleteRevision(string $id): void
    {
        $revision = $this->ownedRevision($id);
        if (! $revision) {
            Toaster::error('نسخه مورد نظر یافت نشد.');
            return;
        }
        app(RevisionService::class)->delete($revision);
        unset($this->revisions);
        Toaster::success('نسخه حذف شد.');
    }

    private function ownedRevision(string $id): ?object
    {
        return app(RevisionService::class)->forPage($this->pageId)
            ->firstWhere('id', (int) $id);
    }

    public function updated(string $name): void
    {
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

        $this->persistPage();
    }

    private function pushHistory(): void
    {
        $this->history = array_slice($this->history, 0, $this->historyIndex + 1);
        $this->history[] = $this->document;
        if (count($this->history) > 30) {
            array_shift($this->history);
        }
        $this->historyIndex = count($this->history) - 1;
    }

    public function undo(): void
    {
        if ($this->historyIndex <= 0) {
            return;
        }
        $this->historyIndex--;
        $this->document = $this->history[$this->historyIndex];
        $this->selected = count($this->document) ? '0' : null;
        $this->activeParent = '';
        $this->persistPage();
    }

    public function redo(): void
    {
        if ($this->historyIndex >= count($this->history) - 1) {
            return;
        }
        $this->historyIndex++;
        $this->document = $this->history[$this->historyIndex];
        $this->selected = count($this->document) ? '0' : null;
        $this->activeParent = '';
        $this->persistPage();
    }

    private function commitHistory(): void
    {
        if (($this->history[$this->historyIndex] ?? null) === $this->document) {
            return;
        }

        $this->history = array_slice($this->history, 0, $this->historyIndex + 1);
        $this->history[] = $this->document;
        if (count($this->history) > 30) {
            array_shift($this->history);
        }
        $this->historyIndex = count($this->history) - 1;
    }

    private function persistPage(): void
    {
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
        $this->previewVersion++;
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

        if (in_array($type, self::GRID_TYPES, true)) {
            $block['children'] = $this->gridSlots((int) ($block['settings']['columns'] ?? 3));
        }

        return $block;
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

    public function dropBlock(string $type, int $index, string $parent = ''): void
    {
        $this->pushHistory();
        if (str_starts_with($type, 'move:')) {
            $this->moveBlockTo(substr($type, 5), $parent, $index);
            return;
        }

        $block = $this->makeBlock($type);
        if (! $block) {
            return;
        }

        $this->selected = $this->tree()->insert($this->document, $parent, $index, $block);
        $this->activeParent = $this->canHaveChildren($type) ? $this->selected : $parent;
        $this->syncGridColumns($parent);
        $this->syncSelection();
        $this->persistPage();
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
        if ($this->designDevice !== 'desktop') {
            $path .= 'responsive.'.$this->designDevice.'.';
        }

        return $path.$key;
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
        if ($device === 'desktop') {
            return;
        }

        if ($this->selected) {
            $type = (string) data_get($this->document, $this->selected.'.type');
            $fields = array_keys($this->registry()->get($type)['fields'] ?? []);
            foreach ($fields as $key) {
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

    public function setAddTarget(string $path): void
    {
        $this->activeParent = $this->tree()->get($this->document, $path) && $this->canHaveChildren((string) data_get($this->document, $path.'.type')) ? $path : '';
    }

    public function clearAddTarget(): void
    {
        $this->activeParent = '';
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

        if (! is_numeric($id) || $this->selected === null || ! $this->tree()->get($this->document, $this->selected)) {
            return;
        }

        $id = (int) $id;
        $path = $this->filePath ?: $this->fileSettingPath($this->fileKey);
        $this->tree()->setValue($this->document, $path, [$id]);
        $this->persistPage();
    }

    #[On('pb-remove-file')]
    public function removeSelectedFile(int $id): void
    {
        if ($this->selected === null) {
            return;
        }

        $path = $this->filePath ?: $this->fileSettingPath($this->fileKey);
        $images = array_values(array_filter(
            (array) $this->tree()->value($this->document, $path, []),
            fn ($image) => (int) $image !== $id
        ));
        $this->tree()->setValue($this->document, $path, $images);
        $this->persistPage();
    }

    public function removeImage(int $index, ?string $key = null): void
    {
        if ($this->selected === null) {
            return;
        }
        if ($key !== null) {
            $this->setFileKey($key);
        }
        $path = $this->filePath ?: $this->fileSettingPath($this->fileKey);
        $images = (array) $this->tree()->value($this->document, $path, []);
        unset($images[$index]);
        $this->tree()->setValue($this->document, $path, array_values($images));
        $this->persistPage();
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
            $item[$subfield] = $fieldType === 'number' ? 0 : '';
        }
        $path = $this->selected.'.settings.'.$key;
        $items = (array) $this->tree()->value($this->document, $path, []);
        $items[] = $item;
        $this->tree()->setValue($this->document, $path, $items);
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
        $this->persistPage();
    }

    public function addFormField(): void
    {
        $this->addRepeaterItem('fields');
    }

    public function removeFormField(int $index): void
    {
        $this->removeRepeaterItem('fields', $index);
    }

    public function registry(): ComponentRegistry
    {
        return app(ComponentRegistry::class);
    }

    public function addBlock(string $type, ?string $parent = null): void
    {
        $this->pushHistory();
        $block = $this->makeBlock($type);
        if (! $block) {
            return;
        }

        $parent ??= $this->activeParent;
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
        $this->pushHistory();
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
        $this->activeParent = $parent;
        $this->syncSelection();
        $this->persistPage();
    }

    public function moveBlock(string $path, int $direction): void
    {
        $this->pushHistory();
        $moved = $this->tree()->swap($this->document, $path, $direction);
        if ($moved === null) {
            return;
        }
        $this->selected = $moved;
        $this->persistPage();
    }

    public function duplicateBlock(string $path): void
    {
        $this->pushHistory();
        $copy = $this->tree()->duplicate($this->document, $path);
        if ($copy === null) {
            return;
        }
        $this->selected = $copy;
        $this->syncSelection();
        $this->persistPage();
    }

    public function moveBlockTo(string $from, string $parent, int $index): void
    {
        $moved = $this->tree()->move($this->document, $from, $parent, $index);
        if ($moved === null) {
            return;
        }
        $this->selected = $moved;
        $this->activeParent = $parent;
        $this->syncSelection();
        $this->persistPage();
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
        $index = $this->selected === null ? PHP_INT_MAX : $this->tree()->index($this->selected) + 1;
        $this->selected = $this->tree()->insert($this->document, $parent, $index, $copy);
        $this->resetErrorBag();
        $this->persistPage();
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
            'value' => $type === 'color' ? '#18b7a5' : ($type === 'size' ? '16px' : 'site'),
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

        $type = (string) $this->tree()->value($this->document, $this->activeParent.'.type');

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
        Toaster::success('تغییرات صفحه با موفقیت ذخیره شد.');
    }

    public function back()
    {
        $editRoute = (string) config('page-builder.edit_route', 'panel.page.edit');

        if ($this->pageId && Route::has($editRoute)) {
            return redirect()->route($editRoute, $this->pageSlug);
        }

        return redirect()->route(config('page-builder.back_route', 'panel.page.index'));
    }

    public function render()
    {
        return view('page-builder::builder.builder', [
            'components' => $this->registry()->all(),
            'groups' => $this->registry()->groups(),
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
