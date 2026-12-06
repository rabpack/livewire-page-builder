<?php

namespace Elearnac\PageBuilder\Livewire\Components;

use Elearnac\PageBuilder\ComponentRegistry;
use Elearnac\PageBuilder\Support\StructuralClasses;
use Elearnac\PageBuilder\Services\DynamicData;
use Elearnac\PageBuilder\Services\MediaResolver;
use Elearnac\PageBuilder\Services\ResponsiveSettings;
use Elearnac\PageBuilder\Services\StyleCompiler;
use Illuminate\Support\Collection;

class UniversalBlock extends BlockComponent
{
    public string $type = '';
    public string $view = '';

    /**
     * True when this element hangs inside a bar's panel. A menu submenu in
     * that position must not fold into its own phone drawer — the bar that
     * opened it already owns one.
     */
    public bool $hosted = false;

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
        parent::mount($settings, $children, $editable, $path, $selectedPath, $device, $previewVersion);
        $this->type = $type;
        $this->view = $view;
        $this->hosted = $hosted;
    }

    public function setting(string $key, mixed $default = null): mixed
    {
        $value = $this->responsive()->value($this->settings, $key, null, $this->device);

        if ($value === null) {
            // Documents saved before a field existed (or hand-written documents)
            // fall back to the registry defaults so the widget still renders.
            $value = app(ComponentRegistry::class)->defaults($this->type)[$key] ?? $default;
        }

        return $value;
    }

    public function render()
    {
        $definition = app(ComponentRegistry::class)->get($this->type) ?: [];
        $view = 'page-builder::components.universal.'.$this->view;
        if (! view()->exists($view)) {
            $view = 'page-builder::components.universal.container';
        }

        $responsive = app(ResponsiveSettings::class);
        $settings = $responsive->resolve($this->settings, $this->device);
        $source = (string) ($settings['source'] ?? data_get($definition, 'source', 'static'));
        $items = app(DynamicData::class)->items($source, $settings);
        $media = app(MediaResolver::class);
        $rawImage = $this->setting('image');
        $imageIds = is_array($rawImage) ? $rawImage : [];
        $images = $media->urls($settings['images'] ?? $imageIds);
        $image = $media->url($imageIds[0] ?? (is_bool($rawImage) ? null : $rawImage));
        $rawIconImage = $this->setting('icon_image');
        $iconImage = $media->url(is_array($rawIconImage) ? ($rawIconImage[0] ?? null) : $rawIconImage);
        $variant = (string) ($settings['variant'] ?? data_get($definition, 'variant', $this->type));
        $style = app(StyleCompiler::class)->variables($this->settings, $this->device);
        $classes = app(StyleCompiler::class)->classes($settings);

        // Structural classes (row tracks / column span) must describe EVERY
        // device, so they are computed from the raw document settings — the
        // resolved settings of the previewed device would drop the others.
        $structuralClasses = StructuralClasses::classes($this->type, $this->settings);

        return view($view, [
            'definition' => $definition,
            'type' => $this->type,
            'items' => $items,
            'images' => $images,
            'image' => $image,
            'iconImage' => $iconImage,
            'variant' => $variant,
            'style' => $style,
            'classes' => $classes,
            'structuralClasses' => $structuralClasses,
        ])
            ->with([
                'settings' => $settings,
                'gridVariables' => $responsive->gridVariables($this->settings),
                'children' => $this->children,
                'editable' => $this->editable,
                'path' => $this->path,
                'selected' => $this->selectedPath,
                'device' => $this->device,
                'previewVersion' => $this->previewVersion,
                'components' => app(ComponentRegistry::class)->all(),
                'setting' => fn (string $key, mixed $default = null) => $this->setting($key, $default),
                'responsiveValue' => fn (string $forDevice, string $key, mixed $default = null) => $responsive->value($this->settings, $key, $default, $forDevice),
                'items' => $items instanceof Collection ? $items : collect($items),
            ]);
    }
}
