<?php

use Elearnac\PageBuilder\Livewire\Components\DynamicSliderBlock;
use Elearnac\PageBuilder\Support\SliderCardPresets;
use Elearnac\PageBuilder\Support\SwiperOptions;

$select = static fn (string $label, array $options, mixed $default, string $section = 'content'): array => [
    'type' => 'select', 'label' => $label, 'options' => $options, 'default' => $default, 'section' => $section, 'base_only' => true,
];

return [
    'dynamic-slider' => [
        'group' => 'دادهها',
        'label' => 'اسلایدر پیشرفته داینامیک',
        'icon' => 'far fa-images',
        'class' => DynamicSliderBlock::class,
        'view' => 'dynamic-slider',
        'description' => 'اسلایدر محصول، دوره، تصویر یا محتوای دلخواه با طراحی کارت و اتصال کاملاً بصری به فیلدهای سایت.',
        'fields' => [
            'heading' => ['type' => 'text', 'label' => 'عنوان اسلایدر (اختیاری)', 'default' => '', 'section' => 'content', 'base_only' => true],
            'heading_level' => $select('تگ عنوان', ['h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'p' => 'متن ساده'], 'h2'),
            'source' => $select('منبع داده', [], 'course'),
            'link_navigation' => $select('نحوه باز شدن لینکهای داخلی', [
                'reload' => 'با رفرش کامل صفحه',
                'spa' => 'بدون رفرش (SPA با Livewire)',
            ], 'reload'),
            'limit' => ['type' => 'number', 'label' => 'تعداد اسلایدها', 'default' => 8, 'min' => 1, 'max' => 100, 'section' => 'content', 'base_only' => true],
            'category_id' => ['type' => 'model', 'label' => 'دستهبندی', 'default' => '', 'section' => 'content', 'base_only' => true],
            'order' => $select('ترتیب', ['latest' => 'جدیدترین', 'oldest' => 'قدیمیترین', 'title' => 'عنوان'], 'latest'),
            'featured_only' => ['type' => 'switch', 'label' => 'فقط موارد ویژه', 'default' => false, 'section' => 'content', 'base_only' => true],
            'images' => ['type' => 'files', 'label' => 'تصاویر اسلایدر', 'default' => [], 'multiple' => true, 'section' => 'content', 'base_only' => true, 'visible_when' => ['key' => 'source', 'value' => 'images']],
            'items' => [
                'type' => 'slider_items', 'label' => 'اسلایدهای دستی', 'default' => [], 'section' => 'content', 'base_only' => true,
                'visible_when' => ['key' => 'source', 'value' => 'manual'],
                'subfields' => ['title' => 'text', 'text' => 'textarea', 'url' => 'text', 'price' => 'number', 'discount' => 'number'],
            ],
            'card' => ['type' => 'slider_card', 'label' => 'قالب کارت', 'default' => SliderCardPresets::make('course'), 'section' => 'content', 'base_only' => true],
            'pricing' => ['type' => 'slider_pricing', 'label' => 'محاسبه قیمت', 'default' => [
                'price_field' => 'price', 'discount_field' => 'discount', 'discount_type' => 'amount',
                'price_representation' => 'base', 'currency' => 'تومان', 'free_label' => 'رایگان', 'decimals' => 0,
            ], 'section' => 'content', 'base_only' => true],

            // ── discount badge on the card ─────────────────────────────────────────
            'badge_show' => ['type' => 'switch', 'label' => 'نمایش برچسب تخفیف روی کارت', 'default' => true, 'section' => 'content', 'base_only' => true],
            'badge_mode' => $select('محتوای برچسب', ['percent' => 'درصد تخفیف', 'amount' => 'مبلغ تخفیف', 'text' => 'متن دلخواه'], 'percent'),
            'badge_text' => ['type' => 'text', 'label' => 'متن برچسب', 'default' => 'فقط امروز', 'section' => 'content', 'base_only' => true, 'visible_when' => ['key' => 'badge_mode', 'value' => 'text']],
            'badge_position' => $select('جایگاه برچسب', [
                'tr' => 'بالا سمت راست', 'tl' => 'بالا سمت چپ', 'br' => 'پایین سمت راست', 'bl' => 'پایین سمت چپ',
            ], 'tr', 'style'),
            'badge_bg' => ['type' => 'color', 'label' => 'پس‌زمینه برچسب', 'default' => '#e11d48', 'section' => 'style', 'base_only' => true],
            'badge_bg_dark' => ['type' => 'color', 'label' => 'پس‌زمینه برچسب (تیره)', 'default' => '#fb7185', 'section' => 'style', 'base_only' => true],
            'badge_fg' => ['type' => 'color', 'label' => 'متن برچسب', 'default' => '#ffffff', 'section' => 'style', 'base_only' => true],
            'badge_fg_dark' => ['type' => 'color', 'label' => 'متن برچسب (تیره)', 'default' => '#4c0519', 'section' => 'style', 'base_only' => true],
            'badge_radius' => ['type' => 'number', 'label' => 'گردی گوشه برچسب (پیکسل)', 'default' => 999, 'min' => 0, 'max' => 999, 'section' => 'style', 'base_only' => true],
            'badge_font_size' => ['type' => 'number', 'label' => 'اندازه فونت برچسب (پیکسل)', 'default' => 11, 'min' => 8, 'max' => 24, 'section' => 'style', 'base_only' => true],
            'badge_offset' => ['type' => 'number', 'label' => 'فاصله برچسب از لبه کارت (پیکسل)', 'default' => 10, 'min' => 0, 'max' => 60, 'section' => 'style', 'base_only' => true],
            'badge_shadow' => ['type' => 'switch', 'label' => 'سایه برچسب', 'default' => true, 'section' => 'style', 'base_only' => true],
            'swiper' => ['type' => 'swiper', 'label' => 'تنظیمات اسلایدر', 'default' => SwiperOptions::defaults(), 'section' => 'advanced', 'base_only' => true],
            'appearance' => ['type' => 'slider_appearance', 'label' => 'ظاهر کنترلها', 'default' => [
                'height' => '', 'heading_gap' => 16, 'heading_align' => 'start',
                'arrow_size' => 40, 'arrow_icon_size' => 16, 'arrow_radius' => 50, 'arrow_border_width' => 1,
                'arrow_background' => '#ffffff', 'arrow_color' => '#0f172a', 'arrow_border' => '#e2e8f0',
                'arrow_hover_background' => '#f0fdfa', 'arrow_hover_color' => '#0f766e', 'arrow_hover_border' => '#18b7a5',
                'arrow_position' => 'inside', 'arrow_offset' => 12, 'arrow_vertical' => 50, 'arrow_gap' => 8,
                'arrow_align' => 'center', 'arrows_mobile' => false, 'show_prev' => true, 'show_next' => true,
                'prev_icon' => 'fas fa-chevron-right', 'next_icon' => 'fas fa-chevron-left',
                'prev_icon_rtl' => 'fas fa-chevron-left', 'next_icon_rtl' => 'fas fa-chevron-right',
                // Each arrow gets its own id, unit and coordinates so it can sit anywhere
                // (even outside the slider frame) on the page.
                'prev_id' => '', 'next_id' => '',
                // The id of an outside element (an icon, say) whose click drives this arrow.
                'prev_target' => '', 'next_target' => '',
                'prev_unit' => '%', 'next_unit' => '%',
                'prev_x' => 90, 'prev_y' => 50, 'next_x' => 10, 'next_y' => 50,
                'prev_size' => '', 'next_size' => '',
                'prev_icon_size' => '', 'next_icon_size' => '',
                'prev_radius' => '', 'next_radius' => '',
                'prev_background' => '', 'next_background' => '',
                'prev_color' => '', 'next_color' => '',
                'prev_border' => '', 'next_border' => '',
                'bullet_size' => 8, 'bullet_active_width' => 22, 'bullet_gap' => 6,
                'bullet_color' => '#cbd5e1', 'bullet_active_color' => '#18b7a5',
                'pagination_position' => 'below', 'pagination_gap' => 14,
            ], 'section' => 'style', 'base_only' => true],
            'slider_key' => ['type' => 'text', 'label' => 'شناسه اختصاصی اسلایدر (برای اتصال فلش‌های دلخواه)', 'default' => '', 'section' => 'advanced', 'base_only' => true],
            'empty_message' => ['type' => 'text', 'label' => 'پیام خالی', 'default' => 'فعلاً موردی برای نمایش وجود ندارد.', 'section' => 'content', 'base_only' => true],
            'styles' => ['type' => 'styles', 'label' => 'استایل کل اسلایدر', 'default' => [], 'section' => 'style'],
        ],
    ],
];
