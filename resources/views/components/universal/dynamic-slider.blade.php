@php
    $navigationEnabled = isset($swiper['navigation']['nextEl'], $swiper['navigation']['prevEl']);
    $paginationEnabled = isset($swiper['pagination']['el']);
    $scrollbarEnabled = isset($swiper['scrollbar']['el']);
    $showPrevious = filter_var($appearance['show_prev'] ?? true, FILTER_VALIDATE_BOOLEAN);
    $showNext = filter_var($appearance['show_next'] ?? true, FILTER_VALIDATE_BOOLEAN);
    $arrowsVisible = $navigationEnabled && ($showPrevious || $showNext);
    $heading = trim((string) ($settings['heading'] ?? ''));
    $headerArrows = $arrowsVisible && $arrowPosition === 'header';
    $sliderConfig = json_encode($swiper, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);

    // برچسب تخفیف: پیکربندیِ سطحِ اسلایدر که تک‌تک کارتها از آن میخوانند.
    $badgeConfig = [
        'show' => (bool) ($settings['badge_show'] ?? true),
        'mode' => (string) ($settings['badge_mode'] ?? 'percent'),
        'text' => (string) ($settings['badge_text'] ?? ''),
        'currency' => trim((string) data_get($pricing, 'currency', 'تومان')),
        'position' => (string) ($settings['badge_position'] ?? 'tr'),
        'bg' => (string) ($settings['badge_bg'] ?? '#e11d48'),
        'bg_dark' => (string) ($settings['badge_bg_dark'] ?? '#fb7185'),
        'fg' => (string) ($settings['badge_fg'] ?? '#ffffff'),
        'fg_dark' => (string) ($settings['badge_fg_dark'] ?? '#4c0519'),
        'radius' => (int) ($settings['badge_radius'] ?? 999),
        'font_size' => (int) ($settings['badge_font_size'] ?? 11),
        'offset' => (int) ($settings['badge_offset'] ?? 10),
        'shadow' => (bool) ($settings['badge_shadow'] ?? true),
        'inset' => '0px',
    ];
@endphp
<section id="{{ $sliderId }}"
         class="pb-dynamic-slider relative {{ $classes }}"
         style="{{ $style }}"
         data-pb-product-slider
         data-swiper-config="{{ $sliderConfig }}"
         @if ($arrowTargetsJson !== '') data-pb-arrow-targets="{{ $arrowTargetsJson }}" @endif
         @if ($heading !== '') aria-labelledby="{{ $sliderId }}-heading" @else aria-label="اسلایدر محتوای داینامیک" @endif>
    <style>{!! $appearanceCss !!}</style>
    @if ($editable)
        <style>
            [data-pb-slider-card-element]{cursor:pointer;outline:1px dashed transparent;outline-offset:-2px}
            [data-pb-slider-card-element]:hover{outline-color:#18b7a5}
        </style>
    @endif

    @if ($heading !== '' || $headerArrows)
        <div class="pb-slider-header">
            @if ($heading !== '')
                <{{ $headingTag }} id="{{ $sliderId }}-heading" class="pb-slider-heading">{{ $heading }}</{{ $headingTag }}>
            @endif
            @if ($headerArrows)
                @include('page-builder::components.partials.dynamic-slider-arrows')
            @endif
        </div>
    @endif

    @if ($items->isNotEmpty())
        <div class="swiper">
            <div class="swiper-wrapper">
                @foreach ($items as $item)
                    <div class="swiper-slide">
                        <article class="pb-dynamic-slider-card relative" @if ($swiper['parallax'] ?? false) data-swiper-parallax="-12%" @endif>
                            @include('page-builder::components.partials.dynamic-slider-card', [
                                'blocks' => $card,
                                'item' => $item,
                                'path' => $path.'.settings.card',
                                'pricing' => $pricing,
                                'editable' => $editable,
                                'spaLinks' => $spaLinks,
                                'device' => $device,
                                'badgeConfig' => $badgeConfig,
                            ])
                        </article>
                    </div>
                @endforeach
            </div>
        </div>

        @if ($arrowsVisible && ! $headerArrows)
            @include('page-builder::components.partials.dynamic-slider-arrows')
        @endif

        @if ($paginationEnabled)
            <div id="{{ $sliderId }}-pagination" class="swiper-pagination pb-slider-pagination" aria-label="صفحهبندی اسلایدر"></div>
        @endif

        @if ($scrollbarEnabled)
            <div id="{{ $sliderId }}-scrollbar" class="swiper-scrollbar pb-slider-scrollbar"></div>
        @endif
    @else
        <p class="rounded-lg border border-dashed border-slate-300 px-4 py-8 text-center text-xs text-slate-400 dark:border-slate-700">
            {{ $settings['empty_message'] ?? 'فعلاً موردی برای نمایش وجود ندارد.' }}
        </p>
    @endif
</section>
