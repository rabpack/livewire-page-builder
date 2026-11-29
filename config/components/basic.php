<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;

$headingFields = Fields::merge(
    [
        'title' => Fields::text('متن عنوان', 'عنوان بخش'),
        'subtitle' => Fields::text('زیرعنوان (اختیاری)', ''),
        'level' => Fields::select('سطح عنوان (سئو)', [
            'h1' => 'H1 — عنوان اصلی صفحه', 'h2' => 'H2 — بخش', 'h3' => 'H3 — زیربخش',
            'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6',
        ], 'h2'),
        'link' => Fields::text('لینک عنوان (اختیاری)', ''),
    ],
    ['styles' => Fields::styles()]
);

$textFields = Fields::merge(
    ['body' => Fields::textarea('متن', 'متن خود را اینجا بنویسید.')],
    ['styles' => Fields::styles()]
);

$richTextFields = Fields::merge(
    ['body' => Fields::editor('متن غنی', '<p>محتوای خود را با ابزارهای ویرایشگر بنویسید.</p>')],
    ['styles' => Fields::styles()]
);

$buttonFields = Fields::merge(
    [
        'label' => Fields::text('متن دکمه', 'اطلاعات بیشتر'),
        'link' => Fields::text('لینک دکمه', '/'),
        'target' => Fields::select('نحوه باز شدن لینک', ['_self' => 'همان صفحه', '_blank' => 'صفحه جدید'], '_self'),
    ],
    ['styles' => Fields::styles()]
);

$imageFields = Fields::merge(
    [
        'image' => Fields::files('تصویر', []),
        'alt' => Fields::text('متن جایگزین (سئو)', ''),
        'link' => Fields::text('لینک تصویر (اختیاری)', ''),
    ],
    ['styles' => Fields::styles()]
);

$iconFields = Fields::merge(
    [
        'icon_source' => Fields::iconSource(),
        'icon' => array_merge(Fields::icon('آیکون فونت آوسم', 'far fa-star'), [
            'visible_when' => ['key' => 'icon_source', 'value' => 'fontawesome'],
        ]),
        'icon_image' => array_merge(Fields::image('تصویر آیکون'), [
            'base_only' => true,
            'visible_when' => ['key' => 'icon_source', 'value' => 'image'],
        ]),
        'icon_alt' => array_merge(Fields::text('متن جایگزین تصویر (سئو)', ''), [
            'base_only' => true,
            'visible_when' => ['key' => 'icon_source', 'value' => 'image'],
        ]),
        'icon_svg' => array_merge(Fields::textarea('کد SVG', ''), [
            'base_only' => true,
            'visible_when' => ['key' => 'icon_source', 'value' => 'svg'],
        ]),
    ],
    ['styles' => Fields::styles()]
);

$spacerFields = ['styles' => Fields::styles()];

return [
    'heading' => ComponentBlueprint::make('عنوان', 'عمومی', 'far fa-heading', 'heading', $headingFields, [
        'variant' => 'heading',
        'description' => 'تیتر یک تا شش با ویرایش مستقیم روی صفحه.',
    ]),
    'text' => ComponentBlueprint::make('متن ساده', 'عمومی', 'far fa-align-right', 'text', $textFields, [
        'variant' => 'text',
        'description' => 'پاراگراف متنی که مستقیماً روی صفحه تایپ میشود.',
    ]),
    'rich-text' => ComponentBlueprint::make('متن غنی', 'عمومی', 'far fa-paragraph', 'rich-text', $richTextFields, [
        'variant' => 'rich-text',
        'description' => 'متن با تیتر، لیست، لینک و تصویر از ویرایشگر پیشرفته.',
    ]),
    'button' => ComponentBlueprint::make('دکمه', 'عمومی', 'far fa-mouse-pointer', 'button', $buttonFields, [
        'variant' => 'button',
        'description' => 'دکمه لینکدار با استایل کامل تیلویند.',
    ]),
    'image' => ComponentBlueprint::make('تصویر', 'رسانه', 'far fa-image', 'image', $imageFields, [
        'variant' => 'image',
        'description' => 'تصویر از مدارک سایت، با متن جایگزین و لینک اختیاری.',
    ]),
    'icon' => ComponentBlueprint::make('آیکون', 'رسانه', 'far fa-star', 'icon', $iconFields, [
        'variant' => 'icon',
        'description' => 'آیکون از فونت آوسم، تصویر مدارک سایت یا کد SVG؛ با اندازه و رنگ دلخواه.',
    ]),
    'divider' => ComponentBlueprint::make('جداکننده', 'ساختار', 'far fa-grip-lines', 'divider', $spacerFields, [
        'variant' => 'divider',
        'description' => 'خط جداکننده بین بخشهای صفحه.',
    ]),
    'spacer' => ComponentBlueprint::make('فاصله خالی', 'ساختار', 'far fa-arrows-alt-v', 'spacer', $spacerFields, [
        'variant' => 'spacer',
        'description' => 'فضای خالی بین بخشها؛ ارتفاع را در استایل تنظیم کنید.',
    ]),
];
