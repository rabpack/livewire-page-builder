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
