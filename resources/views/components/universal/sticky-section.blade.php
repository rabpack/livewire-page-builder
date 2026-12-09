@php
    /**
     * بخش چسبان — a sticky wrapper around whatever the owner drops inside it.
     *
     * The script never does anything but flip `data-stuck` on the root: the
     * shadow, the border and the blur are all CSS, so a page with reduced
     * motion or no JavaScript still pins correctly (it just never gains the
     * "floating" affordance).
     *
     * Owner's four standing rules hold: complete light/dark colour pairs,
     * every size a control, no hardcoded value, and the offset is a number
     * so a page with its own top bar can pin underneath it.
     */
    $scope = 'pb-stk-'.substr(md5((string) $path), 0, 10);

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

    $enabled = (bool) $setting('enabled', true);
    $blur = (bool) $setting('blur', false);
    $shadow = (bool) $setting('stuck_shadow', true);
    $top = $num($setting('top'), 0, 0, 400);
    $zIndex = $num($setting('z_index'), 50, 1, 1000);
    $blurAmount = $num($setting('blur_amount'), 12, 0, 40);

    $vars = implode(';', [
        '--stk-bg:'.$hex($setting('bar_bg'), '#ffffff'),
        '--stk-bg-d:'.$hex($setting('bar_bg_dark'), '#0f172a'),
        '--stk-border:'.$hex($setting('bar_border'), '#e2e8f0'),
        '--stk-border-d:'.$hex($setting('bar_border_dark'), '#334155'),
        '--stk-blur:'.($blur ? 'blur('.$blurAmount.'px)' : 'none'),
        '--stk-shadow:'.($shadow ? '0 10px 24px rgba(15,23,42,.10)' : 'none'),
        '--stk-shadow-d:'.($shadow ? '0 10px 24px rgba(0,0,0,.35)' : 'none'),
    ]);
@endphp
<div class="pb-sticky {{ $scope }}"
     data-pb-sticky
     data-pb-sticky-top="{{ $top }}"
     @if (! $enabled) data-sticky="off" @endif
     style="{{ $vars }};">
    <style>
        {{-- چسبیدن باید روی قاب عمومی المان باشد، نه روی خود المان.
             قابِ این المان والدِ کوتاهی است (ارتفاعش برابر خود المان)، پس
             position:sticky روی ریشهٔ المان هیچ جایی برای چسبیدن ندارد و المان
             با صفحه پایین میرود. والدِ قاب (.pb-page-body) بلند است، پس همانجا
             است که چسبیدن معنا پیدا میکند. کلاس سفارشی و شناسهٔ کاربر روی قاب
             میماند، چون قاب همچنان جعبهٔ خودش را دارد. --}}
        .pb-block[data-pb-path="{{ $path }}"]{position:sticky;top:{{ $top }}px;z-index:{{ $zIndex }}}
        {{-- چسبیدن داخل محیط ویرایشگر باید خاموش باشد: یک بخش چسبان در پیش‌نمایش
             روی المان‌های پایین‌تر می‌نشیند و کلیک‌ها را می‌گیرد؛ برای همین صاحب
             کار می‌دید تنظیمات به‌جای المان انتخابی، روی همین بخش باز می‌شود.
             صفحهٔ منتشرشده حالت واقعی را نگه می‌دارد. --}}
        [data-page-builder-preview] .pb-block[data-pb-path="{{ $path }}"]{position:static;z-index:auto}
        @unless ($enabled)
            .pb-block[data-pb-path="{{ $path }}"]{position:static;z-index:auto}
        @endunless
        .{{ $scope }}{position:relative;width:100%;box-sizing:border-box;background:var(--stk-bg);-webkit-backdrop-filter:var(--stk-blur);backdrop-filter:var(--stk-blur);box-shadow:none;border-bottom:1px solid transparent;transition:box-shadow .2s ease,border-color .2s ease}
        .{{ $scope }}[data-sticky="off"]{position:static}
        .{{ $scope }}[data-stuck="1"]{box-shadow:var(--stk-shadow);border-bottom-color:var(--stk-border)}
        .dark .{{ $scope }}{background:var(--stk-bg-d)}
        .dark .{{ $scope }}[data-stuck="1"]{box-shadow:var(--stk-shadow-d);border-bottom-color:var(--stk-border-d)}
        @media (prefers-reduced-motion:reduce){.{{ $scope }}{transition:none}}
    </style>

    @include('page-builder::components.partials.children', [
        'children' => $children,
        'path' => $path,
        'editable' => $editable,
    ])

    @if ($editable && count($children) === 0)
        <p style="margin:0;padding:.75rem;font-size:13px;color:#64748b">
            المانی که باید بچسبد (مثلاً یک «منو» یا «تیکر») را داخل این بخش بکشید.
        </p>
    @endif

    @once
        @include('page-builder::components.partials.sticky-section-script')
    @endonce
</div>
