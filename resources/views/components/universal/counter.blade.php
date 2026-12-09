@php
    /**
     * شمارشگر — one number that counts into place when it scrolls into view,
     * with one title, one subtitle and one optional icon.
     *
     * The server always renders the FINAL value, so a crawler, a no-JS
     * visitor and `prefers-reduced-motion` all see the real number; the
     * inline script only replays the journey from `data-from` to `data-to`.
     *
     * Every colour is a light/dark pair, every size has a preset plus a
     * manual override (an empty field means "take the preset"), and the
     * card, the alignment and the icon shape are all controls — that is
     * the «کنترل کامل کاربر» the owner asked for.
     */
    $scope = 'pb-cnt-'.substr(md5((string) $path), 0, 10);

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
    /** An empty field means "take the preset value". */
    $manual = static function (mixed $value, int $min, int $max): ?int {
        if (! is_numeric($value)) {
            return null;
        }

        return max($min, min($max, (int) round((float) $value)));
    };
    $fa = static fn (string $value): string => str_replace(range('0', '9'), mb_str_split('۰۱۲۳۴۵۶۷۸۹'), $value);
    $oneOf = static fn (mixed $value, array $allowed, string $fallback): string => in_array((string) $value, $allowed, true) ? (string) $value : $fallback;

    $presets = [
        'sm' => ['value' => 30, 'title' => 13, 'sub' => 12, 'icon' => 30, 'pad' => 16, 'gap' => 8],
        'md' => ['value' => 44, 'title' => 15, 'sub' => 13, 'icon' => 42, 'pad' => 24, 'gap' => 12],
        'lg' => ['value' => 60, 'title' => 17, 'sub' => 14, 'icon' => 54, 'pad' => 32, 'gap' => 16],
        'xl' => ['value' => 80, 'title' => 19, 'sub' => 15, 'icon' => 66, 'pad' => 40, 'gap' => 20],
    ];
    $preset = $presets[(string) $setting('size', 'md')] ?? $presets['md'];

    $valueSize = $manual($setting('value_font_size'), 8, 400) ?? $preset['value'];
    $titleSize = $manual($setting('title_font_size'), 8, 120) ?? $preset['title'];
    $subSize = $manual($setting('subtitle_font_size'), 8, 100) ?? $preset['sub'];
    $iconSize = $manual($setting('icon_size'), 8, 200) ?? $preset['icon'];
    $gap = $manual($setting('gap'), 0, 100) ?? $preset['gap'];
    $padding = $manual($setting('padding'), 0, 200) ?? $preset['pad'];
    $radius = $num($setting('radius'), 16, 0, 80);
    $borderWidth = $num($setting('border_width'), 1, 0, 20);

    $to = (int) round((float) $setting('value', 12500));
    $from = (int) round((float) $setting('start_value', 0));
    $separator = (bool) $setting('separator', true);
    $digits = $oneOf($setting('digits'), ['fa', 'en'], 'fa');
    $prefix = trim((string) $setting('prefix', ''));
    $suffix = trim((string) $setting('suffix', ''));

    $format = static function (int $number) use ($separator, $digits, $fa): string {
        $text = $separator ? number_format($number) : (string) $number;

        if ($digits === 'fa') {
            $text = str_replace(',', '٬', $text);
            $text = $fa($text);
        }

        return $text;
    };

    $animate = (bool) $setting('animate', true);
    $duration = $num($setting('duration'), 2000, 200, 20000);
    $delay = $num($setting('delay'), 0, 0, 10000);
    $easing = $oneOf($setting('easing'), ['easeOut', 'easeInOut', 'linear'], 'easeOut');

    $showIcon = (bool) $setting('show_icon', true);
    $icon = \Elearnac\PageBuilder\Support\FontAwesomeIcon::normalize($setting('icon', 'fas fa-arrow-up'));
    $iconPosition = $oneOf($setting('icon_position'), ['start', 'end', 'top'], 'start');
    $iconShape = $oneOf($setting('icon_shape'), ['circle', 'square', 'plain'], 'circle');

    $align = $oneOf($setting('align'), ['start', 'center', 'end'], 'center');
    $justify = match ($align) {
        'start' => 'flex-start',
        'end' => 'flex-end',
        default => 'center',
    };
    $textAlign = $align === 'start' ? 'start' : $align;
    $headDirection = $iconPosition === 'top' ? 'column' : 'row';
    $iconOrder = $iconPosition === 'end' ? 2 : 0;

    $vars = implode(';', [
        '--cnt-value:'.$hex($setting('value_color'), '#0f172a'),
        '--cnt-value-d:'.$hex($setting('value_color_dark'), '#f8fafc'),
        '--cnt-title:'.$hex($setting('title_color'), '#334155'),
        '--cnt-title-d:'.$hex($setting('title_color_dark'), '#e2e8f0'),
        '--cnt-sub:'.$hex($setting('subtitle_color'), '#64748b'),
        '--cnt-sub-d:'.$hex($setting('subtitle_color_dark'), '#94a3b8'),
        '--cnt-icon:'.$hex($setting('icon_color'), '#ffffff'),
        '--cnt-icon-d:'.$hex($setting('icon_color_dark'), '#083344'),
        '--cnt-icon-bg:'.$hex($setting('icon_bg'), '#18b7a5'),
        '--cnt-icon-bg-d:'.$hex($setting('icon_bg_dark'), '#22d3ee'),
        '--cnt-bg:'.$hex($setting('background'), 'transparent'),
        '--cnt-bg-d:'.$hex($setting('background_dark'), 'transparent'),
        '--cnt-border:'.$hex($setting('border_color'), '#e2e8f0'),
        '--cnt-border-d:'.$hex($setting('border_color_dark'), '#334155'),
        '--cnt-value-size:'.$valueSize.'px',
        '--cnt-title-size:'.$titleSize.'px',
        '--cnt-sub-size:'.$subSize.'px',
        '--cnt-icon-size:'.$iconSize.'px',
        '--cnt-icon-box:'.max($iconSize + 18, (int) round($iconSize * 1.7)).'px',
        '--cnt-gap:'.$gap.'px',
        '--cnt-pad:'.$padding.'px',
        '--cnt-radius:'.$radius.'px',
        '--cnt-bw:'.$borderWidth.'px',
        '--cnt-justify:'.$justify,
        '--cnt-text-align:'.$textAlign,
        '--cnt-head-dir:'.$headDirection,
        '--cnt-icon-order:'.$iconOrder,
    ]);

    $classes = trim('pb-counter '.($classes ?? ''));
    $iconClass = $showIcon && $icon !== '' ? ' pb-counter-has-icon' : '';
    /** فقط وقتی المان واقعاً شمارش میکند این سه ویژگی لازم است. */
    $timingAttributes = $animate
        ? ' data-duration="'.$duration.'" data-delay="'.$delay.'" data-easing="'.$easing.'"'
        : '';
