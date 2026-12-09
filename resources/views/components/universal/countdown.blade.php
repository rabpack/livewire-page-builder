@php
    /**
     * شمارش معکوس — a standalone countdown to one Jalali date.
     *
     * The server renders the real remaining time, so a crawler, a no-JS
     * visitor and `prefers-reduced-motion` all see correct numbers; the
     * script only keeps them moving and flips `data-phase` to «expired»
     * when the deadline passes. It deliberately speaks its own attributes
     * (`data-pb-cd-target`), never the promo countdown's
     * `pb-special-slider-elapsed` contract — that event belongs to the
     * special slider's phases and must not fire here.
     *
     * Every colour is a light/dark pair, every size has a preset plus a
     * manual override, and units, digits, shape and alignment are controls.
     */
    use Elearnac\PageBuilder\Support\JalaliDate;

    $scope = 'pb-cntd-'.substr(md5((string) $path), 0, 10);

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
    $oneOf = static fn (mixed $value, array $allowed, string $fallback): string => in_array((string) $value, $allowed, true) ? (string) $value : $fallback;
    $fa = static fn (string $value): string => str_replace(range('0', '9'), mb_str_split('۰۱۲۳۴۵۶۷۸۹'), $value);

    $moment = JalaliDate::parse($setting('ends_at'));
    $until = $moment?->getTimestamp() ?? 0;
    $expired = $until > 0 && $until <= time();

    $labels = ['days' => 'روز', 'hours' => 'ساعت', 'minutes' => 'دقیقه', 'seconds' => 'ثانیه'];
    $visible = array_keys(array_filter([
        'days' => (bool) $setting('show_days', true),
        'hours' => (bool) $setting('show_hours', true),
        'minutes' => (bool) $setting('show_minutes', true),
        'seconds' => (bool) $setting('show_seconds', true),
    ]));

    $remaining = max(0, $until - time());
    $values = [
        'days' => intdiv($remaining, 86400),
        'hours' => intdiv($remaining % 86400, 3600),
        'minutes' => intdiv($remaining % 3600, 60),
        'seconds' => $remaining % 60,
    ];

    $digits = $oneOf($setting('digits'), ['fa', 'en'], 'fa');
    /** Bigger units pad to two digits (۰۵ روز); seconds stay natural (۵ ثانیه). */
    $format = static function (string $unit, int $value) use ($digits, $fa): string {
        $text = $unit === 'seconds' ? (string) $value : sprintf('%02d', $value);

        return $digits === 'fa' ? $fa($text) : $text;
    };

    $presets = [
        'sm' => ['digit' => 18, 'label' => 11, 'pad' => 8],
        'md' => ['digit' => 26, 'label' => 12, 'pad' => 12],
        'lg' => ['digit' => 40, 'label' => 14, 'pad' => 18],
    ];
    $preset = $presets[$oneOf($setting('size'), ['sm', 'md', 'lg'], 'md')] ?? $presets['md'];

    $digitSize = $manual($setting('digit_size'), 8, 300) ?? $preset['digit'];
    $boxPad = $manual($setting('box_padding'), 0, 200) ?? $preset['pad'];
    $padding = $num($setting('padding'), 14, 0, 200);
    $gap = $num($setting('gap'), 10, 0, 100);
    $radius = $num($setting('radius'), 14, 0, 80);
    $borderWidth = $num($setting('border_width'), 1, 0, 20);

    $shape = $oneOf($setting('style'), ['boxes', 'inline', 'minimal'], 'boxes');
    $align = $oneOf($setting('align'), ['start', 'center', 'end'], 'center');
    /**
     * Everything here is PHYSICAL, so the labels («به سمت راست» / «به سمت چپ»)
     * keep meaning the same edge in an RTL page and in an LTR one alike:
     * the row is forced `direction:ltr`, so `flex-end` is its RIGHT edge, and
     * `text-align` is direction-independent for the title and the message.
     */
    $rowJustify = match ($align) {
        'start' => 'flex-end',
        'end' => 'flex-start',
        default => 'center',
    };
    $textAlign = match ($align) {
        'start' => 'right',
        'end' => 'left',
        default => 'center',
    };

    $showTitle = (bool) $setting('show_title', true);
    $title = trim((string) $setting('title', ''));
    $showLabels = (bool) $setting('show_labels', true);
    $pulse = (bool) $setting('pulse_seconds', true);
    $expiredText = trim((string) $setting('expired_text', 'زمان به پایان رسید'));

    $vars = implode(';', [
        '--cntd-digit:'.$hex($setting('digit_color'), '#0f172a'),
        '--cntd-digit-d:'.$hex($setting('digit_color_dark'), '#f8fafc'),
        '--cntd-label:'.$hex($setting('label_color'), '#64748b'),
        '--cntd-label-d:'.$hex($setting('label_color_dark'), '#94a3b8'),
        '--cntd-box-bg:'.$hex($setting('box_bg'), '#f8fafc'),
        '--cntd-box-bg-d:'.$hex($setting('box_bg_dark'), '#1e293b'),
        '--cntd-box-border:'.$hex($setting('box_border'), '#e2e8f0'),
        '--cntd-box-border-d:'.$hex($setting('box_border_dark'), '#334155'),
        '--cntd-title:'.$hex($setting('title_color'), '#334155'),
        '--cntd-title-d:'.$hex($setting('title_color_dark'), '#e2e8f0'),
        '--cntd-accent:'.$hex($setting('accent_color'), '#18b7a5'),
        '--cntd-accent-d:'.$hex($setting('accent_color_dark'), '#22d3ee'),
        '--cntd-bg:'.$hex($setting('background'), 'transparent'),
        '--cntd-bg-d:'.$hex($setting('background_dark'), 'transparent'),
        '--cntd-expired:'.$hex($setting('expired_color'), '#ef4444'),
        '--cntd-expired-d:'.$hex($setting('expired_color_dark'), '#f87171'),
        '--cntd-digit-size:'.$digitSize.'px',
        '--cntd-label-size:'.$preset['label'].'px',
        '--cntd-box-pad:'.$boxPad.'px',
        '--cntd-pad:'.$padding.'px',
        '--cntd-gap:'.$gap.'px',
        '--cntd-radius:'.$radius.'px',
        '--cntd-bw:'.$borderWidth.'px',
        '--cntd-row-justify:'.$rowJustify,
        '--cntd-text-align:'.$textAlign,
    ]);

    $classes = trim('pb-countdown '.($classes ?? ''));
    $rootClasses = $classes.' '.$scope.' pb-cntd--'.$shape.($pulse ? ' pb-cntd-pulse' : '');
    /** فقط وقتی واقعاً تا یک لحظهٔ مشخص شمارش میرود، هدف به اسکریپت داده میشود. */
    $targetAttributes = $until > 0
        ? ' data-pb-cd-target data-pb-cd-until="'.$until.'" data-digits="'.$digits.'"'
        : '';
