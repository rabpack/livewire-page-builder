@php
    /**
     * تبهای دستهبندی — a declarative filter for any other element AND a
     * container that gives every tab its own panel of child elements.
     *
     * The tab names the id of the element it drives (`target`); every element
     * on the page already publishes its own `data-pb-category` token. One
     * delegated script matches the two, so this element never needs to know
     * what it is filtering and no two blueprints ever reference each other.
     *
     * The panels are grouped from each child's own `settings.tab`, so the
     * parent never keeps a second copy of the layout. On the published page
     * only the active panel is printed as visible; in the builder every panel
     * stays open, because content you cannot see cannot be edited.
     *
     * All four owner rules hold: complete light/dark colour pairs, every
     * size/colour/alignment a control, a touch-scrollable row that never
     * overflows at 390px, and wording that fits any project.
     */
    $scope = 'pb-ft-'.substr(md5((string) $path), 0, 10);

    $hex = static function (mixed $value, string $fallback): string {
        $value = trim((string) $value);

        if ($value === '') {
            return $fallback;
        }

        return preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $value) === 1 ? $value : $fallback;
    };
    $num = static function (mixed $value, int $fallback, int $min, int $max): int {
        $value = filter_var($value, FILTER_VALIDATE_INT);

        return $value === false ? $fallback : max($min, min($max, (int) $value));
    };
    $oneOf = static fn (mixed $value, array $allowed, string $fallback): string => in_array((string) $value, $allowed, true) ? (string) $value : $fallback;
    /** Only a plain icon class list survives — never a quote or a bracket. */
    $icon = static fn (mixed $value): string => trim(preg_replace('/[^a-zA-Z0-9 _:-]/', '', (string) $value) ?? '');

    $justify = ['start' => 'flex-start', 'center' => 'center', 'end' => 'flex-end', 'between' => 'space-between'];
    $justifyValue = $justify[$oneOf($setting('justify'), array_keys($justify), 'center')] ?? 'center';

    $target = ltrim(trim((string) $setting('target')), '#');
    $showIcons = (bool) $setting('show_icons', true);
    $mobileScroll = (bool) $setting('mobile_scroll', true);
    $shadow = (bool) $setting('shadow', false);
    $fullWidth = (bool) $setting('full_width', false);
    $fontWeight = $oneOf($setting('font_weight'), ['400', '500', '600', '700'], '400');

    // The RAW row position is the panel index a child stores in `settings.tab`,
    // so a row is never skipped — an empty label simply gets a numbered one.
    // Dropping a row here would shift every panel under its children's feet.
    $tabs = [];
    foreach ((array) $setting('tabs', []) as $row) {
        if (! is_array($row)) {
            $row = [];
        }
        $position = count($tabs);
        $label = trim((string) ($row['label'] ?? ''));
        $tabs[] = [
            'label' => $label !== '' ? $label : 'تب '.($position + 1),
            'key' => trim((string) ($row['key'] ?? '')),
            'icon' => $showIcons ? $icon($row['icon'] ?? '') : '',
        ];
    }

    // The published page opens on one configured tab; a stale index (tabs
    // were removed since) falls back to the first one instead of an empty page.
    $activeIndex = $tabs === [] ? 0 : max(0, min($num($setting('active_tab'), 0, 0, 19), count($tabs) - 1));

    $vars = implode(';', [
        '--ft-bar:'.$hex($setting('bar_bg'), '#ffffff'),
        '--ft-bar-d:'.$hex($setting('bar_bg_dark'), '#0f172a'),
        '--ft-bar-border:'.$hex($setting('bar_border'), '#e2e8f0'),
        '--ft-bar-border-d:'.$hex($setting('bar_border_dark'), '#334155'),
        '--ft-active-bg:'.$hex($setting('active_bg'), '#18b7a5'),
        '--ft-active-bg-d:'.$hex($setting('active_bg_dark'), '#22d3ee'),
        '--ft-active-text:'.$hex($setting('active_text'), '#ffffff'),
        '--ft-active-text-d:'.$hex($setting('active_text_dark'), '#04212b'),
        '--ft-idle-bg:'.$hex($setting('idle_bg'), '#f1f5f9'),
        '--ft-idle-bg-d:'.$hex($setting('idle_bg_dark'), '#1e293b'),
        '--ft-idle-text:'.$hex($setting('idle_text'), '#475569'),
        '--ft-idle-text-d:'.$hex($setting('idle_text_dark'), '#cbd5e1'),
        '--ft-idle-border:'.$hex($setting('idle_border'), '#e2e8f0'),
        '--ft-idle-border-d:'.$hex($setting('idle_border_dark'), '#334155'),
        '--ft-idle-hover:'.$hex($setting('idle_hover_bg'), '#e2e8f0'),
        '--ft-idle-hover-d:'.$hex($setting('idle_hover_bg_dark'), '#334155'),
        '--ft-panel-bg:'.$hex($setting('panel_bg'), '#ffffff'),
        '--ft-panel-bg-d:'.$hex($setting('panel_bg_dark'), '#0f172a'),
        '--ft-panel-border:'.$hex($setting('panel_border'), '#e2e8f0'),
        '--ft-panel-border-d:'.$hex($setting('panel_border_dark'), '#334155'),
        '--ft-font:'.$num($setting('font_size'), 14, 10, 24).'px',
        '--ft-weight:'.$fontWeight,
        '--ft-icon:'.$num($setting('icon_size'), 15, 10, 32).'px',
        '--ft-px:'.$num($setting('item_pad_x'), 16, 4, 64).'px',
        '--ft-py:'.$num($setting('item_pad_y'), 9, 2, 40).'px',
        '--ft-item-radius:'.$num($setting('item_radius'), 999, 0, 999).'px',
        '--ft-item-flex:'.($fullWidth ? '1 1 0' : '0 0 auto'),
        '--ft-bar-radius:'.$num($setting('bar_radius'), 16, 0, 999).'px',
        '--ft-bar-pad:'.$num($setting('bar_pad'), 6, 0, 48).'px',
        '--ft-gap:'.$num($setting('gap'), 8, 0, 48).'px',
        '--ft-justify:'.$justifyValue,
        '--ft-panel-gap:'.$num($setting('panel_gap'), 12, 0, 64).'px',
        '--ft-panel-radius:'.$num($setting('panel_radius'), 16, 0, 999).'px',
        '--ft-panel-pad:'.$num($setting('panel_padding'), 16, 0, 64).'px',
        '--ft-panel-min:'.$num($setting('panel_min_height'), 0, 0, 1200).'px',
        '--ft-shadow:'.($shadow ? '0 8px 24px rgba(15,23,42,.10)' : 'none'),
        '--ft-shadow-d:'.($shadow ? '0 8px 24px rgba(0,0,0,.35)' : 'none'),
    ]);
