@php
    /**
     * امتیاز ستاره‌ای — N glyphs carrying one decimal value.
     *
     * Each glyph is drawn from its own filled fraction (0 … 1). A fraction
     * that is neither 0 nor 1 is a clipped copy of the filled glyph laid over
     * the empty one, which keeps the partial fill direction-aware through the
     * `inset-inline-start` anchor (RTL fills from the right, LTR from the left).
     *
     * Every colour is a light/dark pair, every size has a preset plus a manual
     * override, and the shape / state come from RatingPresets so a stale value
     * can never draw a glyph the font does not have.
     */
    $scope = 'pb-rat-'.substr(md5((string) $path), 0, 10);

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
    /** A cleared (or zero) field means "take the preset value". */
    $manual = static function (mixed $value, int $min, int $max): ?int {
        if (! is_numeric($value)) {
            return null;
        }

        return max($min, min($max, (int) round((float) $value)));
    };
    $fa = static function (string $value): string {
        $value = str_replace('.', '٫', $value);

        return str_replace(range('0', '9'), mb_str_split('۰۱۲۳۴۵۶۷۸۹'), $value);
    };

    $preset = \Elearnac\PageBuilder\Support\RatingPresets::SIZES[\Elearnac\PageBuilder\Support\RatingPresets::size($setting('size'))];

    $starSize = $manual($setting('icon_size'), 6, 160) ?? $preset['star'];
    $gap = $manual($setting('gap'), 0, 80) ?? $preset['gap'];
    $valueSize = $manual($setting('value_font_size'), 8, 160) ?? max(11, (int) round($starSize * 0.75));
    $labelSize = max(11, (int) round($valueSize * 0.85));
    $padding = $num($setting('padding'), 0, 0, 200);
    $radius = $num($setting('radius'), 10, 0, 80);
    $borderWidth = $num($setting('border_width'), 0, 0, 20);

    $shape = \Elearnac\PageBuilder\Support\RatingPresets::shape($setting('shape'));
    $fullState = \Elearnac\PageBuilder\Support\RatingPresets::state($setting('full_style'), \Elearnac\PageBuilder\Support\RatingPresets::DEFAULT_STATE);
    $emptyState = \Elearnac\PageBuilder\Support\RatingPresets::state($setting('empty_style'), \Elearnac\PageBuilder\Support\RatingPresets::EMPTY_STATE);
    $fullIcon = \Elearnac\PageBuilder\Support\RatingPresets::iconClass($shape, $fullState);
    $emptyIcon = \Elearnac\PageBuilder\Support\RatingPresets::iconClass($shape, $emptyState);

    $maxStars = $num($setting('max_stars'), 5, 1, 50);
    $staticRating = max(0, min($maxStars, (float) ($setting('rating', 4.5) ?? 0)));
    $places = $num($setting('decimal_places'), 1, 0, 3);

    // Collecting mode («ورود امتیاز») is published by RatingBlock. The glyphs
    // then follow the visitor's own score, or the live average while they have
    // not voted yet; every other value keeps the configured static rating.
    $inputMode = (bool) ($inputMode ?? false);
    $liveAverage = isset($liveAverage) && is_numeric($liveAverage) ? (float) $liveAverage : null;
    $myScore = isset($myScore) && is_numeric($myScore) ? (float) $myScore : null;
    $votes = (int) ($votes ?? 0);
    $canRate = (bool) ($canRate ?? false);
    $editing = (bool) ($editing ?? false);
    $loginUrl = isset($loginUrl) && is_string($loginUrl) && $loginUrl !== '' ? $loginUrl : null;
    $rating = $inputMode
        ? max(0, min($maxStars, $myScore ?? $liveAverage ?? $staticRating))
        : $staticRating;

    $halfFill = (bool) $setting('half_fill', true);
    $showValue = (bool) $setting('show_value', true);
    $showMax = (bool) $setting('show_max');
    $valueAtStart = (string) $setting('value_position', 'end') === 'start';
    $labelFirst = (string) $setting('label_position', 'after') === 'before';
    $label = trim((string) $setting('label', ''));
    $ariaLabel = trim((string) $setting('aria_label', 'امتیاز'));

    $fractions = [];
    for ($index = 0; $index < $maxStars; $index++) {
        $fraction = max(0, min(1, $rating - $index));
        $fractions[] = $halfFill ? $fraction : ($fraction >= 0.5 ? 1.0 : 0.0);
    }

    $valueText = $fa(number_format($rating, $places, '.', ''));
    $screenReader = trim($ariaLabel.' '.$valueText.' از '.($fa((string) $maxStars)));

    // An interactive row is a group of labelled buttons, not one picture.
    $starsRole = $canRate ? 'group' : 'img';
    $starsAria = $canRate ? 'ثبت امتیاز' : $screenReader;

    $align = (string) $setting('align', 'start');
    $justify = match ($align) {
        'center' => 'center',
        'end' => 'flex-end',
        default => 'flex-start',
    };
    $textAlign = in_array($align, ['center', 'end'], true) ? $align : 'start';

    $vars = implode(';', [
        '--rat-fill:'.$hex($setting('filled_color'), '#f59e0b'),
        '--rat-fill-d:'.$hex($setting('filled_color_dark'), '#fbbf24'),
        '--rat-empty:'.$hex($setting('empty_color'), '#cbd5e1'),
        '--rat-empty-d:'.$hex($setting('empty_color_dark'), '#475569'),
        '--rat-value:'.$hex($setting('value_color'), '#0f172a'),
        '--rat-value-d:'.$hex($setting('value_color_dark'), '#f1f5f9'),
        '--rat-label:'.$hex($setting('label_color'), '#475569'),
        '--rat-label-d:'.$hex($setting('label_color_dark'), '#94a3b8'),
        '--rat-bg:'.$hex($setting('background'), 'transparent'),
        '--rat-bg-d:'.$hex($setting('background_dark'), 'transparent'),
        '--rat-border:'.$hex($setting('border_color'), '#e2e8f0'),
        '--rat-border-d:'.$hex($setting('border_color_dark'), '#334155'),
        '--rat-size:'.$starSize.'px',
        '--rat-gap:'.$gap.'px',
        '--rat-value-size:'.$valueSize.'px',
        '--rat-label-size:'.$labelSize.'px',
        '--rat-pad:'.$padding.'px',
        '--rat-radius:'.$radius.'px',
        '--rat-bw:'.$borderWidth.'px',
        '--rat-justify:'.$justify,
        '--rat-text-align:'.$textAlign,
    ]);

    $classes = trim('pb-rating '.($classes ?? ''));
