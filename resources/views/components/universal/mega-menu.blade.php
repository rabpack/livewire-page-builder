@php
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    $tree = app(\Elearnac\PageBuilder\Services\MenuSource::class)->tree($settings);
    $showIcons = (bool) $setting('show_icons', true);
    $menuStyle = app(\Elearnac\PageBuilder\Services\MenuStyle::class);
    $burgerLabel = trim(strip_tags((string) $setting('burger_label', 'منو'))) ?: 'منو';
    $burgerIcon = \Elearnac\PageBuilder\Support\MenuItems::safeIcon((string) $setting('burger_icon', 'far fa-bars'));
    // One CSS scope per block instance: several menus on one page must not
    // share their hover colours or drawer width.
    $scopeClass = 'pb-menu-blade-'.substr(md5((string) $path), 0, 10);
    // $hosted = hung under a bar item → the bar owns the drawer, so no CSS
    // for one is emitted here at all.
    $css = $menuStyle->css('.'.$scopeClass, $settings, 'mega', $hosted);
    $classes = trim('pb-menu pb-menu-mega '.$catalog->classes($settings).($editable ? ' pb-menu-edit' : ''));
    // In the builder the click must never navigate away from the canvas.
    $href = static fn (array $node): string => $editable ? '#' : (string) $node['url'];
@endphp
<div class="{{ $classes }} {{ $scopeClass }}" style="{{ $style }}" data-pb-menu="mega"
    x-data="{ drawer: false, toggleDrawer() { this.drawer = !this.drawer; } }">
    <style>{!! $css !!}</style>

    @if ($tree === [])
        @if ($editable)
            <p class="pb-menu-empty">منویی ساخته نشده است. «منبع آیتمها» را روی دستهبندیها بگذارید یا آیتم دستی بسازید؛ هر آیتم بالایی یک ستون میشود.</p>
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

        <div class="pb-mega-cols" :class="drawer && 'pb-menu-is-open'">
            @foreach ($tree as $node)
                @php($kids = (array) ($node['children'] ?? []))
                <div class="pb-mega-col">
                    <a class="pb-menu-item pb-mega-heading" href="{{ $href($node) }}">
                        @if ($showIcons && $node['icon'] !== '')<i class="{{ $node['icon'] }}"></i>@endif
                        <span class="pb-menu-label">{{ $node['label'] }}</span>
                    </a>
                    @if ($kids !== [])
                        @include('page-builder::components.partials.menu-rows', ['rows' => $kids, 'showIcons' => $showIcons])
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
