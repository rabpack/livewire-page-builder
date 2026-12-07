@php
    /**
     * شبکه‌های اجتماعی — دکمه‌های اشتراک‌گذاری صفحه یا لینک پروفایل شبکه‌های
     * اجتماعی صاحب سایت.
     *
     * سرور همه چیز را میسازد: آدرس اشتراک، آیکون، رنگ و اندازه. اسکریپت فقط
     * دو کار کوچک میکند — آدرس صفحهٔ جاری را در لینکهای اشتراک میگذارد (وقتی
     * کاربر آدرس دلخواه نداده) و دکمهٔ «کپی لینک» را عملی میکند. بنابراین بدون
     * جاوااسکریپت هم دکمهها کار میکنند و موتور جستجو لینکها را میبیند.
     *
     * هر رنگ یک جفت کامل روشن/تیره دارد و هر اندازه، شکل، فاصله و برچسب
     * قابل تنظیم است — همان چهار قاعدهٔ ثابت المانها.
     */
    $scope = 'pb-soc-'.substr(md5((string) $path), 0, 10);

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
    /** یک فیلد خالی یعنی «از روی اندازهٔ ازپیشتعیینشده» — فقط در حالت دستی خوانده میشود. */
    $manual = static function (mixed $value, int $min, int $max): ?int {
        if (! is_numeric($value)) {
            return null;
        }

        return max($min, min($max, (int) round((float) $value)));
    };
    $oneOf = static fn (mixed $value, array $allowed, string $fallback): string => in_array((string) $value, $allowed, true) ? (string) $value : $fallback;

    $presets = [
        'xs' => ['icon' => 16, 'pad' => 6, 'gap' => 6, 'label' => 10, 'title' => 14],
        'sm' => ['icon' => 20, 'pad' => 8, 'gap' => 8, 'label' => 11, 'title' => 16],
        'md' => ['icon' => 24, 'pad' => 10, 'gap' => 12, 'label' => 12, 'title' => 18],
        'lg' => ['icon' => 30, 'pad' => 12, 'gap' => 16, 'label' => 13, 'title' => 22],
        'xl' => ['icon' => 38, 'pad' => 14, 'gap' => 20, 'label' => 14, 'title' => 26],
    ];
    $size = $oneOf($setting('size'), ['xs', 'sm', 'md', 'lg', 'xl', 'custom'], 'md');
    $custom = $size === 'custom';
    $preset = $presets[$size] ?? $presets['md'];

    $iconSize = ($custom ? $manual($setting('icon_size'), 8, 300) : null) ?? $preset['icon'];
    $labelSize = ($custom ? $manual($setting('label_font_size'), 8, 100) : null) ?? $preset['label'];
    $titleSize = ($custom ? $manual($setting('title_font_size'), 8, 160) : null) ?? $preset['title'];
    $gap = ($custom ? $manual($setting('gap'), 0, 200) : null) ?? $preset['gap'];
    $padding = ($custom ? $manual($setting('padding'), 0, 200) : null) ?? $preset['pad'];

    $radius = $num($setting('radius'), 14, 0, 200);
    $borderWidth = $num($setting('border_width'), 1, 0, 20);
    $shape = $oneOf($setting('button_shape'), ['circle', 'rounded', 'square', 'plain'], 'circle');
    $direction = $oneOf($setting('direction'), ['row', 'column'], 'row');
    $align = $oneOf($setting('align'), ['start', 'center', 'end'], 'start');
    [$justify, $alignItems] = match ($align) {
        'end' => ['flex-end', 'flex-end'],
        'center' => ['center', 'center'],
        default => ['flex-start', 'flex-start'],
    };

    $showLabel = (bool) $setting('show_label', false);
    $labelPosition = $oneOf($setting('label_position'), ['bottom', 'start', 'end'], 'bottom');
    $brandColors = (bool) $setting('brand_colors', false);
    $title = trim(strip_tags((string) $setting('title', '')));

    $mode = $oneOf($setting('social_mode'), ['share', 'links'], 'share');
    $items = [];
    $dynamicUrl = false;
    $encodedPageUrl = '';

    if ($mode === 'share') {
        $pageUrl = trim((string) $setting('share_url', ''));
        $dynamicUrl = $pageUrl === '';
        if ($pageUrl === '') {
            $pageUrl = url()->current();
        }
        $encodedPageUrl = rawurlencode($pageUrl);
        $shareText = trim(strip_tags((string) $setting('share_text', '')));
        $chosen = (array) $setting('networks', []);

        foreach (array_keys(\Elearnac\PageBuilder\Support\SocialNetworks::shareOptions()) as $key) {
            if (! in_array($key, $chosen, true)) {
                continue;
            }
            $isCopy = \Elearnac\PageBuilder\Support\SocialNetworks::isCopy($key);
            $href = \Elearnac\PageBuilder\Support\SocialNetworks::shareUrl($key, $pageUrl, $shareText);
            // «کپی لینک» مقصدی ندارد — دکمه است و آدرس را از همین صفحه میخواند.
            if ($href === null && ! $isCopy) {
                continue;
            }
            $items[] = [
                'key' => $key,
                'icon' => \Elearnac\PageBuilder\Support\SocialNetworks::icon($key),
                'label' => \Elearnac\PageBuilder\Support\SocialNetworks::label($key),
                'href' => $href ?? $pageUrl,
                'copy' => $isCopy,
                'brand' => \Elearnac\PageBuilder\Support\SocialNetworks::brand($key),
                'brand_dark' => \Elearnac\PageBuilder\Support\SocialNetworks::brand($key, true),
            ];
        }
    } else {
        foreach ((array) $setting('links', []) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $url = \Elearnac\PageBuilder\Support\SafeUrl::sanitize((string) ($row['url'] ?? ''));
            if ($url === '#') {
                continue;
            }
            $key = (string) ($row['platform'] ?? '');
            $customIcon = trim((string) ($row['icon'] ?? ''));
            $customLabel = trim(strip_tags((string) ($row['label'] ?? '')));
            $items[] = [
                'key' => $key,
                'icon' => $customIcon !== ''
                    ? \Elearnac\PageBuilder\Support\FontAwesomeIcon::normalize($customIcon)
                    : \Elearnac\PageBuilder\Support\SocialNetworks::icon($key),
                'label' => $customLabel !== '' ? $customLabel : \Elearnac\PageBuilder\Support\SocialNetworks::label($key),
                'href' => $url,
                'copy' => false,
                'brand' => \Elearnac\PageBuilder\Support\SocialNetworks::brand($key),
                'brand_dark' => \Elearnac\PageBuilder\Support\SocialNetworks::brand($key, true),
            ];
        }
    }

    // داخل ویرایشگر هیچ لینکی نباید صفحه را عوض کند؛ پیشنمایش فقط ظاهر را نشان میدهد.
    if ($editable) {
        foreach ($items as &$item) {
            $item['href'] = '#';
        }
        unset($item);
    }

    $radiusValue = match ($shape) {
        'circle' => 999,
        'square', 'plain' => 0,
        default => $radius,
    };

    $vars = implode(';', [
        '--soc-icon:'.$iconSize.'px',
        '--soc-pad:'.$padding.'px',
        '--soc-gap:'.$gap.'px',
        '--soc-label-size:'.$labelSize.'px',
        '--soc-title-size:'.$titleSize.'px',
        '--soc-radius:'.$radiusValue.'px',
        '--soc-bw:'.($shape === 'plain' ? 0 : $borderWidth).'px',
        '--soc-justify:'.$justify,
        '--soc-items:'.$alignItems,
        '--soc-icon-bg:'.$hex($setting('icon_bg'), '#0f172a'),
        '--soc-icon-bg-d:'.$hex($setting('icon_bg_dark'), '#e2e8f0'),
        '--soc-icon-bg-hover:'.$hex($setting('icon_bg_hover'), '#18b7a5'),
        '--soc-icon-bg-hover-d:'.$hex($setting('icon_bg_hover_dark'), '#22d3ee'),
        '--soc-icon-fg:'.$hex($setting('icon_color'), '#ffffff'),
        '--soc-icon-fg-d:'.$hex($setting('icon_color_dark'), '#f8fafc'),
        '--soc-icon-fg-hover:'.$hex($setting('icon_hover'), '#ffffff'),
        '--soc-icon-fg-hover-d:'.$hex($setting('icon_hover_dark'), '#083344'),
        '--soc-label:'.$hex($setting('label_color'), '#334155'),
        '--soc-label-d:'.$hex($setting('label_color_dark'), '#cbd5e1'),
        '--soc-title:'.$hex($setting('title_color'), '#0f172a'),
        '--soc-title-d:'.$hex($setting('title_color_dark'), '#f1f5f9'),
        '--soc-border:'.$hex($setting('border_color'), '#e2e8f0'),
        '--soc-border-d:'.$hex($setting('border_color_dark'), '#334155'),
        '--soc-bg:'.$hex($setting('background'), 'transparent'),
        '--soc-bg-d:'.$hex($setting('background_dark'), 'transparent'),
    ]);

    $classes = trim('pb-social '.($classes ?? ''));
    $emptyText = $mode === 'share'
        ? 'هیچ شبکهای برای اشتراکگذاری انتخاب نشده است.'
        : 'هنوز لینکی اضافه نشده است.';
