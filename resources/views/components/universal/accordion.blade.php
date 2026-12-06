@php
    /**
     * اکاردیون — stacked collapsible panels.
     *
     * One Alpine root owns every panel, so «باز شدن تکی» can close a sibling
     * the moment another header is clicked. The open/closed state is a plain
     * class (never x-show): the body is a grid that animates 0fr → 1fr, which
     * gives a real height animation with no collapse plugin.
     *
     * Every colour is a light/dark pair and every size has a preset plus a
     * manual override, so the owner can change anything from the sidebar.
     */
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    $scope = 'pb-acc-'.substr(md5((string) $path), 0, 10);

    $hex = static function (mixed $value, string $fallback): string {
        $value = trim((string) $value);

        return preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $value) === 1 ? $value : $fallback;
    };
    $num = static function (mixed $value, int $fallback, int $min, int $max): int {
        $value = filter_var($value, FILTER_VALIDATE_INT);

        return $value === false ? $fallback : max($min, min($max, (int) $value));
    };
    $fa = static fn (int $value): string => str_replace(range('0', '9'), mb_str_split('۰۱۲۳۴۵۶۷۸۹'), (string) $value);

    $presets = [
        'xs' => ['padY' => 8, 'padX' => 12, 'font' => 13],
        'sm' => ['padY' => 10, 'padX' => 14, 'font' => 14],
        'md' => ['padY' => 14, 'padX' => 18, 'font' => 15],
        'lg' => ['padY' => 18, 'padX' => 22, 'font' => 17],
        'xl' => ['padY' => 24, 'padX' => 28, 'font' => 19],
    ];
    $preset = $presets[(string) $setting('size', 'md')] ?? $presets['md'];

    $padY = $setting('header_padding_y');
    $padX = $setting('header_padding_x');
    $font = $setting('font_size');
    $padY = is_numeric($padY) ? $num($padY, $preset['padY'], 0, 120) : $preset['padY'];
    $padX = is_numeric($padX) ? $num($padX, $preset['padX'], 0, 160) : $preset['padX'];
    $font = is_numeric($font) ? $num($font, $preset['font'], 10, 40) : $preset['font'];

    $radius = $num($setting('radius'), 10, 0, 60);
    $borderWidth = $num($setting('border_width'), 1, 0, 12);
    $gap = $num($setting('gap'), 12, 0, 100);
    $iconSize = $num($setting('icon_size'), 16, 8, 64);
    $showIcon = (bool) $setting('show_chevron', true);
    $showNumbers = (bool) $setting('show_numbers');
    $showDividers = (bool) $setting('show_dividers', true);
    $singleOpen = (bool) $setting('single_open', true);
    $rotate = (bool) $setting('icon_rotate', true);
    $iconAtStart = (string) $setting('icon_position', 'start') !== 'end';
    $animation = (string) $setting('open_animation', 'fade');
    $defaultOpen = $num($setting('default_open'), 0, 0, 500);
    $icon = \Elearnac\PageBuilder\Support\FontAwesomeIcon::normalize($setting('icon', 'far fa-chevron-down'));

    $items = (array) $setting('items', []);
    $initialOpen = [];
    foreach (array_values($items) as $index => $item) {
        $initialOpen[] = $defaultOpen > 0 && $index === $defaultOpen - 1;
    }

    $vars = implode(';', [
        '--acc-h-bg:'.$hex($setting('header_bg'), '#ffffff'),
        '--acc-h-bg-d:'.$hex($setting('header_bg_dark'), '#111827'),
        '--acc-h-fg:'.$hex($setting('header_text'), '#111827'),
        '--acc-h-fg-d:'.$hex($setting('header_text_dark'), '#f1f5f9'),
        '--acc-a-bg:'.$hex($setting('active_bg'), '#e0f2fe'),
        '--acc-a-bg-d:'.$hex($setting('active_bg_dark'), '#0c4a6e'),
        '--acc-a-fg:'.$hex($setting('active_text'), '#0369a1'),
        '--acc-a-fg-d:'.$hex($setting('active_text_dark'), '#e0f2fe'),
        '--acc-b-bg:'.$hex($setting('body_bg'), '#ffffff'),
        '--acc-b-bg-d:'.$hex($setting('body_bg_dark'), '#0f172a'),
        '--acc-b-fg:'.$hex($setting('body_text'), '#334155'),
        '--acc-b-fg-d:'.$hex($setting('body_text_dark'), '#cbd5e1'),
        '--acc-border:'.$hex($setting('border'), '#e2e8f0'),
        '--acc-border-d:'.$hex($setting('border_dark'), '#334155'),
        '--acc-icon:'.$hex($setting('icon_color'), '#0ea5e9'),
        '--acc-icon-d:'.$hex($setting('icon_color_dark'), '#38bdf8'),
        '--acc-icon-a:'.$hex($setting('icon_active'), '#0284c7'),
        '--acc-icon-a-d:'.$hex($setting('icon_active_dark'), '#7dd3fc'),
        '--acc-radius:'.$radius.'px',
        '--acc-bw:'.$borderWidth.'px',
        '--acc-gap:'.$gap.'px',
        '--acc-pad-y:'.$padY.'px',
        '--acc-pad-x:'.$padX.'px',
        '--acc-font:'.$font.'px',
        '--acc-icon-size:'.$iconSize.'px',
    ]);

    $classes = trim('pb-accordion '.$catalog->classes($settings).' pb-acc-anim-'.preg_replace('/[^a-z]/', '', $animation)
        .($showDividers ? ' pb-acc-divided' : '')
        .($rotate ? ' pb-acc-rot' : '')
        .($iconAtStart ? ' pb-acc-icon-start' : ' pb-acc-icon-end'));
