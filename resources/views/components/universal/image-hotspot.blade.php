@php
    /**
     * نقطه تعامل تصویر — a photo with tappable dots that open a tooltip.
     *
     * Placement math happens here (not in JS): the dot and its tooltip both
     * read the SAME `--hs-x` / `--hs-y` percentages, so the tooltip always
     * grows out of its own dot instead of off the frame edge. The vertical
     * side flips near the top/bottom edge and the horizontal anchor points
     * inward, and `max-width` is capped by the room that side actually has,
     * so a tooltip can never leave the frame — that is what keeps the element
     * safe at 390px. JavaScript only re-fits after the layout settles
     * (image load / resize) because pixel room cannot be known in Blade.
     *
     * `inset-inline-start` (not `left`) matches the Persian control
     * «درصد از سمت راست» under RTL and keeps the inward anchor correct.
     *
     * Every colour is a light/dark pair, every size is a control.
     */
    use Elearnac\PageBuilder\Support\SafeUrl;

    $scope = 'pb-hs-'.substr(md5((string) $path), 0, 10);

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

    $dots = [];
    foreach ((array) $setting('hotspots', []) as $entry) {
        if (! is_array($entry)) {
            continue;
        }

        $x = $num($entry['x'] ?? null, 50, 0, 100);
        $y = $num($entry['y'] ?? null, 50, 0, 100);
        $placement = $oneOf($entry['placement'] ?? '', ['top', 'bottom'], 'bottom');

        // Near an edge the tooltip flips to the free side, whatever was chosen.
        $side = $y < 30 ? 'bottom' : ($y > 70 ? 'top' : $placement);
        // Inward anchor: at the edges the tooltip grows toward the middle.
        // Measured from the inline-start edge, which is the right edge here.
        $anchor = $x < 35 ? 'start' : ($x > 65 ? 'end' : 'center');

        $title = trim((string) ($entry['title'] ?? ''));
        $text = trim((string) ($entry['text'] ?? ''));

        $dots[] = [
            'x' => $x,
            'y' => $y,
            'icon' => trim((string) ($entry['icon'] ?? '')),
            'title' => $title,
            'text' => $text,
            'link' => SafeUrl::sanitize((string) ($entry['link'] ?? '')),
            'side' => $side,
            'anchor' => $anchor,
            'always' => (bool) ($entry['always_show'] ?? false),
            'label' => $title !== '' ? $title : ($text !== '' ? $text : 'نقطه تعامل'),
        ];
    }

    $alt = trim((string) $setting('alt', ''));
    $emptyMessage = trim((string) $setting('empty_message', ''));
    $aspect = $oneOf($setting('aspect'), ['auto', '16/9', '4/3', '1/1', '3/4', '4/5'], 'auto');
    $fit = $oneOf($setting('object_fit'), ['cover', 'contain'], 'cover');
    $radius = $num($setting('container_radius'), 16, 0, 48);
    $borderWidth = $num($setting('border_width'), 0, 0, 8);
    $shadow = (bool) $setting('shadow', true);

    $vars = implode(';', [
        '--hs-bg:'.$hex($setting('border_color'), '#e2e8f0'),
        '--hs-bg-d:'.$hex($setting('border_color_dark'), '#334155'),
        '--hs-shadow:'.($shadow ? '0 22px 45px -28px '.$hex($setting('shadow_color'), '#0f172a') : 'none'),
        '--hs-shadow-d:'.($shadow ? '0 22px 45px -28px '.$hex($setting('shadow_color_dark'), '#000000') : 'none'),
        '--hs-radius:'.$radius.'px',
        '--hs-border:'.$borderWidth.'px',
        '--hs-dot:'.$num($setting('dot_size'), 26, 12, 64).'px',
        '--hs-dot-bg:'.$hex($setting('dot_bg'), '#18b7a5'),
        '--hs-dot-bg-d:'.$hex($setting('dot_bg_dark'), '#22d3ee'),
        '--hs-dot-fg:'.$hex($setting('dot_fg'), '#ffffff'),
        '--hs-dot-fg-d:'.$hex($setting('dot_fg_dark'), '#0f172a'),
        '--hs-pulse:'.$hex($setting('pulse_color'), '#18b7a5'),
        '--hs-pulse-d:'.$hex($setting('pulse_color_dark'), '#22d3ee'),
        '--hs-tip-bg:'.$hex($setting('tooltip_bg'), '#0f172a'),
        '--hs-tip-bg-d:'.$hex($setting('tooltip_bg_dark'), '#f1f5f9'),
        '--hs-tip-fg:'.$hex($setting('tooltip_fg'), '#ffffff'),
        '--hs-tip-fg-d:'.$hex($setting('tooltip_fg_dark'), '#0f172a'),
        '--hs-tip-radius:'.$num($setting('tooltip_radius'), 12, 0, 40).'px',
        '--hs-tip-font:'.$num($setting('tooltip_font'), 13, 10, 24).'px',
        '--hs-tip-width:min('.$num($setting('tooltip_width'), 220, 140, 360).'px, 72vw)',
        '--hs-tip-pad:'.$num($setting('tooltip_padding'), 12, 4, 32).'px',
        '--hs-fit:'.$fit,
    ]);

    $pulse = (bool) $setting('pulse', true);
    $tipShadow = (bool) $setting('tip_shadow', true);
    $classes = trim('pb-image-hotspot '.$scope.' '.($classes ?? ''));
    $imgStyle = $aspect !== 'auto' ? 'height:100%' : '';