@endphp
<div class="{{ $classes }} {{ $scope }}" data-pb-social="{{ $scope }}" data-mode="{{ $mode }}"
     @if ($editable) data-pb-editable="1" @endif
     @if ($dynamicUrl) data-pb-share-dynamic="1" data-pb-page-url="{{ $encodedPageUrl }}" @endif
     style="{{ $style ?? '' }}{{ ($style ?? '') !== '' ? ';' : '' }}{{ $vars }};">
    <style>
        .{{ $scope }}{box-sizing:border-box;background:var(--soc-bg)}
        .{{ $scope }} .pb-social-title{margin:0 0 calc(var(--soc-gap) * .8);font-size:var(--soc-title-size);font-weight:700;line-height:1.7;color:var(--soc-title)}
        .{{ $scope }} .pb-social-row{display:flex;flex-wrap:wrap;justify-content:var(--soc-justify);gap:var(--soc-gap);list-style:none;margin:0;padding:0}
        .{{ $scope }} .pb-social-row.pb-social-column{flex-direction:column;align-items:var(--soc-items)}
        .{{ $scope }} .pb-social-item{display:flex;align-items:center;gap:calc(var(--soc-gap) * .45);min-width:0}
        .{{ $scope }} .pb-social-item.pb-social-pos-bottom{flex-direction:column;text-align:center}
        .{{ $scope }} .pb-social-item.pb-social-pos-start .pb-social-label{order:-1}
        .{{ $scope }} .pb-social-btn{position:relative;display:inline-flex;align-items:center;justify-content:center;flex:none;box-sizing:border-box;
            width:calc(var(--soc-icon) + var(--soc-pad) * 2);height:calc(var(--soc-icon) + var(--soc-pad) * 2);
            padding:0;font-size:var(--soc-icon);line-height:1;text-decoration:none;cursor:pointer;
            background:var(--soc-item-bg, var(--soc-icon-bg));color:var(--soc-item-fg, var(--soc-icon-fg));
            border:var(--soc-bw) solid var(--soc-border);border-radius:var(--soc-radius);
            transition:background .18s ease,color .18s ease,border-color .18s ease,transform .18s ease,filter .18s ease}
        .{{ $scope }} .pb-social-btn:hover{background:var(--soc-icon-bg-hover);color:var(--soc-icon-fg-hover);transform:translateY(-2px)}
        .{{ $scope }} .pb-social-btn:focus-visible{outline:2px solid var(--soc-icon-bg-hover);outline-offset:2px}
        .{{ $scope }} .pb-social-icon{display:inline-flex;align-items:center;justify-content:center;pointer-events:none}
        .{{ $scope }} .pb-social-label{font-size:var(--soc-label-size);line-height:1.6;color:var(--soc-label);max-width:12rem;overflow-wrap:anywhere}
        .{{ $scope }} .pb-social-shape-circle .pb-social-btn{border-radius:50%}
        .{{ $scope }} .pb-social-shape-square .pb-social-btn{border-radius:0}
        .{{ $scope }} .pb-social-shape-plain .pb-social-btn{background:transparent;border-color:transparent;color:var(--soc-item-bg, var(--soc-icon-bg))}
        .{{ $scope }} .pb-social-shape-plain .pb-social-btn:hover{background:transparent;color:var(--soc-icon-bg-hover);transform:none}
        .{{ $scope }} .pb-social-brand .pb-social-btn:hover{background:var(--soc-item-bg, var(--soc-icon-bg));color:var(--soc-item-fg, var(--soc-icon-fg));filter:brightness(.92)}
        .{{ $scope }} .pb-social-empty{margin:0;font-size:var(--soc-label-size);line-height:1.8;color:var(--soc-label)}
        .{{ $scope }} .pb-social-btn[data-copied="1"]::after{content:'کپی شد';position:absolute;bottom:calc(100% + 6px);left:50%;transform:translateX(-50%);
            padding:4px 8px;border-radius:6px;background:#0f172a;color:#fff;font-size:11px;white-space:nowrap;z-index:6}
        .dark .{{ $scope }}{background:var(--soc-bg-d)}
        .dark .{{ $scope }} .pb-social-title{color:var(--soc-title-d)}
        .dark .{{ $scope }} .pb-social-label,.dark .{{ $scope }} .pb-social-empty{color:var(--soc-label-d)}
        .dark .{{ $scope }} .pb-social-btn{background:var(--soc-item-bg-d, var(--soc-icon-bg-d));color:var(--soc-item-fg-d, var(--soc-icon-fg-d));border-color:var(--soc-border-d)}
        .dark .{{ $scope }} .pb-social-btn:hover{background:var(--soc-icon-bg-hover-d);color:var(--soc-icon-fg-hover-d)}
        .dark .{{ $scope }} .pb-social-shape-plain .pb-social-btn{background:transparent;border-color:transparent;color:var(--soc-item-bg-d, var(--soc-icon-bg-d))}
        .dark .{{ $scope }} .pb-social-shape-plain .pb-social-btn:hover{background:transparent;color:var(--soc-icon-bg-hover-d)}
        .dark .{{ $scope }} .pb-social-brand .pb-social-btn:hover{background:var(--soc-item-bg-d, var(--soc-icon-bg-d));color:var(--soc-item-fg-d, var(--soc-icon-fg-d));filter:brightness(1.12)}
        .dark .{{ $scope }} .pb-social-btn[data-copied="1"]::after{background:#e2e8f0;color:#0f172a}
    </style>

    @if ($title !== '')
        <div class="pb-social-title" @include('page-builder::components.partials.inline-attrs', ['path' => $path, 'key' => 'title', 'editable' => $editable])>{{ $title }}</div>
    @endif

    @if (count($items) === 0)
        <p class="pb-social-empty">{{ $emptyText }}</p>
    @else
        <ul class="pb-social-row pb-social-shape-{{ $shape }} pb-social-{{ $direction }}{{ $brandColors ? ' pb-social-brand' : '' }}"
            aria-label="{{ $mode === 'share' ? 'اشتراکگذاری صفحه' : 'شبکههای اجتماعی' }}">
            @foreach ($items as $item)
                <li class="pb-social-item pb-social-pos-{{ $labelPosition }}"
                    @if ($brandColors) style="--soc-item-bg:{{ $item['brand'] }};--soc-item-bg-d:{{ $item['brand_dark'] }};--soc-item-fg:#ffffff;--soc-item-fg-d:#ffffff;" @endif>
                    @if ($item['copy'])
                        <button type="button" class="pb-social-btn" data-pb-share-copy
                                aria-label="کپی لینک صفحه" title="کپی لینک صفحه">
                            <span class="pb-social-icon"><i class="{{ $item['icon'] }}" aria-hidden="true"></i></span>
                        </button>
                    @else
                        <a class="pb-social-btn" href="{{ $item['href'] }}"
                           @if (! str_starts_with($item['href'], 'mailto:')) target="_blank" rel="noopener noreferrer" @endif
                           aria-label="{{ $item['label'] }}" title="{{ $item['label'] }}">
                            <span class="pb-social-icon"><i class="{{ $item['icon'] }}" aria-hidden="true"></i></span>
                        </a>
                    @endif

                    @if ($showLabel)
                        <span class="pb-social-label">{{ $item['label'] }}</span>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif

    @once
        @include('page-builder::components.partials.social-script')
    @endonce
</div>
