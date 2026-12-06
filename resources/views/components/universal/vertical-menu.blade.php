@php
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    $tree = app(\Elearnac\PageBuilder\Services\MenuSource::class)->tree($settings);
    $accordion = (bool) $setting('accordion', true);
    $showIcons = (bool) $setting('show_icons', true);
    $menuStyle = app(\Elearnac\PageBuilder\Services\MenuStyle::class);
    $transition = $menuStyle->transitionAttributes($menuStyle->animation($settings));
    $burgerLabel = trim(strip_tags((string) $setting('burger_label', 'منو'))) ?: 'منو';
    $burgerIcon = \Elearnac\PageBuilder\Support\MenuItems::safeIcon((string) $setting('burger_icon', 'far fa-bars'));
    // One CSS scope per block instance: several menus on one page must not
    // share their hover colours or drawer width.
    $scopeClass = 'pb-menu-blade-'.substr(md5((string) $path), 0, 10);
    // $hosted = hung under a bar item → the bar owns the drawer, so no CSS
    // for one is emitted here at all.
    $css = $menuStyle->css('.'.$scopeClass, $settings, 'vertical', $hosted);
    $classes = trim('pb-menu pb-menu-vertical '.$catalog->classes($settings).($editable ? ' pb-menu-edit' : ''));
    $href = static fn (array $node): string => $editable ? '#' : (string) $node['url'];
    $rootKey = $path !== '' ? $path : 'root';
@endphp
<div class="{{ $classes }} {{ $scopeClass }}" style="{{ $style }}" data-pb-menu="vertical"
    x-data="{
        drawer: false,
        toggleDrawer() { this.drawer = !this.drawer; },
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
        @unless ($hosted)
            <button type="button" class="pb-menu-burger" @click="toggleDrawer()"
                :aria-expanded="drawer ? 'true' : 'false'" aria-haspopup="true" aria-label="{{ $burgerLabel }}">
                @if ($burgerIcon !== '')<i class="{{ $burgerIcon }}"></i>@endif
                <span class="pb-menu-label">{{ $burgerLabel }}</span>
            </button>
            <div class="pb-menu-backdrop" x-show="drawer" x-cloak @click="drawer = false"></div>
        @endunless

        @include('page-builder::components.partials.menu-nodes', [
            'nodes' => $tree,
            'level' => 0,
            'parentKey' => $rootKey,
            'ulAttributes' => ' :class="drawer && \'pb-menu-is-open\'"',
        ])
    @endif
</div>
