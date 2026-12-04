<?php

use Elearnac\PageBuilder\Support\AlertVariant;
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

$videoPlayerFields = Fields::merge(
    [
        'video' => array_merge(
            [
                'type' => 'upload',
                'kind' => \Elearnac\PageBuilder\Services\AssetStorage::KIND_VIDEO,
                'label' => 'فایل ویدیو',
                'default' => '',
                'section' => 'content',
            ],
            ['base_only' => true]
        ),
        'video_url' => array_merge(
            Fields::text('یا آدرس مستقیم ویدیو (URL)', '', 'content'),
            ['base_only' => true]
        ),
        // Plain (non-HLS) uploads have no adaptive levels, so the same video
        // in several files is what gives them a real quality menu.
        'quality_variants' => array_merge(
            Fields::repeater('کیفیت‌های ویدیو (اختیاری)', [
                'label' => ['type' => 'text', 'label' => 'عنوان کیفیت (مثلاً ۷۲۰p)', 'default' => ''],
                'video' => [
                    'type' => 'upload',
                    'kind' => \Elearnac\PageBuilder\Services\AssetStorage::KIND_VIDEO,
                    'label' => 'فایل ویدیوی این کیفیت',
                    'default' => '',
                ],
                'video_url' => ['type' => 'text', 'label' => 'یا آدرس مستقیم (URL)', 'default' => ''],
            ], [], 'content'),
            [
                'base_only' => true,
                'add_label' => 'کیفیت',
                'item_label' => 'کیفیت',
            ]
        ),
        'poster' => array_merge(
            [
                'type' => 'upload',
                'kind' => \Elearnac\PageBuilder\Services\AssetStorage::KIND_IMAGE,
                'label' => 'تصویر کاور (پوستر)',
                'default' => '',
                'section' => 'content',
            ],
            ['base_only' => true]
        ),
        'title' => Fields::text('عنوان ویدیو (اختیاری)', '', 'content'),
        'watermark' => array_merge(Fields::text('متن واترمارک متحرک (اختیاری)', '', 'content'), ['base_only' => true]),
        'show_controls' => array_merge(Fields::switch('کنترلرهای پخش سفارشی', true, 'content'), ['base_only' => true]),
        'settings_menu' => array_merge(
            Fields::switch('منوی تنظیمات (چرخ‌دنده‌ای)', true, 'content'),
            ['base_only' => true, 'visible_when' => ['key' => 'show_controls', 'value' => true, 'default' => true]]
        ),
        'skip_buttons' => array_merge(
            Fields::switch('دکمه‌های پرش ۱۰ ثانیه‌ای', true, 'content'),
            ['base_only' => true, 'visible_when' => ['key' => 'show_controls', 'value' => true, 'default' => true]]
        ),
        'pip' => array_merge(
            Fields::switch('دکمه تصویر در تصویر (PiP)', true, 'content'),
            ['base_only' => true, 'visible_when' => ['key' => 'show_controls', 'value' => true, 'default' => true]]
        ),
        'theater' => array_merge(
            Fields::switch('دکمه حالت سینمایی', true, 'content'),
            ['base_only' => true, 'visible_when' => ['key' => 'show_controls', 'value' => true, 'default' => true]]
        ),
        'subtitle' => array_merge(
            [
                'type' => 'upload',
                'kind' => \Elearnac\PageBuilder\Services\AssetStorage::KIND_SUBTITLE,
                'label' => 'فایل زیرنویس (VTT)',
                'default' => '',
                'section' => 'content',
            ],
            ['base_only' => true]
        ),
        'subtitle_label' => array_merge(Fields::text('عنوان زیرنویس', 'زیرنویس فارسی', 'content'), ['base_only' => true]),
        'subtitle_default' => array_merge(
            Fields::switch('نمایش زیرنویس به‌صورت پیش‌فرض', false, 'content'),
            ['base_only' => true]
        ),
        'autoplay' => array_merge(Fields::switch('پخش خودکار', false, 'content'), ['base_only' => true]),
        'muted' => array_merge(Fields::switch('بیصدا', false, 'content'), ['base_only' => true]),
        // Repeat lives inside the settings gear (no standalone button), so the
        // sidebar picks the mode: off / loop this video.
        'repeat' => array_merge(
            Fields::select('تکرار پخش', ['off' => 'خاموش', 'one' => 'تکرار این ویدیو'], 'off', 'content'),
            ['base_only' => true]
        ),
        // YouTube-style ads: pre-rolls (start = 0) play before the video, any
        // later start plays mid-roll; skip_after = 0 means unskippable.
        'ads' => array_merge(
            Fields::repeater('تبلیغات ویدیویی', [
                'video' => [
                    'type' => 'upload',
                    'kind' => \Elearnac\PageBuilder\Services\AssetStorage::KIND_VIDEO,
                    'label' => 'فایل تبلیغ',
                    'default' => '',
                ],
                'video_url' => ['type' => 'text', 'label' => 'یا آدرس مستقیم تبلیغ (URL)', 'default' => ''],
                'title' => ['type' => 'text', 'label' => 'عنوان تبلیغ (اختیاری)', 'default' => ''],
                'start' => ['type' => 'number', 'label' => 'شروع پخش از (ثانیه) — صفر یعنی پیش از ویدیو', 'default' => 0, 'min' => 0, 'max' => 86400],
                'skip_after' => ['type' => 'number', 'label' => 'قابل رد شدن پس از (ثانیه) — صفر یعنی غیرقابل رد', 'default' => 5, 'min' => 0, 'max' => 3600],
            ], [], 'content'),
            [
                'base_only' => true,
                'add_label' => 'تبلیغ',
                'item_label' => 'تبلیغ',
            ]
        ),
        'preload' => array_merge(
            Fields::select('پیش‌بارگذاری', ['metadata' => 'اطلاعات ویدیو (پیشنهادی)', 'auto' => 'همه چیز', 'none' => 'هیچ'], 'metadata', 'content'),
            ['base_only' => true]
        ),
        'aspect' => Fields::select('نسبت تصویر', [
            '16/9' => '۱۶:۹ (استاندارد)',
            '4/3' => '۴:۳',
            '1/1' => 'مربعی',
            '21/9' => 'سینمایی ۲۱:۹',
            'auto' => 'خودکار (خود ویدیو)',
        ], '16/9', 'style'),
        'accent' => Fields::color('رنگ کنترلها', '#9333ea', 'style'),
        'accent2' => Fields::color('رنگ دوم کنترلها (پایان گرادیان)', '#2563eb', 'style'),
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

$alertFields = Fields::merge(
    [
        'variant' => Fields::select('نوع پیام', AlertVariant::LABELS, AlertVariant::DEFAULT),
        'title' => Fields::text('عنوان پیام', 'اطلاعیه مهم'),
        'body' => Fields::textarea('متن پیام', 'این یک پیام نمونه است؛ متن آن را از بخش محتوا تغییر دهید.'),
        'show_icon' => Fields::switch('نمایش آیکون', true),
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
    'video-player' => ComponentBlueprint::make('ویدیو پلیر', 'رسانه', 'far fa-circle-play', 'video-player', $videoPlayerFields, [
        'variant' => 'video-player',
        'description' => 'ویدیو را آپلود کنید و با پلیر کامل همین پکیج (پخش، نوار پیشرفت، صدا، سرعت، تمام صفحه) نمایش دهید.',
    ]),
    'icon' => ComponentBlueprint::make('آیکون', 'رسانه', 'far fa-star', 'icon', $iconFields, [
        'variant' => 'icon',
        'description' => 'آیکون از فونت آوسم، تصویر مدارک سایت یا کد SVG؛ با اندازه و رنگ دلخواه.',
    ]),
    'alert' => ComponentBlueprint::make('پیام هشدار', 'عمومی', 'far fa-bell', 'alert', $alertFields, [
        'variant' => 'alert',
        'description' => 'پیام رنگی برای اطلاعات، موفقیت، هشدار، خطر و حالت‌های اصلی و ثانویه.',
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
