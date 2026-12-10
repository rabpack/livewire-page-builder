<?php

use Elearnac\PageBuilder\Livewire\Components\SpecialSliderBlock;
use Elearnac\PageBuilder\Services\SliderPromo;

// The "special slider" IS the dynamic slider plus a time-boxed discount, so the
// whole dynamic definition is inherited and only the promo/banner fields are
// new. Every position is offered as one shared list so the banner and the two
// countdowns can be dropped anywhere without a line of code.
$slider = require __DIR__.'/dynamic-slider.php';
$definition = $slider['dynamic-slider'];

$fields = $definition['fields'];
$styles = ['styles' => $fields['styles']];
unset($fields['styles']);

$select = static fn (string $label, array $options, mixed $default, string $section = 'content'): array => [
    'type' => 'select', 'label' => $label, 'options' => $options, 'default' => $default, 'section' => $section, 'base_only' => true,
];

$switch = static fn (string $label, bool $default, string $section = 'content'): array => [
    'type' => 'switch', 'label' => $label, 'default' => $default, 'section' => $section, 'base_only' => true,
];

$color = static fn (string $label, string $default): array => [
    'type' => 'color', 'label' => $label, 'default' => $default, 'section' => 'style', 'base_only' => true,
];

$number = static fn (string $label, int $default, int $min, int $max, string $section = 'style'): array => [
    'type' => 'number', 'label' => $label, 'default' => $default, 'min' => $min, 'max' => $max, 'section' => $section, 'base_only' => true,
];

$hiddenBeforeBanner = ['key' => 'banner_enabled', 'value' => true, 'default' => true];

