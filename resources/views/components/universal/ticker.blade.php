@php
    /**
     * تیکر متحرک — a seamless CSS marquee, no JavaScript at all.
     *
     * The track holds the item list twice and slides by exactly one copy
     * (`translateX(-50%)`), so the loop never shows a gap. The list is
     * repeated inside each group only to make one copy wide enough for a
     * large screen; repeats beyond the original list are `aria-hidden`, so
     * a screen reader hears every phrase once.
     *
     * Every colour is a light/dark pair, direction/speed/separator/size are
     * controls, and `prefers-reduced-motion` pauses the animation.
     */
    use Elearnac\PageBuilder\Support\FontAwesomeIcon;

    $scope = 'pb-tick-'.substr(md5((string) $path), 0, 10);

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

    // Read through $setting() so a document saved before this field existed
    // (or an empty one) still gets the blueprint's default phrases.
    $list = [];
    foreach ((array) $setting('items', []) as $item) {
        $text = trim((string) ($item['text'] ?? ''));
        if ($text === '') {
            continue;
        }
        // normalize() falls back to a default icon for empty input — an item
        // with no icon must stay iconless, so only a real value is normalized.
        $rawIcon = trim((string) ($item['icon'] ?? ''));
        $list[] = [
            'text' => $text,
            'icon' => $rawIcon === '' ? '' : FontAwesomeIcon::normalize($rawIcon),
        ];
    }

    // One copy must be at least about half a large screen wide, otherwise the
    // loop would expose empty space — so a short list repeats inside a group.
    $originalCount = count($list);
    $repeats = $originalCount === 0 ? 0 : min(12, max(1, (int) ceil(10 / $originalCount)));
    $group = [];
    for ($round = 0; $round < $repeats; $round++) {
        foreach ($list as $entry) {
            $group[] = $entry + ['repeat' => $round > 0];
        }
    }

    $separator = $oneOf($setting('separator'), ['dot', 'star', 'line', 'none'], 'star');
    $sepGlyph = match ($separator) {
        'dot' => '•',
        'star' => '★',
        'line' => '│',
        default => '',
    };

    $direction = $oneOf($setting('direction'), ['left', 'right'], 'left');
    $variant = $oneOf($setting('variant'), ['band', 'plain'], 'band');
    $duration = $num($setting('duration'), 18, 3, 300);
    $pause = (bool) $setting('pause_on_hover', true);
    $fontSize = $num($setting('font_size'), 14, 8, 60);
    $bold = (bool) $setting('bold', true);
    $padding = $num($setting('padding'), 10, 0, 100);
    $gap = $num($setting('gap'), 28, 0, 200);
    $borderWidth = $num($setting('border_width'), 0, 0, 20);
    $align = $oneOf($setting('align'), ['start', 'center', 'end'], 'center');
    $justify = match ($align) {
        'start' => 'flex-start',
        'end' => 'flex-end',
        default => 'center',
    };

    $vars = implode(';', [
        '--tick-bg:'.$hex($setting('background'), '#0f172a'),
        '--tick-bg-d:'.$hex($setting('background_dark'), '#020617'),
        '--tick-text:'.$hex($setting('text_color'), '#f8fafc'),
        '--tick-text-d:'.$hex($setting('text_color_dark'), '#f1f5f9'),
        '--tick-accent:'.$hex($setting('accent_color'), '#18b7a5'),
        '--tick-accent-d:'.$hex($setting('accent_color_dark'), '#22d3ee'),
        '--tick-border:'.$hex($setting('border_color'), '#1e293b'),
        '--tick-border-d:'.$hex($setting('border_color_dark'), '#334155'),
        '--tick-font:'.$fontSize.'px',
        '--tick-weight:'.($bold ? '700' : '400'),
        '--tick-pad:'.$padding.'px',
        '--tick-gap:'.$gap.'px',
        '--tick-bw:'.$borderWidth.'px',
        '--tick-duration:'.$duration.'s',
        '--tick-justify:'.$justify,
    ]);

    $classes = trim('pb-ticker '.($classes ?? ''));
    $rootClasses = $classes.' '.$scope.' pb-tick--'.$variant.($pause ? ' pb-tick-pause' : '');
    $animation = 'pb-tick-'.$direction;