@endphp
{{-- The root must always exist: a Livewire component view without a root tag throws. --}}
<div style="display: contents">
    <style>
        .pb-filter-off{display:none!important}
        .{{ $scope }}{box-sizing:border-box;padding:var(--ft-bar-pad);background:var(--ft-bar);border:1px solid var(--ft-bar-border);border-radius:var(--ft-bar-radius);box-shadow:var(--ft-shadow)}
        .{{ $scope }} .pb-ft-row{display:flex;flex-wrap:wrap;align-items:center;justify-content:var(--ft-justify);gap:var(--ft-gap)}
        .{{ $scope }} .pb-ft-item{display:inline-flex;align-items:center;gap:.5em;flex:var(--ft-item-flex);box-sizing:border-box;white-space:nowrap;margin:0;padding:var(--ft-py) var(--ft-px);font:inherit;font-size:var(--ft-font);font-weight:var(--ft-weight);line-height:1.4;cursor:pointer;border:1px solid var(--ft-idle-border);border-radius:var(--ft-item-radius);background:var(--ft-idle-bg);color:var(--ft-idle-text);transition:background-color .18s ease,color .18s ease,border-color .18s ease,transform .18s ease}
        .{{ $scope }} .pb-ft-full .pb-ft-item{min-width:max-content}
        .{{ $scope }} .pb-ft-item:hover{background:var(--ft-idle-hover);transform:translateY(-1px)}
        .{{ $scope }} .pb-ft-item:focus-visible{outline:2px solid var(--ft-active-bg);outline-offset:2px}
        .{{ $scope }} .pb-ft-item.is-active{background:var(--ft-active-bg);border-color:var(--ft-active-bg);color:var(--ft-active-text);font-weight:700}
        .{{ $scope }} .pb-ft-item.is-active:hover{background:var(--ft-active-bg)}
        .{{ $scope }} .pb-ft-item i{font-size:var(--ft-icon)}
        .dark .{{ $scope }}{background:var(--ft-bar-d);border-color:var(--ft-bar-border-d);box-shadow:var(--ft-shadow-d)}
        .dark .{{ $scope }} .pb-ft-item{background:var(--ft-idle-bg-d);color:var(--ft-idle-text-d);border-color:var(--ft-idle-border-d)}
        .dark .{{ $scope }} .pb-ft-item:hover{background:var(--ft-idle-hover-d)}
        .dark .{{ $scope }} .pb-ft-item.is-active{background:var(--ft-active-bg-d);border-color:var(--ft-active-bg-d);color:var(--ft-active-text-d)}
        .dark .{{ $scope }} .pb-ft-item:focus-visible{outline-color:var(--ft-active-bg-d)}
        .pb-ft-panel{box-sizing:border-box;margin-top:var(--ft-panel-gap);padding:var(--ft-panel-pad);min-height:var(--ft-panel-min);background:var(--ft-panel-bg);border:1px solid var(--ft-panel-border);border-radius:var(--ft-panel-radius)}
        .pb-ft-panel[hidden]{display:none}
        .dark .pb-ft-panel{background:var(--ft-panel-bg-d);border-color:var(--ft-panel-border-d)}
        .pb-ft-panel-head{display:flex;align-items:center;gap:.5rem;margin:0 0 .75rem;padding:.35rem .6rem;border:1px dashed var(--ft-bar-border);border-radius:8px;color:var(--ft-idle-text);font-size:12px;font-weight:600}
        .dark .pb-ft-panel-head{border-color:var(--ft-bar-border-d);color:var(--ft-idle-text-d)}
        .pb-ft-panel-head i{color:var(--ft-active-bg)}
        .pb-ft-flash{animation:pb-ft-flash 1.1s ease}
        @keyframes pb-ft-flash{0%,40%{box-shadow:0 0 0 3px var(--ft-active-bg)}100%{box-shadow:0 0 0 0 transparent}}
        @media (max-width:640px){
            .{{ $scope }} .pb-ft-item{padding:var(--ft-py) calc(var(--ft-px) * .8)}
            .pb-ft-panel{padding:calc(var(--ft-panel-pad) * .75)}
            @if ($mobileScroll)
                .{{ $scope }} .pb-ft-row{flex-wrap:nowrap;overflow-x:auto;scrollbar-width:none;scroll-snap-type:x proximity;-webkit-overflow-scrolling:touch;padding-bottom:2px}
                .{{ $scope }} .pb-ft-row::-webkit-scrollbar{display:none}
                .{{ $scope }} .pb-ft-item{scroll-snap-align:start}
            @endif
        }
        @media (prefers-reduced-motion:reduce){
            .{{ $scope }} .pb-ft-item{transition:none}
            .{{ $scope }} .pb-ft-item:hover{transform:none}
            .pb-ft-flash{animation:none}
        }
    </style>

    @if ($tabs === [])
        @if ($editable)
            <nav class="pb-filter-tabs {{ $scope }}" data-pb-filter-tabs data-pb-filter-target="{{ $target }}" style="{{ $vars }};" aria-label="فیلتر دستهبندی">
                <div class="pb-ft-row">
                    <p class="pb-ft-placeholder" style="margin:0;padding:var(--ft-py) var(--ft-px);color:var(--ft-idle-text);font-size:var(--ft-font)">
                        حداقل یک تب بسازید و شناسه المان هدف را وارد کنید.
                    </p>
                </div>
            </nav>
        @endif
        {{-- An unconfigured element must never print an empty box on the
             published page, but a child already placed here is never lost. --}}
        @include('page-builder::components.partials.children', ['children' => $children, 'gridZone' => false])
    @else
        <div class="pb-ft-group" style="{{ $vars }};">
            <nav class="pb-filter-tabs {{ $scope }}"
                 data-pb-filter-tabs
                 data-pb-filter-target="{{ $target }}"
                 data-pb-ft-id="{{ $scope }}"
                 data-pb-ft-active="{{ $activeIndex }}"
                 aria-label="فیلتر دستهبندی">
                <div class="pb-ft-row{{ $fullWidth ? ' pb-ft-full' : '' }}">
                    @foreach ($tabs as $index => $tab)
                        @php $isActive = $index === $activeIndex; @endphp
                        <button type="button"
                                class="pb-ft-item{{ $isActive ? ' is-active' : '' }}"
                                data-filter="{{ $tab['key'] }}"
                                aria-pressed="{{ $isActive ? 'true' : 'false' }}">
                            @if ($tab['icon'] !== '')
                                <i class="{{ $tab['icon'] }}" aria-hidden="true"></i>
                            @endif
                            <span>{{ $tab['label'] }}</span>
                        </button>
                    @endforeach
                </div>
            </nav>

            @foreach ($tabs as $index => $tab)
                @php $panelHidden = (! $editable && $index !== $activeIndex) ? 'hidden' : ''; @endphp
                <div class="pb-ft-panel" data-pb-ft-owner="{{ $scope }}" data-pb-ft-panel="{{ $index }}" {{ $panelHidden }}>
                    @if ($editable)
                        <p class="pb-ft-panel-head"><i class="far fa-layer-group" aria-hidden="true"></i> محتوای تب «{{ $tab['label'] }}»</p>
                    @endif
                    @include('page-builder::components.partials.filter-tabs-panel', [
                        'tabIndex' => $index,
                        'label' => $tab['label'],
                    ])
                </div>
            @endforeach
        </div>

        @if ($editable && $target === '')
            <p style="margin:.5rem 0 0;font-size:12px;color:#64748b">
                شناسه المان هدف هنوز وارد نشده؛ تبها فعلاً اثری ندارند.
            </p>
        @endif

        @once
            @include('page-builder::components.partials.filter-tabs-script')
        @endonce
    @endif
</div>
