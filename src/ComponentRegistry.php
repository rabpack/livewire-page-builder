<?php

namespace Elearnac\PageBuilder;

use Elearnac\PageBuilder\Support\ElementAttributes;
use Elearnac\PageBuilder\Support\Fields;
use Elearnac\PageBuilder\Support\FormFieldCatalog;
use Elearnac\PageBuilder\Support\LocalizedText;

final class ComponentRegistry
{
    public function all(): array
    {
        $components = config('page-builder.components', []);

        // Every element — current or future — ships the shared width, identity
        // and visual Tailwind style fields. Reusable, nothing to configure per
        // element. `+=` keeps a component's own definition when it already has
        // one of these keys (so a widget can still label it for its own job).
        foreach ($components as $type => $component) {
            $components[$type]['fields'] = ['width_mode' => Fields::widthMode()]
                + ($components[$type]['fields'] ?? []);
            $components[$type]['fields'] += [
                ElementAttributes::ID_KEY => Fields::htmlId(),
                ElementAttributes::CLASS_KEY => Fields::customClass(),
                ElementAttributes::CATEGORY_KEY => Fields::category(),
                ElementAttributes::INTERACTIONS_KEY => Fields::interactions(),
            ];
            $components[$type]['fields']['styles'] ??= Fields::styles();
        }

        // Element names follow the application language (config('app.locale')):
        // Persian comes from the config values above, English from
        // resources/lang/en/elements.php. Every surface that shows a name —
        // palette, layers, search, the settings header — reads this registry,
        // so they all switch language together.
        foreach ($components as $type => $component) {
            $components[$type]['label'] = LocalizedText::get(
                "page-builder::elements.{$type}.label",
                (string) ($component['label'] ?? $type)
            );
            $components[$type]['group'] = LocalizedText::get(
                "page-builder::elements.{$type}.group",
                (string) ($component['group'] ?? 'عمومی')
            );
        }

        return $components;
    }

    public function get(string $type): ?array
    {
        return $this->all()[$type] ?? null;
    }

    /**
     * `user`  — the designer may tune this element per device (the default).
     * `auto`  — the element adapts itself; per-device editing is locked so a
     *           value cannot be written into an internal responsive system
     *           (a menu drawer, a free-canvas coordinate) and break the page.
     */
    public function responsiveMode(string $type): string
    {
        return ($this->get($type)['responsive'] ?? 'user') === 'auto' ? 'auto' : 'user';
    }

    public function defaults(string $type): array
    {
        $component = $this->get($type);

        if (! $component) {
            return [];
        }

        $defaults = [];
        foreach ($component['fields'] ?? [] as $key => $field) {
            $defaults[$key] = $field['default'] ?? '';
        }

        return $defaults;
    }

    public function classes(string $group = 'container'): string
    {
        $framework = config('page-builder.framework', 'tailwind');

        return config("page-builder.framework_classes.{$framework}.{$group}", '');
    }

    public function groups(): array
    {
        $groups = [];
        foreach ($this->all() as $type => $component) {
            $group = $component['group'] ?? 'عمومی';
            $groups[$group][$type] = $component;
        }
        return $groups;
    }

    /**
     * Palette groups: every registry component plus one draggable entry per
     * standalone form field, so a field can be dropped anywhere on the canvas.
     *
     * @return array<string, array<string, array<string, string>>>
     */
    public function paletteGroups(): array
    {
        $groups = $this->groups();

        // The palette section that holds the standalone form fields; its name
        // follows the application language like every other element name.
        $formFieldsGroup = LocalizedText::get('page-builder::form-fields.palette_group', 'فیلدهای فرم');

        foreach (FormFieldCatalog::groups() as $group) {
            foreach ($group['types'] as $type => $label) {
                // reCAPTCHA is configured with the site/secret keys of a form,
                // so it only exists inside the form's own field list.
                if ($type === 'recaptcha') {
                    continue;
                }

                $groups[$formFieldsGroup]['input:'.$type] = [
                    'label' => $label,
                    'icon' => $group['icon'],
                ];
            }
        }

        return $groups;
    }

    public function categories(): array
    {
        $model = config('page-builder.catalog.category_model');
        if (! $model || ! class_exists($model)) {
            return [];
        }

        $label = config('page-builder.catalog.category_label', 'title');

        return $model::query()->limit(200)->pluck($label, 'id')->all();
    }

    public function fontOptions(): array
    {
        return app(\Elearnac\PageBuilder\Services\FontRegistry::class)->options();
    }

    public function isUniversal(string $type): bool
    {
        $component = $this->get($type);

        $class = $component['class'] ?? null;

        return $class !== null && is_a($class, \Elearnac\PageBuilder\Livewire\Components\UniversalBlock::class, true);
    }

    public function mountProps(string $type, array $props): array
    {
        $component = $this->get($type);
        if (! $component || ! $this->isUniversal($type)) {
            return $props;
        }

        $props['type'] = $type;
        $props['view'] = (string) ($component['view'] ?? 'text');

        return $props;
    }

    public function search(string $term): array
    {
        $term = trim(mb_strtolower($term));
        if ($term === '') {
            return $this->all();
        }

        return array_filter($this->all(), function (array $component, string $type) use ($term) {
            return str_contains(mb_strtolower((string) ($component['label'] ?? '')), $term)
                || str_contains(mb_strtolower($type), $term)
                || str_contains(mb_strtolower((string) ($component['group'] ?? '')), $term);
        }, ARRAY_FILTER_USE_BOTH);
    }
}
