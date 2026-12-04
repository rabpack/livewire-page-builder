@php
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    $tree = app(\Elearnac\PageBuilder\Services\MenuSource::class)->tree($settings);
    $mode = (string) $setting('menu_mode', 'simple') === 'mega' ? 'mega' : 'simple';
    $trigger = (string) $setting('trigger', 'hover') === 'click' ? 'click' : 'hover';
    $showIcons = (bool) $setting('show_icons', true);
    // One CSS scope per block instance: several menus on one page must not
    // share their hover colours or panel sizes.
    $scopeClass = 'pb-menu-'.substr(md5((string) $path), 0, 10);
    $css = app(\Elearnac\PageBuilder\Services\MenuStyle::class)->css('.'.$scopeClass, $settings, 'bar');
    $classes = trim('pb-menu pb-menu-bar '.$catalog->classes($settings));
    $href = static fn (array $node): string => $editable ? '#' : (string) $node['url'];
@endphp
<div class="{{ $classes }} {{ $scopeClass }}" style="{{ $style }}" data-pb-menu="bar" data-pb-menu-mode="{{ $mode }}">
    <style>{!! $css !!}</style>

    @if ($tree === [] && $editable)
        <p class="pb-menu-empty">منویی ساخته نشده است. از تنظیمات این المان، «منبع آیتمها» را روی دستهبندیها بگذارید یا آیتم دستی بسازید.</p>
    @endif

    <ul class="pb-menu-list pb-menu-bar-list">
        @foreach ($tree as $node)
            @php($kids = (array) ($node['children'] ?? []))
            <li class="pb-menu-node"
                x-data="{ open: false }"
                @if ($trigger === 'hover')
                    @mouseenter="open = true" @mouseleave="open = false"
                @else
                    @click="if (! open) { $event.preventDefault(); open = true; }" @click.outside="open = false"
                @endif
                @if ($kids !== []) :aria-expanded="open ? 'true' : 'false'" @endif>
                <a class="pb-menu-item" href="{{ $href($node) }}">
                    @if ($showIcons && $node['icon'] !== '')<i class="{{ $node['icon'] }}"></i>@endif
                    {{ $node['label'] }}
                    @if ($kids !== [])<i class="far fa-chevron-down pb-menu-chevron"></i>@endif
                </a>

                @if ($kids !== [])
                    <div class="pb-menu-panel" x-show="open" x-cloak>
                        @if ($mode === 'mega')
                            <div class="pb-menu-mega">
                                @foreach ($kids as $child)
                                    @php($grandkids = (array) ($child['children'] ?? []))
                                    <div class="pb-menu-col">
                                        <a class="pb-menu-item" href="{{ $href($child) }}">
                                            @if ($showIcons && $child['icon'] !== '')<i class="{{ $child['icon'] }}"></i>@endif
                                                {{ $child['label'] }}
                                        </a>
                                        @if ($grandkids !== [])
                                            <div class="pb-menu-sub">
                                                @foreach ($grandkids as $grand)
                                                    <a class="pb-menu-item" href="{{ $href($grand) }}">
                                                        @if ($showIcons && $grand['icon'] !== '')<i class="{{ $grand['icon'] }}"></i>@endif
                                                    {{ $grand['label'] }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="pb-menu-sub">
                                @foreach ($kids as $child)
                                    @php($grandkids = (array) ($child['children'] ?? []))
                                    <div class="pb-menu-group">
                                        <a class="pb-menu-item" href="{{ $href($child) }}">
                                            @if ($showIcons && $child['icon'] !== '')<i class="{{ $child['icon'] }}"></i>@endif
                                            {{ $child['label'] }}
                                        </a>
                                        @if ($grandkids !== [])
                                            <div class="pb-menu-subsub">
                                                @foreach ($grandkids as $grand)
                                                    <a class="pb-menu-item" href="{{ $href($grand) }}">
                                                        @if ($showIcons && $grand['icon'] !== '')<i class="{{ $grand['icon'] }}"></i>@endif
                                                {{ $grand['label'] }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif
            </li>
        @endforeach
    </ul>
</div>
