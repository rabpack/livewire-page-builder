@php
    $number = static fn (string $path, string $label, int $min, int $max, int $step = 1, array $extra = []): array => [
        'path' => $path, 'label' => $label, 'type' => 'number', 'min' => $min, 'max' => $max, 'step' => $step,
    ] + $extra;
    $color = static fn (string $path, string $label, ?string $fallback = null): array => [
        'path' => $path, 'label' => $label, 'type' => 'color', 'inherit' => $fallback !== null,
    ] + ($fallback !== null ? ['fallback' => $fallback] : []);
    $switch = static fn (string $path, string $label): array => ['path' => $path, 'label' => $label, 'type' => 'switch'];
    $select = static fn (string $path, string $label, array $options, bool $freeOnly = false): array => [
        'path' => $path, 'label' => $label, 'type' => 'select', 'options' => $options,
    ] + ($freeOnly ? ['free_only' => true] : []);
    $icon = static fn (string $path, string $label): array => ['path' => $path, 'label' => $label, 'type' => 'icon'];
    $identifier = static fn (string $path, string $label): array => ['path' => $path, 'label' => $label, 'type' => 'text', 'wide' => true];

    $arrowControls = static function (string $direction, string $label) use ($number, $color, $switch, $icon, $identifier, $select): array {
        return [
            $switch('show_'.$direction, 'نمایش '.$label),
            $icon($direction.'_icon', 'آیکون '.$label),
            $identifier($direction.'_id', 'شناسه اختصاصی (id) — با همین شناسه به اسلایدر وصل است'),
            $identifier($direction.'_target', 'شناسه المان متصل (مثلاً آیکون) — کلیک روی آن، این فلش را می‌زند'),
            $select($direction.'_unit', 'واحد موقعیت '.$label, ['%' => 'درصد از کادر اسلایدر', 'px' => 'پیکسل از گوشه بالای اسلایدر'], true),
            $number($direction.'_x', 'موقعیت افقی از لبه چپ (منفی = بیرون کادر)', -2000, 2000, 1, ['free_only' => true]),
            $number($direction.'_y', 'موقعیت عمودی از لبه بالا (منفی = بیرون کادر)', -2000, 2000, 1, ['free_only' => true]),
            $number($direction.'_size', 'اندازه خود فلش', 0, 200, 1, ['inherit' => true, 'fallback' => 'arrow_size']),
            $number($direction.'_icon_size', 'اندازه آیکون', 0, 80, 1, ['inherit' => true, 'fallback' => 'arrow_icon_size']),
            $number($direction.'_radius', 'گردی گوشه (درصد)', 0, 50, 1, ['inherit' => true, 'fallback' => 'arrow_radius']),
            $color($direction.'_background', 'پس‌زمینه مستقل', 'arrow_background'),
            $color($direction.'_color', 'رنگ آیکون مستقل', 'arrow_color'),
            $color($direction.'_border', 'رنگ حاشیه مستقل', 'arrow_border'),
        ];
    };

    $arrowPosition = (string) data_get($fieldValue, 'arrow_position', 'inside');

    $groups = [
        'layout' => ['label' => 'چیدمان کنترلها', 'options' => [
            $number('height', 'ارتفاع اسلایدر (خالی یعنی خودکار)', 0, 1200, 10),
            $number('heading_gap', 'فاصله عنوان از اسلایدر', 0, 80),
            $select('heading_align', 'تراز عنوان', ['start' => 'شروع', 'center' => 'وسط', 'end' => 'انتها']),
            $select('arrow_position', 'جای فلش‌ها', ['inside' => 'روی اسلایدر', 'header' => 'کنار عنوان', 'below' => 'زیر اسلایدر', 'free' => 'موقعیت کاملاً آزاد (هر نقطه)']),
            $select('arrow_align', 'تراز فلش‌ها در حالت زیر اسلایدر', ['start' => 'شروع', 'center' => 'وسط', 'end' => 'انتها', 'between' => 'دو سمت با فاصله']),
            $number('arrow_gap', 'فاصله بین دو فلش', 0, 60),
            $select('pagination_position', 'جای صفحه‌بندی', ['below' => 'زیر اسلایدر', 'inside' => 'پایین داخل اسلایدر', 'top' => 'بالای داخل اسلایدر']),
            $number('pagination_gap', 'فاصله کنترلها از اسلایدر', 0, 80),
            $switch('arrows_mobile', 'نمایش فلش‌ها در موبایل'),
        ]],
        'arrow_prev' => ['label' => 'فلش قبلی — کنترل کامل', 'options' => $arrowControls('prev', 'فلش قبلی')],
        'arrow_next' => ['label' => 'فلش بعدی — کنترل کامل', 'options' => $arrowControls('next', 'فلش بعدی')],
        'arrow_style' => ['label' => 'ظاهر مشترک هر دو فلش', 'options' => [
            $number('arrow_size', 'اندازه فلش', 24, 96),
            $number('arrow_icon_size', 'اندازه آیکون فلش', 10, 48),
            $number('arrow_radius', 'گردی گوشه فلش (درصد)', 0, 50),
            $number('arrow_border_width', 'ضخامت حاشیه فلش', 0, 10),
            $color('arrow_background', 'پس‌زمینه فلش'),
            $color('arrow_color', 'رنگ آیکون فلش'),
            $color('arrow_border', 'رنگ حاشیه فلش'),
            $color('arrow_hover_background', 'پس‌زمینه هنگام هاور'),
            $color('arrow_hover_color', 'رنگ آیکون هنگام هاور'),
            $color('arrow_hover_border', 'رنگ حاشیه هنگام هاور'),
        ]],
        'inside_position' => ['label' => 'موقعیت در حالت روی اسلایدر', 'options' => [
            $number('arrow_vertical', 'موقعیت عمودی (درصد)', 0, 100),
            $number('arrow_offset', 'فاصله افقی از لبه‌ها (پیکسل)', 0, 200),
        ]],
        'pagination' => ['label' => 'ظاهر نقطه‌ها و نوار', 'options' => [
            $number('bullet_size', 'اندازه نقطه', 4, 30),
            $number('bullet_active_width', 'عرض نقطه فعال', 4, 80),
            $number('bullet_gap', 'فاصله نقطه‌ها', 0, 30),
            $color('bullet_color', 'رنگ نقطه‌ها و نوار'),
            $color('bullet_active_color', 'رنگ حالت فعال'),
        ]],
    ];
    // Both slider types carry the identical appearance field; read the
    // defaults from the selected element so a future variant stays correct.
    $sliderType = (string) data_get($document, $selected.'.type', 'dynamic-slider');
    $defaults = (array) config('page-builder.components.'.$sliderType.'.fields.appearance.default', [])
        ?: (array) config('page-builder.components.dynamic-slider.fields.appearance.default', []);
