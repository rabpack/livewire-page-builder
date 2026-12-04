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
                        <article class="pb-dynamic-slider-card" @if ($swiper['parallax'] ?? false) data-swiper-parallax="-12%" @endif>
                            @include('page-builder::components.partials.dynamic-slider-card', [
                                'blocks' => $card,
                                'item' => $item,
                                'path' => $path.'.settings.card',
                                'pricing' => $pricing,
                                'editable' => $editable,
                                'spaLinks' => $spaLinks,
                                'device' => $device,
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
