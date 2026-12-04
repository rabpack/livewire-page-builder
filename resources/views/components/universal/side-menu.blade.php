@php
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    $tree = app(\Elearnac\PageBuilder\Services\MenuSource::class)->tree($settings);
    $accordion = (bool) $setting('accordion', true);
    $showIcons = (bool) $setting('show_icons', true);
    $scopeClass = 'pb-menu-'.substr(md5((string) $path), 0, 10);
    $css = app(\Elearnac\PageBuilder\Services\MenuStyle::class)->css('.'.$scopeClass, $settings, 'side');
    $classes = trim('pb-menu pb-menu-side '.$catalog->classes($settings));
@endphp
<div class="{{ $classes }} {{ $scopeClass }}" style="{{ $style }}" data-pb-menu="side">
    <style>{!! $css !!}</style>

    @if ($tree === [] && $editable)
        <p class="pb-menu-empty">منویی ساخته نشده است. از تنظیمات این المان، «منبع آیتمها» را روی دستهبندیها بگذارید یا آیتم دستی بسازید.</p>
    @endif

    {{-- One shared scope for the whole menu: `openKeys` (accordion, one at a
         time) and `closedKeys` (free mode, everything starts expanded). --}}
    <ul class="pb-menu-list" x-data="{ openKeys: [], closedKeys: [] }">
        @include('page-builder::components.partials.menu-side-nodes', [
            'nodes' => $tree,
            'keyPrefix' => '',
            'accordion' => $accordion,
            'showIcons' => $showIcons,
            'editable' => $editable,
        ])
    </ul>
</div>
