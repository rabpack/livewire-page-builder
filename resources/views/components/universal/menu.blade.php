@php
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    $tree = app(\Elearnac\PageBuilder\Services\MenuSource::class)->tree($settings);
    $children = (array) $children;
    $trigger = (string) $setting('trigger', 'hover') === 'click' ? 'click' : 'hover';
    $showIcons = (bool) $setting('show_icons', true);
    $menuStyle = app(\Elearnac\PageBuilder\Services\MenuStyle::class);
    $transition = $menuStyle->transitionAttributes($menuStyle->animation($settings));
    $burgerLabel = trim(strip_tags((string) $setting('burger_label', 'منو'))) ?: 'منو';
    $burgerIcon = \Elearnac\PageBuilder\Support\MenuItems::safeIcon((string) $setting('burger_icon', 'far fa-bars'));
    // One CSS scope per block instance: several menus on one page must not
    // share their hover colours or drawer width.
    $scopeClass = 'pb-menu-blade-'.substr(md5((string) $path), 0, 10);
    $css = $menuStyle->css('.'.$scopeClass, $settings, 'bar');
    $classes = trim('pb-menu pb-menu-bar '.$catalog->classes($settings).($editable ? ' pb-menu-edit' : ''));
    // In the builder the click must never navigate away from the canvas.
    $href = static fn (array $node): string => $editable ? '#' : (string) $node['url'];
    $childrenPath = $path === '' ? '' : $path.'.children';
    $layerNames = app(\Elearnac\PageBuilder\Services\LayerNavigator::class);
@endphp
<nav class="{{ $classes }} {{ $scopeClass }}" style="{{ $style }}" data-pb-menu="bar"
    x-data="{
        open: -1,
        drawer: false,
        editable: {{ $editable ? 'true' : 'false' }},
        trigger: '{{ $trigger }}',
        isMobile: () => window.matchMedia('(max-width:767px)').matches,
        hover(i, has) {
            if (this.isMobile()) return;
            if (this.trigger === 'click') { if (!has) this.open = -1; return; }
            this.open = has ? i : -1;
        },
        leave() { if (this.isMobile()) return; this.open = -1; },
        tap(e, i, has) {
            if (this.editable) {
                e.preventDefault();
                if (has) this.open = this.open === i ? -1 : i;
                return;
            }
            if (!this.isMobile()) {
                if (this.trigger !== 'click' || !has) return;
                e.preventDefault();
                this.open = this.open === i ? -1 : i;
                return;
            }
            // First tap on an item with a submenu opens it and keeps the
            // drawer; only the second tap (or a plain link) navigates and
            // closes the drawer.
            if (!has) { this.drawer = false; return; }
            if (this.open !== i) { e.preventDefault(); this.open = i; } else { this.open = -1; this.drawer = false; }
        },
        toggleDrawer() { this.drawer = !this.drawer; if (this.drawer) this.open = -1; }
    }"
    @mouseleave="leave()">
    <style>{!! $css !!}</style>

    @if ($tree === [])
        @if ($editable)
            <p class="pb-menu-empty">منویی ساخته نشده است. «منبع آیتمها» را روی دستهبندیها بگذارید یا آیتم دستی بسازید، سپس برای هر آیتم بالایی یک زیرمنو انتخاب کنید.</p>
        @endif
    @else
        <button type="button" class="pb-menu-burger" @click="toggleDrawer()"
            :aria-expanded="drawer ? 'true' : 'false'" aria-haspopup="true" aria-label="{{ $burgerLabel }}">
            @if ($burgerIcon !== '')<i class="{{ $burgerIcon }}"></i>@endif
            <span class="pb-menu-label">{{ $burgerLabel }}</span>
        </button>
        <div class="pb-menu-backdrop" x-show="drawer" x-cloak @click="drawer = false"></div>

        <ul class="pb-menu-bar-list" :class="drawer && 'pb-menu-is-open'">
            @foreach ($tree as $index => $node)
                @php
                    $kids = (array) ($node['children'] ?? []);
                    // A top item opens its attached child element; without one it
                    // falls back to its own nested rows. A stale index (child
                    // deleted or wrong type) degrades to the rows, never to a
                    // random element.
                    $childIndex = \Elearnac\PageBuilder\Support\MenuItems::submenuIndex($node, $children);
                    $child = $childIndex === null ? null : ($children[$childIndex] ?? null);
                    $hasPanel = $child !== null || $kids !== [];
                    $isMega = $child !== null && (string) $child['type'] === 'mega-menu';
                    $childLabel = $child === null ? '' : $layerNames->labelOf($child);
                @endphp
                <li class="pb-menu-node{{ $isMega ? ' pb-menu-node-mega' : '' }}"
                    @mouseenter="hover({{ $index }}, {{ $hasPanel ? 'true' : 'false' }})">
                    <a class="pb-menu-item" href="{{ $href($node) }}"
                        @click="tap($event, {{ $index }}, {{ $hasPanel ? 'true' : 'false' }})"
                        @if ($hasPanel) :aria-expanded="open === {{ $index }} ? 'true' : 'false'" @endif>
                        @if ($showIcons && $node['icon'] !== '')<i class="{{ $node['icon'] }}"></i>@endif
                        <span class="pb-menu-label">{{ $node['label'] }}</span>
                        @if ($hasPanel)<i class="far fa-chevron-down pb-menu-chevron"></i>@endif
                    </a>

                    @if ($hasPanel)
                        <div class="pb-menu-panel" x-show="open === {{ $index }}" x-cloak{!! $transition !!}>
                            @if ($child === null)
                                @include('page-builder::components.partials.menu-rows', ['rows' => $kids, 'showIcons' => $showIcons])
                            @elseif ($editable)
                                <p class="pb-menu-hint">زیرمنوی این آیتم: «{{ $childLabel }}» — فرزندان این المان در پایین صفحه ویرایش میشوند.</p>
                            @else
                                @php
                                    // Only a menu submenu knows what `hosted` means, so only it
                                    // receives the flag — every other element type would reject
                                    // an unknown mount argument.
                                    $mountProps = app(\Elearnac\PageBuilder\ComponentRegistry::class)->mountProps($child['type'], [
                                        'settings' => $child['settings'],
                                        'children' => $child['children'] ?? [],
                                        'editable' => false,
                                        'path' => $childrenPath.'.'.$childIndex,
                                        'device' => $device ?? 'desktop',
                                    ]);
                                    if (in_array($child['type'], ['mega-menu', 'vertical-menu'], true)) {
                                        $mountProps['hosted'] = true;
                                    }
                                @endphp
                                @livewire('page-builder.component.'.$child['type'], $mountProps, key($childrenPath.'.'.$childIndex.'-'.$child['type']))
                            @endif
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif

    {{-- The child elements (and their drop strips) live INSIDE the nav: a
         Livewire component may only have one root element, so they can never
         be siblings of it. --}}
    @if ($editable)
        @include('page-builder::components.partials.children', ['children' => $children, 'path' => $path, 'editable' => $editable])
    @endif
</nav>