@endphp
{{-- The root must always exist: a Livewire component view without a root tag throws. --}}
<div style="display: contents">
@if (count($list) > 0 || $editable)
    <div class="{{ $rootClasses }}" data-pb-ticker style="{{ $style ?? '' }}{{ ($style ?? '') !== '' ? ';' : '' }}{{ $vars }};">
        <style>
            .{{ $scope }}{box-sizing:border-box;padding-block:var(--tick-pad);background:{{ $variant === 'band' ? 'var(--tick-bg)' : 'transparent' }};border-block:var(--tick-bw) solid var(--tick-border);overflow:hidden}
            .{{ $scope }} .pb-tick-viewport{display:flex;justify-content:var(--tick-justify);overflow:hidden;width:100%}
            .{{ $scope }} .pb-tick-track{display:flex;flex:none;width:max-content;animation-name:{{ $animation }};animation-duration:var(--tick-duration);animation-timing-function:linear;animation-iteration-count:infinite}
            .{{ $scope }} .pb-tick-group{display:flex;align-items:center;flex:none}
            .{{ $scope }} .pb-tick-item{display:inline-flex;align-items:center;flex:none;white-space:nowrap;padding-inline:calc(var(--tick-gap) / 2);font-size:var(--tick-font);font-weight:var(--tick-weight);line-height:1.6;color:var(--tick-text)}
            .{{ $scope }} .pb-tick-item i{margin-inline-end:.5em;font-size:1.05em;color:var(--tick-accent)}
            .{{ $scope }} .pb-tick-sep{margin-inline-start:.7em;color:var(--tick-accent);font-size:.9em;line-height:1}
            .{{ $scope }} .pb-tick-placeholder{margin:0;font-size:13px;line-height:1.8;color:var(--tick-text);opacity:.75}
            .{{ $scope }}.pb-tick-pause .pb-tick-viewport:hover .pb-tick-track{animation-play-state:paused}
            @keyframes pb-tick-left{from{transform:translateX(0)}to{transform:translateX(-50%)}}
            @keyframes pb-tick-right{from{transform:translateX(-50%)}to{transform:translateX(0)}}
            @media(prefers-reduced-motion:reduce){.{{ $scope }} .pb-tick-track{animation:none}}
            .dark .{{ $scope }}{background:{{ $variant === 'band' ? 'var(--tick-bg-d)' : 'transparent' }};border-color:var(--tick-border-d)}
            .dark .{{ $scope }} .pb-tick-item{color:var(--tick-text-d)}
            .dark .{{ $scope }} .pb-tick-item i,
            .dark .{{ $scope }} .pb-tick-sep{color:var(--tick-accent-d)}
            /* موبایل: متن کوچکتر میشود و هیچ چیزی از عرض صفحه بیرون نمیزند. */
            @media(max-width:640px){
                .{{ $scope }} .pb-tick-item{font-size:calc(var(--tick-font) * .92);padding-inline:calc(var(--tick-gap) * .6)}
            }
        </style>

        @if (count($list) === 0)
            @if ($editable)
                <p class="pb-tick-placeholder">هنوز موردی اضافه نکردهاید؛ از تنظیمات المان، موارد تیکر را بسازید.</p>
            @endif
        @else
            <div class="pb-tick-viewport">
                <div class="pb-tick-track">
                    @foreach ([0, 1] as $copy)
                        <div class="pb-tick-group" @if ($copy === 1) aria-hidden="true" @endif>
                            @foreach ($group as $entry)
                                <span class="pb-tick-item" @if ($copy === 0 && $entry['repeat']) aria-hidden="true" @endif>
                                    @if ($entry['icon'] !== '')
                                        <i class="{{ $entry['icon'] }}" aria-hidden="true"></i>
                                    @endif
                                    <span class="pb-tick-text">{{ $entry['text'] }}</span>
                                    @if ($sepGlyph !== '')
                                        <span class="pb-tick-sep" aria-hidden="true">{{ $sepGlyph }}</span>
                                    @endif
                                </span>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endif
</div>