return [
    'special-slider' => [
        'group' => $definition['group'],
        'label' => 'اسلایدر ویژه',
        'icon' => 'fas fa-bolt',
        'class' => SpecialSliderBlock::class,
        'view' => 'special-slider',
        'description' => 'اسلایدر پیشرفته با تخفیف زمان‌دار: درصد، شروع و پایان را با تقویم شمسی و ساعت وارد کنید. تا شروع، کارتها محو و بدون تخفیف نمایش داده میشوند و شمارش معکوس وسط اسلایدر میایستد؛ پس از شروع، بلار برداشته میشود، قیمتها کم میشوند و شمارش معکوس تا پایان به جای دلخواه شما منتقل میشود.',
        'fields' => array_merge($fields, [
            // ── discount time & percent ──────────────────────────────────────────
            'discount_percent' => ['type' => 'number', 'label' => 'درصد تخفیف', 'default' => 0, 'min' => 0, 'max' => 100, 'section' => 'content', 'base_only' => true],
            'discount_starts_at' => ['type' => 'jalali', 'label' => 'شروع تخفیف (تاریخ و ساعت شمسی)', 'default' => '', 'section' => 'content', 'base_only' => true],
            'discount_ends_at' => ['type' => 'jalali', 'label' => 'پایان تخفیف (تاریخ و ساعت شمسی)', 'default' => '', 'section' => 'content', 'base_only' => true],
            'blur_cards' => $number('شدت محو کارتها تا شروع تخفیف (پیکسل)', 12, 0, 30, 'content'),

            // ── countdown ────────────────────────────────────────────────
            'show_countdown' => $switch('نمایش شمارش معکوس', true),
            'start_countdown_position' => $select('جای شمارش معکوس «تا شروع»', SliderPromo::POSITIONS, 'overlay-center'),
            'countdown_position' => $select('جای شمارش معکوس «تا پایان»', SliderPromo::POSITIONS, 'overlay-bottom'),
            'countdown_offset' => $number('فاصله شمارش معکوس از لبه اسلایدر (پیکسل)', 12, 0, 200, 'content'),
            'countdown_style' => $select('شکل شمارش معکوس', [
                'boxes' => 'جعبه‌های جداگانه',
                'inline' => 'یک ردیف فشرده',
                'big' => 'اعداد درشت',
            ], 'boxes', 'style'),

            // ── discount banner: content ───────────────────────────────────────────
            'banner_enabled' => $switch('نمایش بنر تخفیف', true),
            'banner_position' => $select('جای بنر تخفیف', SliderPromo::POSITIONS, 'flow-top'),
            'banner_show_title' => $switch('نمایش عنوان بنر', true),
            'banner_title' => ['type' => 'text', 'label' => 'عنوان بنر', 'default' => 'پیشنهاد ویژه', 'section' => 'content', 'base_only' => true],
            'banner_text' => ['type' => 'textarea', 'label' => 'متن توضیحی بنر', 'default' => '', 'section' => 'content', 'base_only' => true],
            'banner_badge' => ['type' => 'text', 'label' => 'برچسب (خالی = خودکار مثل «۵۰٪ تخفیف»)', 'default' => '', 'section' => 'content', 'base_only' => true],
            'banner_icon' => ['type' => 'icon', 'label' => 'آیکون بنر', 'default' => 'fas fa-bolt', 'section' => 'content', 'base_only' => true],
            'banner_show_image' => $switch('نمایش تصویر بنر', false),
            'banner_image' => ['type' => 'files', 'label' => 'تصویر بنر', 'default' => [], 'multiple' => false, 'section' => 'content', 'base_only' => true, 'visible_when' => ['key' => 'banner_show_image', 'value' => true, 'default' => true]],
            'banner_image_mode' => $select('حالت تصویر بنر', ['bg' => 'پس‌زمینه کل بنر', 'side' => 'کنار متن'], 'side', 'content'),
            'banner_link' => ['type' => 'link', 'label' => 'لینک بنر (اختیاری)', 'default' => '', 'section' => 'content', 'base_only' => true],
            'banner_slides' => [
                'type' => 'repeater', 'label' => 'اسلایدهای بنر (اختیاری)', 'default' => [], 'section' => 'content', 'base_only' => true,
                'item_label' => 'اسلاید', 'add_label' => 'اسلاید', 'visible_when' => ['key' => 'banner_enabled', 'value' => true, 'default' => true],
                'subfields' => [
                    'title' => ['type' => 'text', 'label' => 'عنوان', 'default' => ''],
                    'text' => ['type' => 'textarea', 'label' => 'متن', 'default' => ''],
                    'badge' => ['type' => 'text', 'label' => 'برچسب', 'default' => ''],
                    'image' => ['type' => 'upload', 'label' => 'تصویر', 'default' => '', 'kind' => 'image'],
                    'url' => ['type' => 'text', 'label' => 'لینک', 'default' => ''],
                ],
            ],

            // ── discount banner: style ──────────────────────────────────────────
            'banner_bg' => $color('رنگ پس‌زمینه بنر', '#18181b'),
            'banner_bg2' => $color('رنگ دوم بنر (گرادیان — خالی = تک‌رنگ)', ''),
            'banner_text_color' => $color('رنگ متن بنر', '#ffffff'),
            'banner_accent_color' => $color('رنگ تأکید بنر (برچسب و ثانیه)', '#fde047'),
            'banner_radius' => $number('گردی گوشه بنر (پیکسل)', 16, 0, 60),
            'banner_padding' => $number('فاصله داخلی بنر (پیکسل)', 16, 0, 80),
            'banner_font_size' => $number('اندازه فونت بنر (پیکسل)', 15, 10, 40),
            'banner_width' => $number('عرض بنر (۰ = خودکار)', 0, 0, 2000),
            'banner_height' => $number('ارتفاع بنر (۰ = خودکار)', 0, 0, 1000),
            'banner_offset' => $number('فاصله بنر از لبه اسلایدر (پیکسل)', 12, 0, 200),

            // ── countdown: style ────────────────────────────────────────
            'countdown_bg' => $color('پس‌زمینه شمارش معکوس (خالی = شیشه‌ای)', ''),
            'countdown_text_color' => $color('رنگ عدد شمارش معکوس', '#ffffff'),
            'countdown_accent_color' => $color('رنگ ثانیه و برچسبها', '#fde047'),
            'countdown_radius' => $number('گردی گوشه شمارش معکوس (پیکسل)', 14, 0, 60),
            'countdown_size' => $number('اندازه عدد شمارش معکوس (۰ = خودکار)', 0, 0, 90),
        ], $styles),
    ],
];
