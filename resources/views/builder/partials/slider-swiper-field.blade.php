@php
    $groups = \Elearnac\PageBuilder\Support\SwiperOptions::schema();
    $defaults = \Elearnac\PageBuilder\Support\SwiperOptions::defaults();
@endphp
<div class="space-y-2" data-testid="slider-swiper-settings">
    <p class="rounded-lg bg-brand-50 p-2 text-[10px] leading-5 text-brand-800 dark:bg-brand-500/10 dark:text-brand-200">
        همه تنظیمات بدون کدنویسی روی همان اسلایدر اعمال می‌شوند. تعداد موبایل، تبلت و دسکتاپ را جدا انتخاب کنید.
    </p>
    @foreach ($groups as $groupKey => $group)
        <details class="rounded-lg border border-slate-200 dark:border-slate-700"
                 @if ($groupKey === 'general') open @endif
                 x-data="{ open: @js($groupKey === 'general') }"
                 x-bind:open="open"
                 x-on:toggle="open = $el.open"
                 data-swiper-group="{{ $groupKey }}">
            <summary class="cursor-pointer px-2.5 py-2 text-[11px] font-extrabold text-slate-700 dark:text-slate-200">{{ $group['label'] }}</summary>
            <div class="grid grid-cols-2 gap-2 border-t border-slate-100 p-2 dark:border-slate-700">
                @foreach ($group['fields'] as $option)
                    @include('page-builder::builder.partials.slider-option-field', [
                        'option' => $option,
                        'optionPath' => $fieldPath.'.'.$option['path'],
                    ])
                @endforeach
            </div>
        </details>
    @endforeach
    <p class="rounded-lg bg-slate-50 p-2 text-[10px] leading-5 text-slate-500 dark:bg-slate-900 dark:text-slate-400">
        برای جلوگیری از پرش اسلاید، «دسته کارت + چرخش مکرر» و «اسلاید مرکزی + چرخش مکرر» همزمان فعال نمی‌شوند. چرخش مکرر فقط با تعداد کافی اسلاید اعمال می‌شود.
    </p>
</div>
