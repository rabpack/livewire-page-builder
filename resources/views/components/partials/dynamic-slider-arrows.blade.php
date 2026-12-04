<div class="pb-slider-arrows">
    @if ($showPrevious)
        <button type="button" id="{{ $previousArrowId }}"
                class="swiper-button-prev pb-slider-arrow pb-slider-prev"
                aria-controls="{{ $sliderId }}" aria-label="اسلاید قبلی">
            <i class="{{ $previousIcon }}" aria-hidden="true"></i>
        </button>
    @endif
    @if ($showNext)
        <button type="button" id="{{ $nextArrowId }}"
                class="swiper-button-next pb-slider-arrow pb-slider-next"
                aria-controls="{{ $sliderId }}" aria-label="اسلاید بعدی">
            <i class="{{ $nextIcon }}" aria-hidden="true"></i>
        </button>
    @endif
</div>
