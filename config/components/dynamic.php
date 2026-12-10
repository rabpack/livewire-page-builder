<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;

$cardsFields = Fields::merge(
    [
        'source' => Fields::source('course'),
        'limit' => Fields::number('تعداد موارد', 8, 'content', 1, 100),
        'category' => Fields::model('فقط یک دسته بندی'),
        'order' => Fields::select('ترتیب نمایش', ['latest' => 'جدیدترین', 'oldest' => 'قدیمیترین', 'title' => 'بر اساس عنوان'], 'latest', 'content'),
        'show_image' => Fields::switch('نمایش تصویر', true),
        'show_title' => Fields::switch('نمایش عنوان', true),
        'show_text' => Fields::switch('نمایش توضیح کوتاه', true),
        'show_price' => Fields::switch('نمایش قیمت', true),
        'show_meta' => Fields::switch('نمایش اطلاعات جانبی (استاد/تاریخ)', true),
        'show_link' => Fields::switch('نمایش دکمه مشاهده', true),
        'link_label' => Fields::text('متن دکمه مشاهده', 'مشاهده'),
        'empty_message' => Fields::text('پیام وقتی چیزی برای نمایش نیست', 'فعلاً موردی برای نمایش وجود ندارد.'),

        // ── discount badge on the card ─────────────────────────────────────────
        'badge_show' => Fields::switch('نمایش برچسب تخفیف روی کارت', true),
        'badge_mode' => Fields::select('محتوای برچسب', [
            'percent' => 'درصد تخفیف',
            'amount' => 'مبلغ تخفیف',
            'text' => 'متن دلخواه',
        ], 'percent', 'content'),
        'badge_text' => array_merge(
            Fields::text('متن برچسب', 'فقط امروز', 'content'),
            ['visible_when' => ['key' => 'badge_mode', 'value' => 'text']]
        ),
        'badge_currency' => array_merge(
            Fields::text('واحد پول برچسب', 'تومان', 'content'),
            ['visible_when' => ['key' => 'badge_mode', 'value' => 'amount']]
        ),
        'badge_position' => Fields::select('جایگاه برچسب', [
            'tr' => 'بالا سمت راست',
            'tl' => 'بالا سمت چپ',
            'br' => 'پایین سمت راست',
            'bl' => 'پایین سمت چپ',
        ], 'tr', 'style'),
        'badge_bg' => Fields::color('پس‌زمینه برچسب', '#e11d48', 'style'),
        'badge_bg_dark' => Fields::color('پس‌زمینه برچسب (تیره)', '#fb7185', 'style'),
        'badge_fg' => Fields::color('متن برچسب', '#ffffff', 'style'),
        'badge_fg_dark' => Fields::color('متن برچسب (تیره)', '#4c0519', 'style'),
        'badge_radius' => Fields::number('گردی گوشه برچسب (پیکسل)', 999, 'style', 0, 999),
        'badge_font_size' => Fields::number('اندازه فونت برچسب (پیکسل)', 11, 'style', 8, 24),
        'badge_offset' => Fields::number('فاصله برچسب از لبه کارت (پیکسل)', 10, 'style', 0, 60),
        'badge_shadow' => Fields::switch('سایه برچسب', true, 'style'),
    ],
    [
        'columns' => Fields::number('ستونهای دسکتاپ', 3, 'style', 1, 6),
        'columns_tablet' => Fields::number('ستونهای تبلت', 2, 'style', 1, 6),
        'columns_mobile' => Fields::number('ستونهای موبایل', 1, 'style', 1, 4),
        'styles' => Fields::styles(),
    ]
);

return [
    'cards' => ComponentBlueprint::make('کارتهای داینامیک', 'دادهها', 'far fa-th-large', 'cards', $cardsFields, [
        'variant' => 'cards',
        'description' => 'شبکه کارتهای زنده از دورهها، مقالهها، نظرات و هر منبع دیگر سایت — بدون یک خط کد.',
    ]),
];
