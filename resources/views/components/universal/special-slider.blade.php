@php
    $promo = is_array($promo ?? null) ? $promo : null;
    $phase = $promo['phase'] ?? 'active';
    $banner = $promo['banner'] ?? null;
    $bannerPosition = (string) ($banner['position'] ?? 'flow-top');
    $bannerEnabled = $banner !== null && $banner['enabled'];
    // flow = در جریان صفحه (بالا/پایین)، overlay = روی خود اسلایدر.
    $bannerInFlow = $bannerEnabled && str_starts_with($bannerPosition, 'flow-');
    $bannerOverlay = $bannerEnabled && str_starts_with($bannerPosition, 'overlay-');
    $countdown = $promo['countdown'] ?? null;
    $blur = (int) ($promo['blur'] ?? 0);
    // درصد صفر یعنی هیچ تخفیفی در کار نیست؛ آن وقت حتی استایل و اسکریپت
    // تخفیف هم رندر نمیشود تا خروجی دقیقاً با اسلایدر داینامیک یکی باشد.
    $hasPromo = $promo !== null;
@endphp
{{-- هر کامپوننت لیوایو فقط یک ریشه دارد، پس بنر، اسلایدر و شمارش معکوسها
     داخل همین یک دیو می‌نشینند. فاز (قبل/در جریان/پایان) روی ریشه می‌آید
     و CSS خودش محو، تخفیف و شمارش معکوس را جابه‌جا می‌کند. --}}
<div class="pb-special-slider"
     data-phase="{{ $phase }}"
     data-editable="{{ ($editable ?? false) ? '1' : '0' }}"
     style="--pb-blur:{{ $blur }}px">
    @if ($hasPromo)
        @include('page-builder::components.partials.discount-style')
    @endif

    @if ($bannerInFlow && $bannerPosition === 'flow-top')
        @include('page-builder::components.partials.discount-banner')
    @endif

    <div class="pb-special-slider-stage" style="position:relative">
        @include('page-builder::components.universal.dynamic-slider')

        @if ($bannerOverlay)
            @include('page-builder::components.partials.discount-banner')
        @endif

        @if ($countdown !== null && $countdown['show'])
            @if ($phase === 'before' && ($promo['starts_at'] ?? 0) > 0)
                @include('page-builder::components.partials.discount-countdown', [
                    'phase' => 'before', 'until' => $promo['starts_at'], 'promo' => $promo,
                ])
            @elseif ($phase === 'active' && ($promo['ends_at'] ?? 0) > 0)
                @include('page-builder::components.partials.discount-countdown', [
                    'phase' => 'active', 'until' => $promo['ends_at'], 'promo' => $promo,
                ])
            @elseif ($phase === 'ended')
                @include('page-builder::components.partials.discount-countdown', [
                    'phase' => 'ended', 'until' => 0, 'promo' => $promo,
                ])
            @endif
        @endif
    </div>

    @if ($bannerInFlow && $bannerPosition === 'flow-bottom')
        @include('page-builder::components.partials.discount-banner')
    @endif

    @if ($hasPromo)
        @include('page-builder::components.partials.discount-countdown-script')
    @endif
</div>
