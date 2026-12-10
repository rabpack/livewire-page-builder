<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;

/**
 * Logo cloud — a grid of partner / client / certification logos, with an
 * optional heading above it.
 *
 * The owner's four standing rules apply in full: every colour ships as a
 * light/dark pair, nothing is hardcoded (columns, logo size, gap, grayscale,
 * opacity, padding are all controls), it holds up at 390px (the mobile column
 * count is its own control), and the element is generic for any project.
 *
 * Logos are page-builder uploads resolved through DynamicData like every
 * other repeater image, so the same picker and the same URL rules apply.
 *
 * Layout follows the counter element: content group, shape group, colours.
 */
$fields = [
    // ——— content ———
    'heading' => Fields::text('عنوان بالای لوگوها', '', 'content'),
    'logos' => Fields::repeater('لوگوها', [
        'image' => [
            'type' => 'upload',
            'kind' => \Elearnac\PageBuilder\Services\AssetStorage::KIND_IMAGE,
            'label' => 'تصویر لوگو',
            'default' => '',
        ],
        'name' => ['type' => 'text', 'label' => 'نام (متن جایگزین تصویر)', 'default' => ''],
        'url' => ['type' => 'text', 'label' => 'لینک (اختیاری)', 'default' => ''],
    ], [], 'content'),
    'link_new_tab' => Fields::switch('باز کردن لینک در پنجره جدید', true, 'content'),
    'empty_message' => Fields::text('پیام وقتی لوگویی اضافه نشده', 'هنوز لوگویی اضافه نکردهاید؛ از تنظیمات المان، لوگوها را بارگذاری کنید.', 'content'),

    // ——— shape & size ———
    'columns' => Fields::number('ستونهای دسکتاپ', 5, 'style', 1, 8),
    'columns_tablet' => Fields::number('ستونهای تبلت', 4, 'style', 1, 8),
    'columns_mobile' => Fields::number('ستونهای موبایل', 2, 'style', 1, 6),
    'logo_height' => Fields::number('ارتفاع لوگو (پیکسل)', 40, 'style', 8, 300),
    'gap' => Fields::number('فاصله بین لوگوها (پیکسل)', 24, 'style', 0, 200),
    'padding' => Fields::number('پدینگ دور المان (پیکسل)', 24, 'style', 0, 200),
    'grayscale' => Fields::switch('لوگوها در حالت خاکستری', true, 'style'),
    'opacity' => Fields::number('شفافیت لوگوها (درصد) — ۱۰۰ یعنی بدون شفافیت', 70, 'style', 10, 100),
    'hover_reveal' => Fields::switch('بازگشت رنگ هنگام هاور', true, 'style'),
    'align' => Fields::select('چیدمان عنوان', [
        'start' => 'به سمت راست', 'center' => 'وسط‌چین', 'end' => 'به سمت چپ',
    ], 'center', 'style'),

    // ——— colors (all light/dark pairs) ———
    'background' => Fields::color('پس‌زمینه المان', '', 'style'),
    'background_dark' => Fields::color('پس‌زمینه المان (تیره)', '', 'style'),
    'heading_color' => Fields::color('رنگ عنوان', '#334155', 'style'),
    'heading_color_dark' => Fields::color('رنگ عنوان (تیره)', '#e2e8f0', 'style'),
    'styles' => Fields::styles(),
];

return [
    'logo-cloud' => ComponentBlueprint::make('لوگو اعتماد', 'عمومی', 'fas fa-handshake', 'logo-cloud', $fields, [
        'description' => 'ردیفی از لوگوهای همکاران، مشتریان یا گواهینامه‌ها با عنوان اختیاری؛ تعداد ستون، اندازه، خاکستری بودن و همهٔ رنگها در دسترس شماست.',
    ]),
];