@endphp
<div class="{{ $classes }} {{ $scope }}" data-pb-rating="{{ $scope }}" style="{{ $style }}{{ ($style ?? '') !== '' ? ';' : '' }}{{ $vars }};">
    <style>
        .{{ $scope }}{box-sizing:border-box;padding:var(--rat-pad);background:var(--rat-bg);border:var(--rat-bw) solid var(--rat-border);border-radius:var(--rat-radius)}
        .{{ $scope }} .pb-rating-row{display:flex;align-items:center;gap:var(--rat-gap);justify-content:var(--rat-justify)}
        .{{ $scope }} .pb-rating-stars{display:inline-flex;align-items:center;gap:var(--rat-gap);line-height:1}
        .{{ $scope }} .pb-rating-star{display:inline-block;flex:none;width:var(--rat-size);height:var(--rat-size);font-size:var(--rat-size);line-height:var(--rat-size);text-align:center;color:var(--rat-empty)}
        .{{ $scope }} .pb-rating-full{color:var(--rat-fill)}
        .{{ $scope }} .pb-rating-half{position:relative;display:inline-block;flex:none;width:var(--rat-size);height:var(--rat-size)}
        .{{ $scope }} .pb-rating-half > .pb-rating-star{position:absolute;top:0;bottom:0;inset-inline-start:0;inset-inline-end:0}
        .{{ $scope }} .pb-rating-fill{position:absolute;top:0;bottom:0;inset-inline-start:0;overflow:hidden}
        .{{ $scope }} .pb-rating-fill > .pb-rating-star{position:absolute;top:0;bottom:auto;inset-inline-start:0;inset-inline-end:auto;color:var(--rat-fill)}
        .{{ $scope }} .pb-rating-value{font-size:var(--rat-value-size);font-weight:700;color:var(--rat-value);line-height:1.5;white-space:nowrap}
        .{{ $scope }} .pb-rating-label{margin-top:var(--rat-gap);font-size:var(--rat-label-size);color:var(--rat-label);text-align:var(--rat-text-align)}
        .{{ $scope }} .pb-rating-label-first{margin-top:0;margin-bottom:var(--rat-gap)}
        .dark .{{ $scope }}{background:var(--rat-bg-d);border-color:var(--rat-border-d)}
        .dark .{{ $scope }} .pb-rating-star{color:var(--rat-empty-d)}
        .dark .{{ $scope }} .pb-rating-fill > .pb-rating-star,.dark .{{ $scope }} .pb-rating-full{color:var(--rat-fill-d)}
        .dark .{{ $scope }} .pb-rating-value{color:var(--rat-value-d)}
        .dark .{{ $scope }} .pb-rating-label{color:var(--rat-label-d)}
        .{{ $scope }} .pb-rating-pick{display:inline-flex;align-items:center;justify-content:center;flex:none;min-width:24px;min-height:24px;padding:0;margin:0;border:0;background:transparent;color:inherit;line-height:1;font:inherit;cursor:pointer}
        .{{ $scope }} .pb-rating-pick:hover .pb-rating-star{color:var(--rat-fill)}
        .{{ $scope }} .pb-rating-pick:hover .pb-rating-fill{width:100%}
        .{{ $scope }} .pb-rating-pick:focus-visible{outline:2px solid var(--rat-fill);outline-offset:2px;border-radius:4px}
        .dark .{{ $scope }} .pb-rating-pick:hover .pb-rating-star{color:var(--rat-fill-d)}
    </style>

    @if ($labelFirst && $label !== '')
        <div class="pb-rating-label pb-rating-label-first">{{ $label }}</div>
    @endif

    <div class="pb-rating-row">
        @if ($valueAtStart && $showValue)
            <span class="pb-rating-value" dir="auto">{{ $valueText }}@if ($showMax) از {{ $fa((string) $maxStars) }}@endif</span>
        @endif

        <span class="pb-rating-stars{{ $canRate ? ' pb-rating-interactive' : '' }}" role="{{ $starsRole }}" aria-label="{{ $starsAria }}">
            @foreach ($fractions as $index => $fraction)
                @if ($canRate)
                    <button type="button" class="pb-rating-pick" wire:click="rate({{ $index + 1 }})" data-score="{{ $index + 1 }}" title="ثبت امتیاز {{ $fa((string) ($index + 1)) }} از {{ $fa((string) $maxStars) }}" aria-label="امتیاز {{ $fa((string) ($index + 1)) }} از {{ $fa((string) $maxStars) }}">
                @endif
                @if ($fraction >= 1)
                    @if ($fullState !== 'hidden')
                        <i class="{{ $fullIcon }} pb-rating-star pb-rating-full" data-star="{{ $index }}" data-fraction="1" aria-hidden="true"></i>
                    @endif
                @elseif ($fraction <= 0)
                    @if ($emptyState !== 'hidden')
                        <i class="{{ $emptyIcon }} pb-rating-star" data-star="{{ $index }}" data-fraction="0" aria-hidden="true"></i>
                    @endif
                @else
                    <span class="pb-rating-half" data-star="{{ $index }}" data-fraction="{{ round($fraction, 2) }}">
                        @if ($emptyState !== 'hidden')
                            <i class="{{ $emptyIcon }} pb-rating-star" aria-hidden="true"></i>
                        @endif
                        @if ($fullState !== 'hidden')
                            <span class="pb-rating-fill" style="width:{{ round($fraction * 100, 1) }}%">
                                <i class="{{ $fullIcon }} pb-rating-star" aria-hidden="true"></i>
                            </span>
                        @endif
                    </span>
                @endif
                @if ($canRate)
                    </button>
                @endif
            @endforeach
        </span>

        @if (! $valueAtStart && $showValue)
            <span class="pb-rating-value" dir="auto">{{ $valueText }}@if ($showMax) از {{ $fa((string) $maxStars) }}@endif</span>
        @endif
    </div>

    @if ($inputMode)
        @include('page-builder::components.partials.rating-input')
    @endif

    @if (! $labelFirst && $label !== '')
        <div class="pb-rating-label">{{ $label }}</div>
    @endif
</div>