@endphp
<div class="{{ $classes }} {{ $scope }}" style="{{ $style }}{{ $style !== '' ? ';' : '' }}{{ $vars }};">
    <style>
        .{{ $scope }} .pb-acc-list{display:flex;flex-direction:column;gap:var(--acc-gap)}
        .{{ $scope }} .pb-acc-item{border:var(--acc-bw) solid var(--acc-border);border-radius:var(--acc-radius);overflow:hidden;background:var(--acc-h-bg);transition:background .25s ease}
        .{{ $scope }} .pb-acc-item.pb-acc-open{background:var(--acc-a-bg)}
        .{{ $scope }}.pb-acc-divided .pb-acc-list{gap:0;border:var(--acc-bw) solid var(--acc-border);border-radius:var(--acc-radius);overflow:hidden}
        .{{ $scope }}.pb-acc-divided .pb-acc-item{border:0;border-radius:0;background:var(--acc-h-bg)}
        .{{ $scope }}.pb-acc-divided .pb-acc-item + .pb-acc-item{border-top:var(--acc-bw) solid var(--acc-border)}
        .{{ $scope }} .pb-acc-header{display:flex;align-items:center;gap:.6rem;width:100%;padding:var(--acc-pad-y) var(--acc-pad-x);background:var(--acc-h-bg);border:0;color:var(--acc-h-fg);font-size:var(--acc-font);font-weight:600;line-height:1.7;text-align:start;cursor:pointer;transition:background .25s ease,color .25s ease}
        .{{ $scope }} .pb-acc-header:hover{filter:brightness(.97)}
        .{{ $scope }} .pb-acc-item.pb-acc-open .pb-acc-header{background:var(--acc-a-bg);color:var(--acc-a-fg)}
        .{{ $scope }} .pb-acc-title{flex:1;min-width:0}
        .{{ $scope }} .pb-acc-num{opacity:.65;font-weight:700;margin-inline-end:.15rem}
        .{{ $scope }} .pb-acc-icon{font-size:var(--acc-icon-size);color:var(--acc-icon);transition:transform .25s ease,color .25s ease;flex:none}
        .{{ $scope }} .pb-acc-item.pb-acc-open .pb-acc-icon{color:var(--acc-icon-a)}
        .{{ $scope }}.pb-acc-icon-end .pb-acc-icon{margin-inline-start:auto}
        .{{ $scope }}.pb-acc-icon-start .pb-acc-icon{order:-1}
        .{{ $scope }}.pb-acc-rot .pb-acc-item.pb-acc-open .pb-acc-icon{transform:rotate(180deg)}
        .{{ $scope }} .pb-acc-body{display:grid;grid-template-rows:0fr;opacity:0;background:var(--acc-b-bg);color:var(--acc-b-fg);transition:grid-template-rows .3s ease,opacity .3s ease}
        .{{ $scope }} .pb-acc-item.pb-acc-open .pb-acc-body{grid-template-rows:1fr;opacity:1}
        .{{ $scope }} .pb-acc-body-inner{overflow:hidden;min-height:0;padding:0 var(--acc-pad-x);font-size:var(--acc-font);line-height:2}
        .{{ $scope }} .pb-acc-item.pb-acc-open .pb-acc-body-inner{padding-block:var(--acc-pad-y)}
        .{{ $scope }}.pb-acc-anim-fade .pb-acc-body{transition:opacity .25s ease}
        .{{ $scope }}.pb-acc-anim-fade .pb-acc-item:not(.pb-acc-open) .pb-acc-body{transition:opacity .25s ease,grid-template-rows 0s .25s}
        .{{ $scope }}.pb-acc-anim-zoom .pb-acc-body-inner{transform:scale(.97);transform-origin:top;transition:transform .3s ease}
        .{{ $scope }}.pb-acc-anim-zoom .pb-acc-item.pb-acc-open .pb-acc-body-inner{transform:none}
        .{{ $scope }}.pb-acc-anim-none .pb-acc-body,.{{ $scope }}.pb-acc-anim-none .pb-acc-body-inner{transition:none}
        .{{ $scope }} .pb-acc-empty{padding:1rem;border:1px dashed var(--acc-border);border-radius:var(--acc-radius);color:var(--acc-b-fg);opacity:.8;font-size:14px}
        .dark .{{ $scope }} .pb-acc-item,.dark .{{ $scope }} .pb-acc-header{background:var(--acc-h-bg-d)}
        .dark .{{ $scope }} .pb-acc-item.pb-acc-open,.dark .{{ $scope }} .pb-acc-item.pb-acc-open .pb-acc-header{background:var(--acc-a-bg-d);color:var(--acc-a-fg-d)}
        .dark .{{ $scope }} .pb-acc-header{color:var(--acc-h-fg-d)}
        .dark .{{ $scope }} .pb-acc-body{background:var(--acc-b-bg-d);color:var(--acc-b-fg-d)}
        .dark .{{ $scope }} .pb-acc-item,.dark .{{ $scope }}.pb-acc-divided .pb-acc-item + .pb-acc-item,.dark .{{ $scope }}.pb-acc-divided .pb-acc-list{border-color:var(--acc-border-d)}
        .dark .{{ $scope }} .pb-acc-icon{color:var(--acc-icon-d)}
        .dark .{{ $scope }} .pb-acc-item.pb-acc-open .pb-acc-icon{color:var(--acc-icon-a-d)}
    </style>

    @if (count($items) === 0)
        @if ($editable)
            <p class="pb-acc-empty">هنوز آیتمی نساخته‌اید. از دکمه «افزودن آیتم» در تنظیمات، اولین آیتم را اضافه کنید.</p>
        @endif
    @else
        <div class="pb-acc-list" x-data="{
            open: {{ json_encode($initialOpen) }},
            single: {{ $singleOpen ? 'true' : 'false' }},
            isOpen(i) { return this.open[i] === true },
            toggle(i) {
                const willOpen = !this.open[i];
                if (willOpen && this.single) { this.open = this.open.map((_, k) => k === i); return; }
                const next = [...this.open]; next[i] = willOpen; this.open = next;
            }
        }">
            @foreach (array_values($items) as $index => $item)
                @php
                    $title = trim((string) ($item['title'] ?? ''));
                    $body = trim((string) ($item['body'] ?? ''));
                    $itemId = $scope.'-item-'.$index;
                @endphp
                <div class="pb-acc-item" :class="isOpen({{ $index }}) && 'pb-acc-open'">
                    <button type="button" class="pb-acc-header" @click="toggle({{ $index }})"
                        :aria-expanded="isOpen({{ $index }}) ? 'true' : 'false'" aria-controls="{{ $itemId }}">
                        @if ($showNumbers)
                            <span class="pb-acc-num" aria-hidden="true">{{ $fa($index + 1) }}</span>
                        @endif
                        <span class="pb-acc-title">{{ $title !== '' ? $title : 'عنوان آیتم '.$fa($index + 1) }}</span>
                        @if ($showIcon)
                            <i class="{{ $icon }} pb-acc-icon" aria-hidden="true"></i>
                        @endif
                    </button>
                    <div class="pb-acc-body" id="{{ $itemId }}" role="region"
                        :aria-hidden="isOpen({{ $index }}) ? 'false' : 'true'" :inert="!isOpen({{ $index }})">
                        <div class="pb-acc-body-inner">
                            @if ($body !== '')
                                <p>{!! nl2br(e($body)) !!}</p>
                            @elseif ($editable)
                                <p>محتوای این آیتم را از تنظیمات بنویسید.</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
