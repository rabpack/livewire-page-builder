@php
    use Illuminate\Support\Str;
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    $classes = $catalog->classes($settings);
    $show = fn (string $key): bool => (bool) $setting($key, false);
    $columns = max(1, (int) $setting('columns', 3));
    $items = $items instanceof \Illuminate\Support\Collection ? $items : collect($items);
    $price = static fn (string $value): string => is_numeric($value) ? number_format((float) $value) : $value;
@endphp
<div class="pb-grid {{ $classes }}" style="{{ $gridVariables }};gap:var(--pb-gap,1rem)">
    @forelse ($items as $item)
        @php($url = (string) ($item['url'] ?? '#'))
        <article class="pb-card flex h-full flex-col gap-2 overflow-hidden">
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
                @php($discount = ($item['discount'] ?? '') !== '' && $item['discount'] !== '0' ? $price((string) $item['discount']) : '')
                <div class="mt-auto flex items-center gap-2 text-sm">
                    @if ($discount !== '')
                        <del class="pb-muted text-xs">{{ $price((string) $item['price']) }}</del>
                        <span class="font-extrabold text-rose-600 dark:text-rose-400">{{ $discount }} تومان</span>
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