@endphp
{{-- The root must always exist: a Livewire component view without a root tag throws. --}}
<div style="display: contents">
@if ($until > 0 || $editable)
    <div class="{{ $rootClasses }}"
         data-pb-countdown-standalone
         @if ($expired) data-phase="expired" @endif
         style="{{ $style ?? '' }}{{ ($style ?? '') !== '' ? ';' : '' }}{{ $vars }};">
        <style>
            .{{ $scope }}{box-sizing:border-box;padding:var(--cntd-pad);background:var(--cntd-bg);border-radius:var(--cntd-radius);text-align:var(--cntd-text-align)}
            .{{ $scope }} .pb-cntd-title{margin:0 0 var(--cntd-gap);font-size:calc(var(--cntd-digit-size) * .55);font-weight:700;line-height:1.6;color:var(--cntd-title)}
            /* direction:ltr → ترتیب چپ به راست همان ترتیب DOM است: روز، ساعت، دقیقه، ثانیه.
               اعداد، ساعت و تاریخ همیشه LTR هستند؛ همان قرارداد شمارش معکوس تخفیف. */
            .{{ $scope }} .pb-cntd-row{display:flex;flex-wrap:wrap;align-items:stretch;justify-content:var(--cntd-row-justify);gap:var(--cntd-gap);direction:ltr}
            .{{ $scope }} .pb-cntd-unit{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:.25em;box-sizing:border-box}
            .{{ $scope }}.pb-cntd--boxes .pb-cntd-unit{padding:var(--cntd-box-pad) calc(var(--cntd-box-pad) * 1.4);background:var(--cntd-box-bg);border:var(--cntd-bw) solid var(--cntd-box-border);border-radius:var(--cntd-radius)}
            .{{ $scope }} .pb-cntd-num{font-size:var(--cntd-digit-size);font-weight:800;line-height:1.2;color:var(--cntd-digit);font-variant-numeric:tabular-nums}
            .{{ $scope }} .pb-cntd-label{font-size:var(--cntd-label-size);line-height:1.5;color:var(--cntd-label)}
            .{{ $scope }} .pb-cntd-sep{align-self:center;font-size:var(--cntd-digit-size);font-weight:800;line-height:1;color:var(--cntd-accent);opacity:.7}
            {{-- Not a flex row: alignment comes from the root's `text-align`, which is
                 physical, so «مهلت گذشت» lands on the promised edge in any page direction
                 — and the icon keeps its leading (right-hand) side in Persian. --}}
            .{{ $scope }} .pb-cntd-expired{margin:0;font-size:calc(var(--cntd-digit-size) * .7);font-weight:700;color:var(--cntd-expired)}
            .{{ $scope }} .pb-cntd-expired i{vertical-align:middle}
            .{{ $scope }} .pb-cntd-placeholder{margin:0;font-size:13px;line-height:1.8;color:var(--cntd-label)}
            .{{ $scope }}[data-phase="expired"] .pb-cntd-row,
            .{{ $scope }}[data-phase="expired"] .pb-cntd-title{display:none}
            .{{ $scope }}:not([data-phase="expired"]) .pb-cntd-expired{display:none}
            .{{ $scope }}.pb-cntd-pulse .pb-cntd-unit[data-unit="seconds"] .pb-cntd-num{animation:pb-cntd-pulse 1s ease-in-out infinite}
            @keyframes pb-cntd-pulse{50%{opacity:.35}}
            @media(prefers-reduced-motion:reduce){.{{ $scope }}.pb-cntd-pulse .pb-cntd-unit[data-unit="seconds"] .pb-cntd-num{animation:none}}
            .dark .{{ $scope }}{background:var(--cntd-bg-d)}
            .dark .{{ $scope }} .pb-cntd-title{color:var(--cntd-title-d)}
            .dark .{{ $scope }} .pb-cntd-num{color:var(--cntd-digit-d)}
            .dark .{{ $scope }} .pb-cntd-label{color:var(--cntd-label-d)}
            .dark .{{ $scope }}.pb-cntd--boxes .pb-cntd-unit{background:var(--cntd-box-bg-d);border-color:var(--cntd-box-border-d)}
            .dark .{{ $scope }} .pb-cntd-sep{color:var(--cntd-accent-d)}
            .dark .{{ $scope }} .pb-cntd-expired{color:var(--cntd-expired-d)}
            .dark .{{ $scope }} .pb-cntd-placeholder{color:var(--cntd-label-d)}
            /* موبایل: کادرها جمع میشوند و هیچ چیزی از عرض صفحه بیرون نمیزند. */
            @media(max-width:640px){
                .{{ $scope }} .pb-cntd-row{gap:calc(var(--cntd-gap) * .7)}
                .{{ $scope }}.pb-cntd--boxes .pb-cntd-unit{padding:calc(var(--cntd-box-pad) * .75) calc(var(--cntd-box-pad) * 1.1)}
            }
        </style>

        @if ($showTitle && $title !== '')
            <p class="pb-cntd-title" @include('page-builder::components.partials.inline-attrs', ['path' => $path, 'key' => 'title', 'editable' => $editable])>{{ $title }}</p>
        @endif

        @if ($expired)
            <p class="pb-cntd-expired"><i class="far fa-circle-xmark" aria-hidden="true"></i> {{ $expiredText }}</p>
        @elseif ($until <= 0)
            @if ($editable)
                <p class="pb-cntd-placeholder">برای شروع شمارش، «زمان پایان» را از تنظیمات المان انتخاب کنید.</p>
            @endif
        @elseif (count($visible) === 0)
            @if ($editable)
                <p class="pb-cntd-placeholder">حداقل یک واحد (روز، ساعت، دقیقه یا ثانیه) را فعال کنید.</p>
            @endif
        @else
            <div class="pb-cntd-row" {!! $targetAttributes !!}>
                @foreach ($visible as $index)
                    @if ($shape === 'inline' && ! $loop->first)
                        <span class="pb-cntd-sep" aria-hidden="true">:</span>
                    @endif
                    <span class="pb-cntd-unit" data-unit="{{ $index }}">
                        {{-- اعداد و زمان LTR هستند، فرقی نمیکند ارقام فارسی باشند یا لاتین. --}}
                        <span class="pb-cntd-num" dir="ltr">{{ $format($index, $values[$index]) }}</span>
                        @if ($showLabels)
                            <span class="pb-cntd-label">{{ $labels[$index] }}</span>
                        @endif
                    </span>
                @endforeach
            </div>
        @endif

        @once
            @include('page-builder::components.partials.countdown-script')
        @endonce
    </div>
@endif
</div>
