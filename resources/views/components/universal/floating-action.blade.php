@php
    /**
     * دکمه شناور ارتباط — a floating stack of contact actions.
     *
     * Every link runs through the shared URL allow-list and every icon
     * through the icon sanitizer, so a hand-edited document can never turn a
     * contact button into a script. The only script flips `data-open`; the
     * collapse, the place, the sizes and both colour themes are controls.
     *
     * Owner's four standing rules hold: complete light/dark colour pairs
     * (each item carries its own), nothing hardcoded, thumb-sized and clear
     * of the edges at 390px, and wording that fits any project.
     */
    use Elearnac\PageBuilder\Support\MenuItems;
    use Elearnac\PageBuilder\Support\SafeUrl;

    $scope = 'pb-fab-'.substr(md5((string) $path), 0, 10);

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

    $items = [];
    foreach ((array) $setting('items', []) as $row) {
        if (! is_array($row)) {
            continue;
        }
        $label = trim((string) ($row['label'] ?? ''));
        $link = SafeUrl::sanitize((string) ($row['link'] ?? ''));
        $icon = MenuItems::safeIcon((string) ($row['icon'] ?? ''));

        if ($label === '' || $link === '#') {
            continue;
        }
        $items[] = [
            'label' => $label,
            'link' => $link,
            'icon' => $icon !== '' ? $icon : 'fas fa-comment-dots',
            'color' => $hex($row['color'] ?? '', '#18b7a5'),
            'color_dark' => $hex($row['color_dark'] ?? '', '#22d3ee'),
        ];
    }

    $position = $oneOf($setting('position'), ['br', 'bl', 'tr', 'tl'], 'bl');
    $direction = $oneOf($setting('direction'), ['vertical', 'horizontal'], 'vertical');
    $devices = $oneOf($setting('devices'), ['all', 'mobile', 'desktop'], 'all');
    $showLabels = (bool) $setting('show_labels', true);
    $radius = $num($setting('radius'), 999, 0, 999);
    $size = $num($setting('size'), 52, 32, 120);

    $collapsed = (bool) $setting('collapsed', true) && count($items) > 1;
    $toggleIcon = MenuItems::safeIcon((string) $setting('toggle_icon', 'fas fa-comment-dots'));
    $toggleIcon = $toggleIcon !== '' ? $toggleIcon : 'fas fa-comment-dots';

    $vars = implode(';', [
        '--fab-off:'.$num($setting('offset'), 18, 4, 120).'px',
        '--fab-size:'.$size.'px',
        '--fab-gap:'.$num($setting('gap'), 10, 0, 48).'px',
        '--fab-radius:'.$radius.'px',
        '--fab-z:'.$num($setting('z_index'), 60, 1, 1000),
        '--fab-font:'.$num($setting('font_size'), 13, 10, 24).'px',
        '--fab-label-bg:'.$hex($setting('label_bg'), '#0f172a'),
        '--fab-label-bg-d:'.$hex($setting('label_bg_dark'), '#f8fafc'),
        '--fab-label-text:'.$hex($setting('label_text'), '#ffffff'),
        '--fab-label-text-d:'.$hex($setting('label_text_dark'), '#0f172a'),
    ]);