@endphp
{{-- The root must always exist: a Livewire component view without a root tag throws. --}}
<div style="display: contents">
    <div class="{{ $classes }}" data-pb-hotspot style="{{ $style ?? '' }}{{ ($style ?? '') !== '' ? ';' : '' }}{{ $vars }};" data-pb-hotspot-pulse="{{ $pulse ? '1' : '0' }}" data-pb-hotspot-tipshadow="{{ $tipShadow ? '1' : '0' }}">
        <style>
            .{{ $scope }}{box-sizing:border-box;position:relative}
            .{{ $scope }} .pb-hs-frame{position:relative;overflow:visible;border-radius:var(--hs-radius);border:var(--hs-border) solid var(--hs-bg);box-shadow:var(--hs-shadow)}
            .{{ $scope }} .pb-hs-frame img{display:block;width:100%;object-fit:var(--hs-fit);border-radius:calc(var(--hs-radius) - var(--hs-border))}
            .{{ $scope }} .pb-hs-empty{margin:0;padding:2rem 1rem;border:1px dashed var(--hs-bg);border-radius:var(--hs-radius);font-size:13px;line-height:1.9;text-align:center;color:var(--hs-tip-fg)}
            /* ناحیه لمس بزرگتر از خود نقطه است تا انگشت راحت بنشیند. */
            .{{ $scope }} .pb-hs-dot{position:absolute;transform:translate(-50%,-50%);display:grid;place-items:center;min-width:44px;min-height:44px;padding:0;border:0;border-radius:999px;background:transparent;cursor:pointer;-webkit-tap-highlight-color:transparent}
            .{{ $scope }} .pb-hs-core{display:grid;place-items:center;width:var(--hs-dot);height:var(--hs-dot);border-radius:999px;background:var(--hs-dot-bg);color:var(--hs-dot-fg);font-size:calc(var(--hs-dot) * .45);box-shadow:0 6px 16px -8px rgba(15,23,42,.7);transition:transform .18s ease}
            .{{ $scope }} .pb-hs-dot:hover .pb-hs-core,.{{ $scope }} .pb-hs-dot:focus-visible .pb-hs-core{transform:scale(1.12)}
            .{{ $scope }} .pb-hs-dot:focus-visible{outline:2px solid var(--hs-dot-bg);outline-offset:2px}
            .{{ $scope }} .pb-hs-ring{position:absolute;width:var(--hs-dot);height:var(--hs-dot);border-radius:999px;background:var(--hs-pulse);opacity:0;pointer-events:none}
            .{{ $scope }}[data-pb-hotspot-pulse="1"] .pb-hs-ring{animation:pb-hs-pulse 2.2s ease-out infinite}
            .{{ $scope }} .pb-hs-tip{position:absolute;z-index:5;box-sizing:border-box;top:var(--hs-y);inset-inline-start:var(--hs-x);--hs-tx:0px;--hs-ty:28px;--hs-shift:0px;transform:translate(var(--hs-tx),calc(var(--hs-ty) + var(--hs-shift)));max-width:min(var(--hs-tip-width),calc(100% - var(--hs-x)));padding:var(--hs-tip-pad);border-radius:var(--hs-tip-radius);background:var(--hs-tip-bg);color:var(--hs-tip-fg);font-size:var(--hs-tip-font);line-height:1.85;box-shadow:0 18px 40px -26px rgba(0,0,0,.8);opacity:0;visibility:hidden;transition:opacity .18s ease;text-align:start}
            .{{ $scope }}[data-pb-hotspot-tipshadow="0"] .pb-hs-tip{box-shadow:none}
            .{{ $scope }} .pb-hs-tip.is-open,.{{ $scope }} .pb-hs-tip.is-shown,.{{ $scope }} .pb-hs-dot:hover + .pb-hs-tip,.{{ $scope }} .pb-hs-dot:focus-visible + .pb-hs-tip{opacity:1;visibility:visible}
            .{{ $scope }} .pb-hs-tip strong{display:block;margin:0 0 .25rem;font-size:1.05em;font-weight:800}
            .{{ $scope }} .pb-hs-tip p{margin:0;opacity:.9}
            .{{ $scope }} .pb-hs-tip a{display:inline-block;margin-top:.5rem;font-weight:700;color:inherit;text-decoration:underline;text-underline-offset:3px}
            /* Side and anchor only move the tooltip off its own dot: `100%` in
               a transform is the tooltip's own size, so the two sides are
               exact mirrors and the shift never depends on the frame. */
            .{{ $scope }} .pb-hs-side-top{--hs-ty:calc(-100% - 28px)}
            .{{ $scope }} .pb-hs-anchor-end{inset-inline-start:auto;inset-inline-end:calc(100% - var(--hs-x));max-width:min(var(--hs-tip-width),var(--hs-x))}
            .{{ $scope }} .pb-hs-anchor-center{--hs-tx:-50%;max-width:min(var(--hs-tip-width),calc(2 * min(var(--hs-x),calc(100% - var(--hs-x)))))}
            /* `inset-inline-start` follows the writing direction, but a
               translate does not: centring a box on its own start edge means
               shifting it +50% in LTR and −50% in RTL. Without this the dot
               (and the centred tooltip) sat exactly one box-width away from
               the point the author picked under RTL. */
            [dir="rtl"] .{{ $scope }} .pb-hs-dot{transform:translate(50%,-50%)}
            [dir="rtl"] .{{ $scope }} .pb-hs-anchor-center{--hs-tx:50%}
            @keyframes pb-hs-pulse{0%{opacity:.55;transform:scale(1)}70%{opacity:0;transform:scale(2.1)}100%{opacity:0;transform:scale(2.1)}}
            @media (prefers-reduced-motion:reduce){
                .{{ $scope }}[data-pb-hotspot-pulse="1"] .pb-hs-ring{animation:none}
                .{{ $scope }} .pb-hs-core,.{{ $scope }} .pb-hs-tip{transition:none}
            }
            .dark .{{ $scope }} .pb-hs-frame{border-color:var(--hs-bg-d);box-shadow:var(--hs-shadow-d)}
            .dark .{{ $scope }} .pb-hs-core{background:var(--hs-dot-bg-d);color:var(--hs-dot-fg-d)}
            .dark .{{ $scope }} .pb-hs-ring{background:var(--hs-pulse-d)}
            .dark .{{ $scope }} .pb-hs-tip{background:var(--hs-tip-bg-d);color:var(--hs-tip-fg-d)}
        </style>

        <div class="pb-hs-frame" style="@if ($aspect !== 'auto') aspect-ratio:{{ $aspect }};@endif">
            @if ($image !== null)
                <img src="{{ $image }}" alt="{{ $alt !== '' ? $alt : 'تصویر با نقاط تعامل' }}" loading="lazy" @if ($imgStyle !== '') style="{{ $imgStyle }}" @endif>
            @elseif ($editable)
                <div class="pb-hs-empty" style="color:inherit">{{ $emptyMessage !== '' ? $emptyMessage : 'تصویر انتخاب نشده؛ از تنظیمات المان، تصویر را بارگذاری کنید.' }}</div>
            @endif

            @if ($image !== null || $editable)
                @foreach ($dots as $i => $dot)
                    <button type="button"
                            class="pb-hs-dot"
                            style="inset-inline-start:{{ $dot['x'] }}%;top:{{ $dot['y'] }}%"
                            aria-expanded="{{ $dot['always'] ? 'true' : 'false' }}"
                            aria-controls="{{ $scope }}-tip-{{ $i }}"
                            aria-label="{{ $dot['label'] }}">
                        <span class="pb-hs-ring" aria-hidden="true"></span>
                        <span class="pb-hs-core" aria-hidden="true">
                            @if ($dot['icon'] !== '')
                                <i class="{{ $dot['icon'] }}"></i>
                            @else
                                <span aria-hidden="true">+</span>
                            @endif
                        </span>
                    </button>
                    <div class="pb-hs-tip pb-hs-side-{{ $dot['side'] }} pb-hs-anchor-{{ $dot['anchor'] }}{{ $dot['always'] ? ' is-shown' : '' }}"
                         style="--hs-x:{{ $dot['x'] }}%;--hs-y:{{ $dot['y'] }}%"
                         id="{{ $scope }}-tip-{{ $i }}"
                         role="tooltip">
                        @if ($dot['title'] !== '')
                            <strong>{{ $dot['title'] }}</strong>
                        @endif
                        @if ($dot['text'] !== '')
                            <p>{{ $dot['text'] }}</p>
                        @endif
                        @if ($dot['link'] !== '#')
                            <a href="{{ $dot['link'] }}">مشاهده</a>
                        @endif
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    @if (count($dots) > 0)
        @once
            @include('page-builder::components.partials.hotspot-script')
        @endonce
    @endif
</div>