@endphp
<div class="{{ $classes }} {{ $scope }}{{ $iconClass }}" data-pb-counter="{{ $scope }}" style="{{ $style ?? '' }}{{ ($style ?? '') !== '' ? ';' : '' }}{{ $vars }};">
    <style>
        .{{ $scope }}{box-sizing:border-box;padding:var(--cnt-pad);background:var(--cnt-bg);border:var(--cnt-bw) solid var(--cnt-border);border-radius:var(--cnt-radius);text-align:var(--cnt-text-align)}
        .{{ $scope }} .pb-counter-head{display:flex;flex-direction:var(--cnt-head-dir);align-items:center;justify-content:var(--cnt-justify);gap:var(--cnt-gap)}
        .{{ $scope }} .pb-counter-number{display:inline-flex;align-items:baseline;gap:.12em;font-size:var(--cnt-value-size);font-weight:800;line-height:1.15;color:var(--cnt-value);font-variant-numeric:tabular-nums}
        .{{ $scope }} .pb-counter-prefix,.{{ $scope }} .pb-counter-suffix{font-size:.5em;font-weight:700;opacity:.75}
        .{{ $scope }} .pb-counter-icon{display:inline-flex;align-items:center;justify-content:center;flex:none;order:var(--cnt-icon-order);width:var(--cnt-icon-box);height:var(--cnt-icon-box);font-size:var(--cnt-icon-size);background:var(--cnt-icon-bg);color:var(--cnt-icon);border-radius:50%}
        .{{ $scope }} .pb-counter-icon-square{border-radius:calc(var(--cnt-radius) * .75)}
        .{{ $scope }} .pb-counter-icon-plain{width:auto;height:auto;padding:0;background:transparent;border-radius:0}
        .{{ $scope }} .pb-counter-title{margin-top:var(--cnt-gap);font-size:var(--cnt-title-size);font-weight:700;line-height:1.6;color:var(--cnt-title)}
        .{{ $scope }} .pb-counter-subtitle{margin-top:calc(var(--cnt-gap) * .4);font-size:var(--cnt-sub-size);line-height:1.7;color:var(--cnt-sub)}
        .dark .{{ $scope }}{background:var(--cnt-bg-d);border-color:var(--cnt-border-d)}
        .dark .{{ $scope }} .pb-counter-number{color:var(--cnt-value-d)}
        .dark .{{ $scope }} .pb-counter-title{color:var(--cnt-title-d)}
        .dark .{{ $scope }} .pb-counter-subtitle{color:var(--cnt-sub-d)}
        .dark .{{ $scope }} .pb-counter-icon{background:var(--cnt-icon-bg-d);color:var(--cnt-icon-d)}
    </style>

    <div class="pb-counter-head">
        @if ($showIcon && $icon !== '')
            <span class="pb-counter-icon pb-counter-icon-{{ $iconShape }}"><i class="{{ $icon }}" aria-hidden="true"></i></span>
        @endif

        {{-- جهت جمله از صفحه ارث می‌برد (پیشوند/پسوند به ترتیب زبان چیده می‌شوند)،
             اما خودِ عدد همیشه LTR است — اعداد، ساعت و تاریخ از چپ به راست هستند. --}}
        <span class="pb-counter-number">
            @if ($prefix !== '')
                <span class="pb-counter-prefix">{{ $prefix }}</span>
            @endif
            <span dir="ltr"
                  data-pb-counter-value
                  data-from="{{ $from }}"
                  data-to="{{ $to }}"
                  {!! $timingAttributes !!}
                  data-separator="{{ $separator ? '1' : '0' }}"
                  data-digits="{{ $digits }}"
                  data-animate="{{ $animate ? '1' : '0' }}">{{ $format($to) }}</span>
            @if ($suffix !== '')
                <span class="pb-counter-suffix">{{ $suffix }}</span>
            @endif
        </span>
    </div>

    @if ((string) $setting('title', '') !== '')
        <div class="pb-counter-title" @include('page-builder::components.partials.inline-attrs', ['path' => $path, 'key' => 'title', 'editable' => $editable])>{{ $setting('title') }}</div>
    @endif

    @if ((string) $setting('subtitle', '') !== '')
        <div class="pb-counter-subtitle" @include('page-builder::components.partials.inline-attrs', ['path' => $path, 'key' => 'subtitle', 'editable' => $editable])>{{ $setting('subtitle') }}</div>
    @endif

    @once
        @include('page-builder::components.partials.counter-script')
    @endonce
</div>
