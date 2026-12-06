@php
    // یک پارتیال، سه فاز: «تا شروع»، «تا پایان» و «پایان یافت». جایگاه، رنگ و
    // اندازه همه از تنظیمات می‌آیند؛ فقط مهلت و پیام عوض می‌شود.
    use Elearnac\PageBuilder\Services\SliderPromo;

    $countdown = (array) ($promo['countdown'] ?? []);
    if (! ($countdown['show'] ?? true)) {
        return;
    }

    $isStart = $phase === 'before';
    $position = (string) ($isStart
        ? ($countdown['start_position'] ?? 'overlay-center')
        : ($countdown['position'] ?? 'overlay-bottom'));
    $isOverlay = str_starts_with($position, 'overlay-');
    $offset = (int) ($countdown['offset'] ?? 12);
    $until = (int) $until;
    // یک ساعتِ از قبل تمامشده نباید رندر شود، وگرنه اسکریپت بی‌نهایت خبر می‌دهد.
    $expired = $phase === 'ended' || ($until > 0 && $until <= time());

    $radius = (int) ($countdown['radius'] ?? 14);
    $size = (int) ($countdown['size'] ?? 0);
    $style = SliderPromo::positionStyle($position, $offset)
        .';--cd-radius:'.$radius.'px'
        .';--cd-num:'.($size > 0 ? $size : 24).'px'
        .';--cd-text:'.e($countdown['text_color'] ?? '#ffffff')
        .';--cd-accent:'.e($countdown['accent_color'] ?? '#fde047')
        .(($countdown['bg'] ?? '') !== '' ? ';--cd-bg:'.e($countdown['bg']) : '')
    ;

    $fa = static fn (int $n): string => strtr((string) $n, [
        '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
        '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹',
    ]);

    $remaining = max(0, $until - time());
    $units = [
        'days' => ['label' => 'روز', 'value' => intdiv($remaining, 86400)],
        'hours' => ['label' => 'ساعت', 'value' => intdiv($remaining % 86400, 3600)],
        'minutes' => ['label' => 'دقیقه', 'value' => intdiv($remaining % 3600, 60)],
        'seconds' => ['label' => 'ثانیه', 'value' => $remaining % 60],
    ];

    $title = match ($phase) {
        'before' => 'شمارش معکوس تا شروع تخفیف',
        'active' => 'شمارش معکوس تا پایان تخفیف',
        default => 'وضعیت تخفیف',
    };
@endphp
<div class="pb-cd pb-cd--{{ $countdown['style'] ?? 'boxes' }} {{ $isOverlay ? 'pb-pos-overlay' : '' }}"
     style="{{ $style }}"
     @if (! $expired) data-countdown="{{ $isStart ? 'start' : 'end' }}" @endif>
    @if ($expired)
        <p class="pb-cd-ended"><i class="far fa-circle-xmark" aria-hidden="true"></i> تخفیف پایان یافت</p>
    @else
        <p class="pb-cd-title">{{ $title }}</p>
        <div class="pb-cd-row"
             data-pb-countdown-target
             data-pb-countdown-until="{{ $until }}"
             data-pb-countdown-phase="{{ $phase }}">
            @foreach ($units as $key => $unit)
                <span class="pb-cd-unit" data-unit="{{ $key }}">
                    <span class="pb-cd-num">{{ $fa($unit['value']) }}</span>
                    <span class="pb-cd-label">{{ $unit['label'] }}</span>
                </span>
            @endforeach
        </div>
    @endif
</div>
