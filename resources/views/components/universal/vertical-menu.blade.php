@php
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    $tree = app(\Elearnac\PageBuilder\Services\MenuSource::class)->tree($settings);
    $accordion = (bool) $setting('accordion', true);
    $showIcons = (bool) $setting('show_icons', true);
    $menuStyle = app(\Elearnac\PageBuilder\Services\MenuStyle::class);
    $transition = $menuStyle->transitionAttributes($menuStyle->animation($settings));
    $scopeClass = 'pb-menu-blade-'.substr(md5((string) $path), 0, 10);
    $css = $menuStyle->css('.'.$scopeClass, $settings, 'vertical');
    $classes = trim('pb-menu pb-menu-vertical '.$catalog->classes($settings));
    $href = static fn (array $node): string => $editable ? '#' : (string) $node['url'];
    $rootKey = $path !== '' ? $path : 'root';
@endphp
<div class="{{ $classes }} {{ $scopeClass }}" style="{{ $style }}" data-pb-menu="vertical"
    x-data="{
        accordion: {{ $accordion ? 'true' : 'false' }},
        openKeys: [],
        closedKeys: [],
        isOpen(k) { return this.accordion ? this.openKeys.indexOf(k) !== -1 : this.closedKeys.indexOf(k) === -1; },
        toggle(k) {
            if (this.accordion) { this.openKeys = this.openKeys.indexOf(k) !== -1 ? [] : [k]; return; }
            this.closedKeys = this.closedKeys.indexOf(k) !== -1
                ? this.closedKeys.filter(x => x !== k)
                : this.closedKeys.concat([k]);
        }
    }">
    <style>{!! $css !!}</style>

    @if ($tree === [])
        @if ($editable)
            <p class="pb-menu-empty">منویی ساخته نشده است. «منبع آیتمها» را روی دستهبندیها بگذارید یا با دکمه‌های تورفتگی، آیتمها را زیر هم بچینید.</p>
        @endif
    @else
        @include('page-builder::components.partials.menu-nodes', [
            'nodes' => $tree,
            'level' => 0,
            'parentKey' => $rootKey,
        ])
    @endif
</div>