@endphp
{{-- The root must always exist: a Livewire component view without a root tag throws. --}}
<div style="display: contents">
    @if ($items !== [])
        <style>
            .{{ $scope }}{position:fixed;z-index:var(--fab-z);display:flex;flex-direction:column;gap:var(--fab-gap);align-items:flex-start}
            .{{ $scope }}.pb-fab--br,.{{ $scope }}.pb-fab--tr{align-items:flex-end}
            .{{ $scope }}.pb-fab--bl,.{{ $scope }}.pb-fab--br{bottom:var(--fab-off)}
            .{{ $scope }}.pb-fab--bl,.{{ $scope }}.pb-fab--tl{left:var(--fab-off)}
            .{{ $scope }}.pb-fab--br,.{{ $scope }}.pb-fab--tr{right:var(--fab-off)}
            .{{ $scope }}.pb-fab--tr,.{{ $scope }}.pb-fab--tl{top:var(--fab-off)}
            .{{ $scope }}.pb-fab--horizontal{flex-direction:row}
            .{{ $scope }}.pb-fab--horizontal.pb-fab--br,.{{ $scope }}.pb-fab--horizontal.pb-fab--tr{flex-direction:row-reverse}
            .{{ $scope }} .pb-fab-items{display:flex;flex-direction:column;gap:var(--fab-gap);align-items:inherit;margin:0;padding:0;list-style:none}
            .{{ $scope }}.pb-fab--horizontal .pb-fab-items{flex-direction:inherit;align-items:center}
            .{{ $scope }}[data-collapsed="1"][data-open="0"] .pb-fab-items{display:none}
            .{{ $scope }} .pb-fab-item{display:inline-flex;align-items:center;gap:.6em;text-decoration:none}
            .{{ $scope }}.pb-fab--bl .pb-fab-item,.{{ $scope }}.pb-fab--tl .pb-fab-item{flex-direction:row}
            .{{ $scope }}.pb-fab--br .pb-fab-item,.{{ $scope }}.pb-fab--tr .pb-fab-item{flex-direction:row-reverse}
            .{{ $scope }} .pb-fab-btn{display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto;box-sizing:border-box;width:var(--fab-size);height:var(--fab-size);border-radius:var(--fab-radius);background:var(--fab-item-bg);color:var(--fab-item-text);font-size:calc(var(--fab-size) * .38);box-shadow:0 8px 20px rgba(15,23,42,.18);transition:transform .18s ease,box-shadow .18s ease}
            .{{ $scope }} .pb-fab-item:hover .pb-fab-btn,.{{ $scope }} .pb-fab-item:focus-visible .pb-fab-btn{transform:translateY(-2px) scale(1.04)}
            .{{ $scope }} .pb-fab-item:focus-visible{outline:none}
            .{{ $scope }} .pb-fab-item:focus-visible .pb-fab-btn{outline:2px solid currentColor;outline-offset:3px}
            .{{ $scope }} .pb-fab-label{display:inline-block;box-sizing:border-box;padding:.4em .75em;border-radius:.6rem;background:var(--fab-label-bg);color:var(--fab-label-text);font-size:var(--fab-font);line-height:1.4;white-space:nowrap;box-shadow:0 6px 16px rgba(15,23,42,.14);opacity:0;transform:translateY(4px);transition:opacity .18s ease,transform .18s ease}
            .{{ $scope }}.pb-fab--labels .pb-fab-label,.{{ $scope }} .pb-fab-item:hover .pb-fab-label,.{{ $scope }} .pb-fab-item:focus-visible .pb-fab-label{opacity:1;transform:none}
            .{{ $scope }} .pb-fab-toggle{display:inline-flex;align-items:center;justify-content:center;box-sizing:border-box;width:var(--fab-size);height:var(--fab-size);padding:0;border:0;border-radius:var(--fab-radius);background:var(--fab-toggle-bg);color:var(--fab-toggle-text);font-size:calc(var(--fab-size) * .4);cursor:pointer;box-shadow:0 10px 24px rgba(15,23,42,.22);transition:transform .2s ease,background-color .2s ease}
            .{{ $scope }}[data-open="1"] .pb-fab-toggle{transform:rotate(45deg)}
            .{{ $scope }} .pb-fab-toggle:focus-visible{outline:2px solid currentColor;outline-offset:3px}
            .dark .{{ $scope }} .pb-fab-btn{background:var(--fab-item-bg-d);color:var(--fab-item-text-d)}
            .dark .{{ $scope }} .pb-fab-label{background:var(--fab-label-bg-d);color:var(--fab-label-text-d)}
            .dark .{{ $scope }} .pb-fab-toggle{background:var(--fab-toggle-bg-d);color:var(--fab-toggle-text-d)}
            @media (max-width:1024px){.{{ $scope }}.pb-fab--dev-desktop{display:none}}
            @media (min-width:1025px){.{{ $scope }}.pb-fab--dev-mobile{display:none}}
            {{-- A finger cannot hover: the label is the link's only cue on touch. --}}
            @media (hover:none){.{{ $scope }} .pb-fab-label{opacity:1;transform:none}}
            @media (prefers-reduced-motion:reduce){.{{ $scope }} .pb-fab-btn,.{{ $scope }} .pb-fab-label,.{{ $scope }} .pb-fab-toggle{transition:none}}
        </style>

        <div class="{{ $scope }} pb-fab pb-fab--{{ $position }} pb-fab--{{ $direction }} pb-fab--dev-{{ $devices }}{{ $showLabels ? ' pb-fab--labels' : '' }}"
             data-pb-fab
             @if ($collapsed) data-collapsed="1" data-open="0" @endif
             style="{{ $vars }};">
            @if ($collapsed)
                <button type="button"
                        class="pb-fab-toggle"
                        data-pb-fab-toggle
                        aria-expanded="false"
                        aria-label="نمایش راههای ارتباطی">
                    <i class="{{ $toggleIcon }}" aria-hidden="true"></i>
                </button>
            @endif

            <ul class="pb-fab-items">
                @foreach ($items as $item)
                    <li style="margin:0;padding:0;list-style:none">
                        <a class="pb-fab-item"
                           href="{{ $item['link'] }}"
                           @if (str_starts_with(strtolower($item['link']), 'http')) target="_blank" rel="noopener noreferrer" @endif
                           style="--fab-item-bg:{{ $item['color'] }};--fab-item-text:#ffffff;--fab-item-bg-d:{{ $item['color_dark'] }};--fab-item-text-d:#04212b">
                            <span class="pb-fab-btn"><i class="{{ $item['icon'] }}" aria-hidden="true"></i></span>
                            {{-- Always in the DOM: it is the link's accessible
                                 name. The `pb-fab--labels` class decides whether
                                 it is also always visible. --}}
                            <span class="pb-fab-label">{{ $item['label'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        @once
            @include('page-builder::components.partials.floating-action-script')
        @endonce
    @elseif ($editable)
        <p style="margin:0;font-size:13px;color:#64748b">حداقل یک دکمه ارتباطی بسازید.</p>
    @endif
</div>
