@php
    use Illuminate\Support\Str;
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    $classes = $catalog->classes($settings);
    $show = fn (string $key): bool => (bool) $setting($key, false);
    $columns = max(1, (int) $setting('columns', 3));
    $items = $items instanceof \Illuminate\Support\Collection ? $items : collect($items);
    $price = static fn (string $value): string => is_numeric($value) ? number_format((float) $value) : $value;

    // برچسب تخفیف: پیکربندی از تنظیمات المان؛ قیمت قبل/بعد از خودِ کارت.
    // پیش‌فرض روشن است، پس خودِ مقدار را با پیش‌فرض هم‌خوان میخوانیم.
    $badge = [
        'show' => (bool) $setting('badge_show', true),
        'mode' => (string) $setting('badge_mode', 'percent'),
        'text' => (string) $setting('badge_text', ''),
        'currency' => (string) $setting('badge_currency', 'تومان'),
        'position' => (string) $setting('badge_position', 'tr'),
        'bg' => (string) $setting('badge_bg', '#e11d48'),
        'bg_dark' => (string) $setting('badge_bg_dark', '#fb7185'),
        'fg' => (string) $setting('badge_fg', '#ffffff'),
        'fg_dark' => (string) $setting('badge_fg_dark', '#4c0519'),
        'radius' => (int) $setting('badge_radius', 999),
        'font_size' => (int) $setting('badge_font_size', 11),
        'offset' => (int) $setting('badge_offset', 10),
        'shadow' => (bool) $setting('badge_shadow', true),
    ];
@endphp
<div class="pb-grid {{ $classes }}" style="{{ $gridVariables }};gap:var(--pb-gap,1rem)">
    @forelse ($items as $item)
        @php
            $url = (string) ($item['url'] ?? '#');
            // قیمت قبل و بعدِ تخفیف، مستقل از اینکه خط قیمت نمایش داده شود.
            $originalPrice = is_numeric($item['price'] ?? null) ? (float) $item['price'] : null;
            $rawDiscount = (string) ($item['discount'] ?? '');
            $finalPrice = $rawDiscount !== '' && $rawDiscount !== '0' && is_numeric($rawDiscount) ? (float) $rawDiscount : null;
        @endphp
        <article class="pb-card relative flex h-full flex-col gap-2 overflow-hidden">
            @include('page-builder::components.partials.discount-badge', [
                'badge' => $badge, 'original' => $originalPrice, 'final' => $finalPrice,
            ])
            @if ($show('show_image') && ! empty($item['image']))
                <a href="{{ $url }}" class="block overflow-hidden rounded-lg">
                    <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy"
                         class="aspect-video w-full object-cover transition-transform duration-300 hover:scale-105">
                </a>
            @endif
            @if ($show('show_title') && ($item['title'] ?? '') !== '')
                <h3 class="pb-title line-clamp-2 text-base font-bold leading-6">
                    <a href="{{ $url }}" class="hover:text-brand-600 dark:hover:text-brand-300">{{ $item['title'] }}</a>
                </h3>
            @endif
            @if ($show('show_meta') && (($item['instructor'] ?? '') !== '' || ($item['meta'] ?? '') !== ''))
                <p class="pb-muted text-[11px]">
                    @if (($item['instructor'] ?? '') !== '')<span>{{ $item['instructor'] }}</span>@endif
                    @if (($item['meta'] ?? '') !== '')<span @if (($item['instructor'] ?? '') !== '') class="mx-1" @endif>{{ $item['meta'] }}</span>@endif
                </p>
            @endif
            @if ($show('show_text') && trim((string) ($item['short_text'] ?? ($item['text'] ?? ''))) !== '')
                <p class="pb-muted line-clamp-2 text-xs leading-5">{{ Str::limit(trim((string) ($item['short_text'] ?: $item['text'])), 110) }}</p>
            @endif
            @if ($show('show_price') && ($item['price'] ?? '') !== '' && $item['price'] !== '0')
                <div class="mt-auto flex items-center gap-2 text-sm">
                    @if ($finalPrice !== null)
                        <del class="pb-muted text-xs">{{ $price((string) $item['price']) }}</del>
                        <span class="font-extrabold text-rose-600 dark:text-rose-400">{{ $price((string) $finalPrice) }} تومان</span>
                    @else
                        <span class="font-extrabold text-slate-800 dark:text-slate-100">{{ $price((string) $item['price']) }} تومان</span>
                    @endif
                </div>
            @endif
            @if ($show('show_link') && ($item['title'] ?? '') !== '')
                <a href="{{ $url }}" class="pb-button pb-button-outline w-full !text-xs" title="{{ $item['title'] }}">{{ $setting('link_label', 'مشاهده') }}</a>
            @endif
        </article>
    @empty
        <p class="col-span-full rounded-lg border border-dashed border-slate-300 px-4 py-8 text-center text-xs text-slate-400 dark:border-slate-700">
            {{ $setting('empty_message', 'فعلاً موردی برای نمایش وجود ندارد.') }}
        </p>
    @endforelse
</div>
