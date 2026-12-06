@php
    // بنر تخفیف: یک المان، هر جایی که کاربر بخواهد — بالا، لبه‌ها، وسط،
    // یا روی خود اسلایدر. رنگ/اندازه/تصویر/عنوان همه از تنظیمات می‌آیند.
    use Elearnac\PageBuilder\Services\SliderPromo;

    $banner = (array) ($promo['banner'] ?? []);
    $position = (string) ($banner['position'] ?? 'flow-top');
    $isOverlay = str_starts_with($position, 'overlay-');
    $offset = (int) ($banner['offset'] ?? 12);

    $title = ($banner['show_title'] ?? true) ? trim((string) ($banner['title'] ?? '')) : '';
    $text = trim((string) ($banner['text'] ?? ''));
    $badge = trim((string) ($banner['badge'] ?? ''));
    $badge = $badge !== '' ? $badge : $banner['percent_text'].'٪ تخفیف';
    $icon = (string) ($banner['icon'] ?? 'fas fa-bolt');
    $url = trim((string) ($banner['url'] ?? ''));
    $image = $banner['image'] ?? null;
    $imageMode = ($banner['image_mode'] ?? 'side') === 'bg' ? 'bg' : 'side';
    $gradient = trim((string) ($banner['bg2'] ?? '')) !== '';

    $slides = array_values(array_filter((array) ($banner['slides'] ?? []), static fn (array $slide): bool =>
        trim($slide['title'] ?? '') !== '' || trim($slide['text'] ?? '') !== ''
        || trim($slide['badge'] ?? '') !== '' || ($slide['image'] ?? null) !== null));

    $tag = $url !== '' ? 'a' : 'div';
    $style = SliderPromo::positionStyle($position, $offset)
        .';--bn-radius:'.(int) ($banner['radius'] ?? 16).'px'
        .';--bn-pad:'.(int) ($banner['padding'] ?? 16).'px'
        .';--bn-font:'.(int) ($banner['font_size'] ?? 15).'px'
        .';--bn-bg:'.e($banner['bg'] ?? '#18181b')
        .';--bn-text:'.e($banner['text_color'] ?? '#ffffff')
        .';--bn-accent:'.e($banner['accent_color'] ?? '#fde047')
        .((int) ($banner['width'] ?? 0) > 0 ? ';--bn-w:'.(int) $banner['width'].'px' : '')
        .((int) ($banner['height'] ?? 0) > 0 ? ';--bn-h:'.(int) $banner['height'].'px' : '')
        .($gradient ? ';--bn-bg2:'.e($banner['bg2']) : '')
    ;
@endphp
<div class="pb-promo-wrap {{ $isOverlay ? 'pb-pos-overlay' : '' }}" style="{{ $style }}" data-pb-promo-banner>
    <{{ $tag }} class="pb-promo {{ $gradient ? 'pb-promo-gradient' : '' }}"
        @if ($tag === 'a') href="{{ $url }}" @endif>
        @if ($image !== null && $imageMode === 'bg')
            <span class="pb-bn-bg" style="background-image:url('{{ $image }}')"></span>
        @endif

        <div class="pb-bn-main">
            <div class="pb-bn-row">
                @if ($icon !== '')
                    <span class="pb-bn-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                @endif

                @if ($image !== null && $imageMode === 'side')
                    <img class="pb-bn-img" src="{{ $image }}" alt="{{ $title !== '' ? $title : $badge }}" loading="lazy">
                @endif

                <span class="pb-bn-copy">
                    @if ($title !== '')
                        <span class="pb-bn-title">{{ $title }}</span>
                    @endif
                    @if ($text !== '')
                        <span class="pb-bn-text">{{ $text }}</span>
                    @endif
                </span>

                <span class="pb-bn-badge">{{ $badge }}</span>
            </div>

            @if (count($slides) > 0)
                <div class="pb-bn-slides" style="--n:{{ count($slides) }}">
                    @foreach ($slides as $index => $slide)
                        <div class="pb-bn-slide" style="--i:{{ $index }}">
                            @if (($slide['image'] ?? null) !== null)
                                <span class="pb-bn-slide-img" style="background-image:url('{{ $slide['image'] }}')"></span>
                            @endif
                            <span class="pb-bn-copy">
                                @if ($slide['title'] !== '')
                                    <span class="pb-bn-title">{{ $slide['title'] }}</span>
                                @endif
                                @if ($slide['text'] !== '')
                                    <span class="pb-bn-text">{{ $slide['text'] }}</span>
                                @endif
                            </span>
                            @if ($slide['badge'] !== '')
                                <span class="pb-bn-badge">{{ $slide['badge'] }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            <p class="pb-bn-phase" data-phase-state="before">تخفیف هنوز شروع نشده است</p>
            <p class="pb-bn-phase" data-phase-state="ended">این تخفیف پایان یافته است</p>
        </div>
    </{{ $tag }}>
</div>
