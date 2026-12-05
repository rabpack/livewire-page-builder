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
        // Parts dropped at tablet/phone sizes only. The desktop layout is never
        // touched: the value lives in the per-device override and is emitted as
        // a max-width media query on the published page.
        'mobile_hide' => array_merge(
            Fields::checks('پنهان‌سازی در این اندازه صفحه', [
                'theater' => 'حالت سینمایی',
                'pip' => 'تصویر در تصویر (PiP)',
                'settings' => 'منوی تنظیمات (چرخ‌دنده‌ای)',
                'skip' => 'دکمه‌های پرش ۱۰ ثانیه',
                'subtitle' => 'دکمه زیرنویس',
                'watermark' => 'واترمارک',
            ], [], 'content'),
            ['devices' => ['tablet', 'mobile'], 'visible_when' => ['key' => 'show_controls', 'value' => true, 'default' => true]]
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

$audioPlayerFields = Fields::merge(
    [
        // One row per episode: the playlist of a podcast. A row without a
        // playable source is skipped on render instead of breaking the player.
        'episodes' => array_merge(
            Fields::repeater('قسمت‌ها (پلی‌لیست پادکست)', [
                'title' => ['type' => 'text', 'label' => 'عنوان قسمت', 'default' => ''],
                'summary' => ['type' => 'text', 'label' => 'توضیح کوتاه (اختیاری)', 'default' => ''],
                'audio' => [
                    'type' => 'upload',
                    'kind' => \Elearnac\PageBuilder\Services\AssetStorage::KIND_AUDIO,
                    'label' => 'فایل صوتی',
                    'default' => '',
                ],
                'audio_url' => ['type' => 'text', 'label' => 'یا آدرس مستقیم (URL)', 'default' => ''],
                'duration' => ['type' => 'text', 'label' => 'مدت نمایشی (مثلاً 12:30) (اختیاری)', 'default' => ''],
            ], [], 'content'),
            [
                'base_only' => true,
                'add_label' => 'قسمت',
                'item_label' => 'قسمت',
            ]
        ),
        'cover' => array_merge(
            [
                'type' => 'upload',
                'kind' => \Elearnac\PageBuilder\Services\AssetStorage::KIND_IMAGE,
                'label' => 'تصویر کاور آلبوم',
                'default' => '',
                'section' => 'content',
            ],
            ['base_only' => true]
        ),
        'title' => Fields::text('عنوان پادکست', '', 'content'),
        'subtitle' => Fields::text('زیرعنوان (اختیاری)', '', 'content'),
        'show_controls' => array_merge(Fields::switch('کنترلرهای پخش سفارشی', true, 'content'), ['base_only' => true]),
        'skip_buttons' => array_merge(
            Fields::switch('دکمه‌های پرش زمانی', true, 'content'),
            ['base_only' => true, 'visible_when' => ['key' => 'show_controls', 'value' => true, 'default' => true]]
        ),
        'skip_seconds' => array_merge(
            Fields::select('میزان پرش (ثانیه)', ['5' => '۵ ثانیه', '10' => '۱۰ ثانیه', '15' => '۱۵ ثانیه', '30' => '۳۰ ثانیه'], '10', 'content'),
            ['base_only' => true, 'visible_when' => ['key' => 'show_controls', 'value' => true, 'default' => true]]
        ),
        'speed' => array_merge(
            Fields::switch('سرعت پخش (۰٫۵ تا ۲)', true, 'content'),
            ['base_only' => true, 'visible_when' => ['key' => 'show_controls', 'value' => true, 'default' => true]]
        ),
        'download' => array_merge(
            Fields::switch('دکمه دانلود فایل', true, 'content'),
            ['base_only' => true, 'visible_when' => ['key' => 'show_controls', 'value' => true, 'default' => true]]
        ),
        'download_icon' => array_merge(
            Fields::icon('آیکون دانلود (کلاس فونت آوسم)', 'fas fa-download', 'content'),
            ['visible_when' => ['key' => 'download', 'value' => true, 'default' => true]]
        ),
        'waveform' => array_merge(Fields::switch('موج صوتی زنده', true, 'content'), ['base_only' => true]),
        'remember_position' => array_merge(
            Fields::switch('حافظه موقعیت پخش (ادامه از همان‌جا)', true, 'content'),
            ['base_only' => true]
        ),
        'show_playlist' => array_merge(Fields::switch('نمایش فهرست قسمت‌ها', true, 'content'), ['base_only' => true]),
        // Same contract as the video player: a tablet/phone-only list, emitted
        // as a max-width media query, so the desktop card never changes.
        'mobile_hide' => array_merge(
            Fields::checks('پنهان‌سازی در این اندازه صفحه', [
                'playlist' => 'فهرست قسمت‌ها',
                'cover' => 'کاور آلبوم',
                'waveform' => 'موج صوتی',
                'download' => 'دکمه دانلود',
                'speed' => 'سرعت پخش',
                'repeat' => 'دکمه تکرار',
            ], [], 'content'),
            ['devices' => ['tablet', 'mobile']]
        ),
        'autoplay_next' => array_merge(
            Fields::switch('پخش خودکار قسمت بعد', true, 'content'),
            ['base_only' => true]
        ),
        'repeat' => array_merge(
            Fields::select('تکرار پخش', [
                'off' => 'خاموش', 'one' => 'تکرار این قسمت', 'all' => 'تکرار کل فهرست',
            ], 'off', 'content'),
            ['base_only' => true]
        ),
        'autoplay' => array_merge(Fields::switch('پخش خودکار نخستین قسمت', false, 'content'), ['base_only' => true]),
        'preload' => array_merge(
            Fields::select('پیش‌بارگذاری', ['metadata' => 'اطلاعات فایل (پیشنهادی)', 'auto' => 'همه چیز', 'none' => 'هیچ'], 'metadata', 'content'),
            ['base_only' => true]
        ),
        // Two colour pairs: the light theme and the dark theme each get their
        // own accent, so the player never carries a light-theme colour onto a
        // dark canvas (or the other way round).
        'accent' => Fields::color('رنگ کنترلها (حالت روشن)', '#18b7a5', 'style'),
        'accent2' => Fields::color('رنگ دوم کنترلها — پایان گرادیان (حالت روشن)', '#0f3d6e', 'style'),
        'accent_dark' => Fields::color('رنگ کنترلها (حالت تاریک)', '#2dd4bf', 'style'),
        'accent2_dark' => Fields::color('رنگ دوم کنترلها — پایان گرادیان (حالت تاریک)', '#38bdf8', 'style'),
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
    'video-player' => ComponentBlueprint::make('ویدیو پلیر', 'رسانه', 'far fa-play-circle', 'video-player', $videoPlayerFields, [
        'variant' => 'video-player',
        'description' => 'ویدیو را آپلود کنید و با پلیر کامل همین پکیج (پخش، نوار پیشرفت، صدا، سرعت، تمام صفحه) نمایش دهید.',
    ]),
    'audio-player' => ComponentBlueprint::make('پخش کننده صوتی', 'رسانه', 'far fa-headphones', 'audio-player', $audioPlayerFields, [
        'variant' => 'audio-player',
        'description' => 'پلیر صوتی برای پادکست و موسیقی: چند قسمت با کاور، موج صوتی، سرعت، دانلود، حافظه موقعیت و کنترل کامل شنونده.',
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
