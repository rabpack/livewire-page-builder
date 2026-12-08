@php
    /**
     * بازگشت به بالا — a floating return-to-top button.
     *
     * The script only flips `data-visible` and scrolls; the look, the place,
     * the size and both colour themes are all controls. It never renders
     * when the owner turned it off, and it respects `prefers-reduced-motion`
     * by jumping instead of gliding.
     *
     * Owner's four standing rules hold: complete light/dark colour pairs,
     * nothing hardcoded, comfortable at 390px (46px target, 20px clear of
     * the edge), and wording that fits any project.
     */
    $scope = 'pb-btt-'.substr(md5((string) $path), 0, 10);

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

    $show = (bool) $setting('show', true);
    $label = trim((string) $setting('label', ''));
    $position = $oneOf($setting('position'), ['br', 'bl', 'tr', 'tl'], 'br');
    $offset = $num($setting('offset'), 20, 4, 120);
    $showAfter = $num($setting('show_after'), 400, 0, 5000);
    $size = $num($setting('size'), 46, 28, 120);
    $fontSize = $num($setting('font_size'), 16, 10, 40);
    $radius = $num($setting('radius'), 999, 0, 999);
    $glyph = $icon($setting('icon', 'fas fa-arrow-up'));

    $vars = implode(';', [
        '--btt-bg:'.$hex($setting('bg'), '#18b7a5'),
        '--btt-bg-d:'.$hex($setting('bg_dark'), '#22d3ee'),
        '--btt-text:'.$hex($setting('text'), '#ffffff'),
        '--btt-text-d:'.$hex($setting('text_dark'), '#04212b'),
        '--btt-hover:'.$hex($setting('hover_bg'), '#0f766e'),
        '--btt-hover-d:'.$hex($setting('hover_bg_dark'), '#67e8f9'),
        '--btt-off:'.$offset.'px',
        '--btt-size:'.$size.'px',
        '--btt-font:'.$fontSize.'px',
        '--btt-radius:'.$radius.'px',
    ]);
@endphp
{{-- The root must always exist: a Livewire component view without a root tag throws. --}}
<div style="display: contents">
    @if ($show)
        <style>
            .{{ $scope }}{position:fixed;z-index:60;display:inline-flex;align-items:center;justify-content:center;gap:.5em;box-sizing:border-box;width:var(--btt-size);height:var(--btt-size);padding:0;border:0;border-radius:var(--btt-radius);background:var(--btt-bg);color:var(--btt-text);font-family:inherit;font-size:var(--btt-font);line-height:1;cursor:pointer;opacity:0;visibility:hidden;pointer-events:none;transform:translateY(10px);transition:opacity .2s ease,transform .2s ease,background-color .2s ease}
            .{{ $scope }}[data-visible="1"]{opacity:1;visibility:visible;pointer-events:auto;transform:none}
            .{{ $scope }}:hover{background:var(--btt-hover)}
            .{{ $scope }}:focus-visible{outline:2px solid var(--btt-text);outline-offset:3px}
            .{{ $scope }}.pb-btt--with-label{width:auto;padding:0 calc(var(--btt-size) * .42)}
            .{{ $scope }} .pb-btt-label{font-size:var(--btt-font);white-space:nowrap}
            {{-- A floating contact stack may share this corner: it publishes its
                 own resting height as `--pb-fab-h-*` on the root, and the
                 button clears exactly that much room instead of hiding under
                 it. The default corners are already opposite, so this only
                 ever matters when an owner puts both on purpose. --}}
            .{{ $scope }}.pb-btt--bl{left:var(--btt-off);bottom:calc(var(--btt-off) + var(--pb-fab-h-bl,0px))}
            .{{ $scope }}.pb-btt--br{right:var(--btt-off);bottom:calc(var(--btt-off) + var(--pb-fab-h-br,0px))}
            .{{ $scope }}.pb-btt--tl{left:var(--btt-off);top:calc(var(--btt-off) + var(--pb-fab-h-tl,0px))}
            .{{ $scope }}.pb-btt--tr{right:var(--btt-off);top:calc(var(--btt-off) + var(--pb-fab-h-tr,0px))}
            .dark .{{ $scope }}{background:var(--btt-bg-d);color:var(--btt-text-d)}
            .dark .{{ $scope }}:hover{background:var(--btt-hover-d)}
            @media (prefers-reduced-motion:reduce){.{{ $scope }}{transition:none;transform:none}}
        </style>

        <button type="button"
                class="{{ $scope }} pb-btt pb-btt--{{ $position }}{{ $label !== '' ? ' pb-btt--with-label' : '' }}"
                style="{{ $vars }};"
                data-pb-back-to-top="{{ $showAfter }}"
                data-visible="0"
                aria-label="{{ $label !== '' ? $label : 'بازگشت به بالای صفحه' }}">
            @if ($glyph !== '')
                <i class="{{ $glyph }}" aria-hidden="true"></i>
            @endif
            @if ($label !== '')
                <span class="pb-btt-label">{{ $label }}</span>
            @endif
        </button>

        @once
            @include('page-builder::components.partials.back-to-top-script')
        @endonce
    @elseif ($editable)
        <p style="margin:0;font-size:13px;color:#64748b">نمایش دکمه «بازگشت به بالا» خاموش است.</p>
    @endif
</div>
