@php
    $prices = $priceCalculator->calculate((array) ($item['_raw'] ?? $item), $pricing);
    if (! empty($promo['active'])) {
        $prices = $priceCalculator->applyPromotion($prices, (float) $promo['percent']);
    }
    $role = (string) ($settings['price_role'] ?? 'full');
    $decimals = max(0, min(4, (int) ($pricing['decimals'] ?? 0)));
    $currency = trim((string) ($pricing['currency'] ?? 'تومان'));
    $format = static fn (mixed $value): string => $value === null ? '' : number_format((float) $value, $decimals, '.', '،');
    $money = static fn (mixed $value) => $format($value).($currency !== '' && $value !== null ? ' '.$currency : '');
    $finalText = $prices['is_free'] ? (string) ($pricing['free_label'] ?? 'رایگان') : $money($prices['final']);
    $hasDiscount = $prices['original'] !== null && $prices['final'] !== null && $prices['original'] > $prices['final'];
@endphp

@if ($prices['final'] !== null)
    @if ($role === 'full')
        <div class="flex flex-wrap items-center gap-2">
            @if ($hasDiscount)
                <del class="text-xs opacity-60">{{ $money($prices['original']) }}</del>
            @endif
            <span class="font-extrabold">{{ $finalText }}</span>
        </div>
        {{-- همان برچسب مشترک کارتها؛ جای آن گوشهٔ کارت است، نه داخل متن قیمت. --}}
        @include('page-builder::components.partials.discount-badge', [
            'badge' => $badge ?? null,
            'original' => $prices['original'],
            'final' => $prices['final'],
        ])
    @elseif ($role === 'original')
        <span>{{ $money($prices['original']) }}</span>
    @elseif ($role === 'discount_amount')
        <span>{{ $money($prices['discount_amount']) }}</span>
    @elseif ($role === 'discount_percent')
        <span>{{ $format($prices['discount_percent']) }}٪</span>
    @else
        <span>{{ $finalText }}</span>
    @endif
@endif