@endphp
<div class="space-y-2" data-testid="slider-appearance-settings">
    <div class="space-y-1 rounded-lg bg-brand-50 p-2 text-[10px] leading-5 text-brand-800 dark:bg-brand-500/10 dark:text-brand-200">
        <p>محل فلش‌ها و صفحه‌بندی، آیکون، رنگ و اندازه آنها را مستقیم و بدون CSS انتخاب کنید.</p>
        <p>در «موقعیت کاملاً آزاد» هر فلش شناسه، واحد و مختصات مستقل دارد؛ عدد منفی یا بیشتر از ۱۰۰ آن را بیرون از کادر اسلایدر می‌برد، پس هر نقطه‌ای از صفحه — حتی گوشه صفحه — قابل انتخاب است. مختصات به مرکز فلش اشاره دارد.</p>
        <p>برای اتصال یک المان بیرونی (مثلاً آیکون): اول «شناسه HTML» را در خود المان ثبت کنید، بعد همان شناسه را در «شناسه المان متصل» همین فلش وارد کنید تا با کلیک روی آن، اسلایدر جابه‌جا شود.</p>
        <p>هر آیکون یا دکمه‌ای در هر جای صفحه با <code dir="ltr" class="font-mono">data-pb-slider-arrow="شناسه اسلایدر"</code> و <code dir="ltr" class="font-mono">data-pb-arrow-dir="prev|next"</code> همین اسلایدر را کنترل می‌کند.</p>
    </div>
    @foreach ($groups as $groupKey => $group)
        <details class="rounded-lg border border-slate-200 dark:border-slate-700"
                 @if ($groupKey === 'layout') open @endif
                 x-data="{ open: @js($groupKey === 'layout') }"
                 x-bind:open="open"
                 x-on:toggle="open = $el.open"
                 data-appearance-group="{{ $groupKey }}">
            <summary class="cursor-pointer px-2.5 py-2 text-[11px] font-extrabold text-slate-700 dark:text-slate-200">{{ $group['label'] }}</summary>
            <div class="grid grid-cols-2 gap-2 border-t border-slate-100 p-2 dark:border-slate-700">
                @foreach ($group['options'] as $option)
                    @continue(($option['free_only'] ?? false) && $arrowPosition !== 'free')
                    @include('page-builder::builder.partials.slider-option-field', [
                        'option' => $option,
                        'optionPath' => $fieldPath.'.'.$option['path'],
                    ])
                @endforeach
            </div>
        </details>
    @endforeach
</div>
