@php
    /**
     * برچسب تخفیف — the ONE badge markup, shared by the card grid and by the
     * slider cards (principle 2/DRY: the percent chip used to be written out
     * twice, once hardcoded in each place).
     *
     * Contract (all optional, a missing config means "use the defaults"):
     *   $badge   array  show / mode(percent|amount|text) / text / position /
     *                   bg / bg_dark / fg / fg_dark / radius / font_size /
     *                   offset / currency
     *   $original float|null  price before the discount
     *   $final    float|null  price after the discount
     *
     * Owner's four standing rules hold: every colour ships as a light/dark
     * pair, every size and the wording are controls, the badge never grows
     * past the card at 390px, and nothing names a particular trade.
     */
    $config = is_array($badge ?? null) ? $badge : [];
    $show = (bool) ($config['show'] ?? true);

    $oneOf = static fn (mixed $value, array $allowed, string $fallback): string => in_array((string) $value, $allowed, true) ? (string) $value : $fallback;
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

    $mode = $oneOf($config['mode'] ?? '', ['percent', 'amount', 'text'], 'percent');
    $position = $oneOf($config['position'] ?? '', ['tl', 'tr', 'bl', 'br'], 'tr');
    $currency = trim((string) ($config['currency'] ?? 'تومان'));
    $shadow = (bool) ($config['shadow'] ?? true);
    // The badge hangs off the *content* box: a padded card aligns it with the
    // image corner, a slider card (no padding) hugs its own edge.
    $inset = preg_match('/^\d{1,3}px$/', (string) ($config['inset'] ?? '')) === 1 ? (string) $config['inset'] : 'var(--pb-padding,16px)';
    // Only the values that reach the stylesheet decide the scope, so changing
    // the wording never emits a second copy of the same rules.
    $scope = 'pb-badge-'.substr(md5(implode('|', [
        $position, $inset, $config['bg'] ?? '', $config['bg_dark'] ?? '',
        $config['fg'] ?? '', $config['fg_dark'] ?? '',
        $config['radius'] ?? '', $config['font_size'] ?? '', $config['offset'] ?? '',
        $config['shadow'] ?? '',
    ])), 0, 10);

    $original = is_numeric($original ?? null) ? (float) $original : null;
    $final = is_numeric($final ?? null) ? (float) $final : null;
    $hasDiscount = $original !== null && $final !== null && $original > $final && $final >= 0;
    $percent = $hasDiscount ? (int) round((1 - $final / $original) * 100) : 0;
    $amount = $hasDiscount ? $original - $final : 0;

    $text = match ($mode) {
        'text' => trim((string) ($config['text'] ?? '')),
        'amount' => $hasDiscount ? number_format($amount, 0, '.', '،').($currency !== '' ? ' '.$currency : '').' تخفیف' : '',
        default => $hasDiscount && $percent > 0 ? $percent.'٪ تخفیف' : '',
    };
@endphp
@if ($show && $text !== '')
    @php
        $vars = implode(';', [
            '--badge-bg:'.$hex($config['bg'] ?? '', '#e11d48'),
            '--badge-bg-d:'.$hex($config['bg_dark'] ?? '', '#fb7185'),
            '--badge-fg:'.$hex($config['fg'] ?? '', '#ffffff'),
            '--badge-fg-d:'.$hex($config['fg_dark'] ?? '', '#4c0519'),
            '--badge-radius:'.$num($config['radius'] ?? null, 999, 0, 999).'px',
            '--badge-font:'.$num($config['font_size'] ?? null, 11, 8, 24).'px',
            '--badge-off:'.$num($config['offset'] ?? null, 10, 0, 60).'px',
            '--badge-inset:'.$inset,
            '--badge-shadow:'.($shadow ? '0 8px 18px -10px rgba(15,23,42,.55)' : 'none'),
        ]);
    @endphp
    <style>
        .{{ $scope }}{position:absolute;z-index:4;box-sizing:border-box;max-width:calc(100% - (var(--badge-inset) + var(--badge-off)) * 2);padding:.25rem .6rem;border-radius:var(--badge-radius);background:var(--badge-bg);color:var(--badge-fg);font-size:var(--badge-font);font-weight:800;line-height:1.5;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;box-shadow:var(--badge-shadow)}
        .{{ $scope }}--tl{top:calc(var(--badge-inset) + var(--badge-off));left:calc(var(--badge-inset) + var(--badge-off))}
        .{{ $scope }}--tr{top:calc(var(--badge-inset) + var(--badge-off));right:calc(var(--badge-inset) + var(--badge-off))}
        .{{ $scope }}--bl{bottom:calc(var(--badge-inset) + var(--badge-off));left:calc(var(--badge-inset) + var(--badge-off))}
        .{{ $scope }}--br{bottom:calc(var(--badge-inset) + var(--badge-off));right:calc(var(--badge-inset) + var(--badge-off))}
        .dark .{{ $scope }}{background:var(--badge-bg-d);color:var(--badge-fg-d)}
    </style>
    <span class="{{ $scope }} pb-discount-badge pb-discount-badge--{{ $position }}" style="{{ $vars }}">{{ $text }}</span>
@endif
