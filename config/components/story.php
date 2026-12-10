<?php

use Elearnac\PageBuilder\Services\AssetStorage;
use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;

/**
 * Story — an Instagram-style story row: a circle per picture/clip, a viewer
 * that opens over the page with segmented progress and timed advancement.
 *
 * The owner's four standing rules apply in full: every colour ships as a
 * light/dark pair, nothing is hardcoded (size, ring, gap, timing, which
 * chrome is visible are all controls), the row and the viewer must hold up
 * at 390px, and the element has to work on a shop, a school or a blog alike
 * — so no wording, colour or network is baked into the markup.
 */

$colorFields = [
    'accent' => 'رنگ اصلی (شروع گرادیان حلقه)',
    'accent_dark' => 'رنگ اصلی (شروع گرادیان حلقه) — تیره',
    'accent2' => 'رنگ دوم (پایان گرادیان حلقه)',
    'accent2_dark' => 'رنگ دوم (پایان گرادیان حلقه) — تیره',
    'ring_seen' => 'رنگ حلقه استوری دیده‌شده',
    'ring_seen_dark' => 'رنگ حلقه استوری دیده‌شده — تیره',
    'surface' => 'پس‌زمینه جعبه نمایش',
    'surface_dark' => 'پس‌زمینه جعبه نمایش — تیره',
    'overlay_color' => 'رنگ پرده پشت استوری',
    'overlay_color_dark' => 'رنگ پرده پشت استوری — تیره',
    'text_color' => 'رنگ متن‌ها',
    'text_color_dark' => 'رنگ متن‌ها — تیره',
    'progress_color' => 'رنگ نوار پیشرفت',
    'progress_color_dark' => 'رنگ نوار پیشرفت — تیره',
    'control_bg' => 'پس‌زمینه دکمه‌های نمایش (بستن، صدا، فلش)',
    'control_bg_dark' => 'پس‌زمینه دکمه‌های نمایش — تیره',
    'control_fg' => 'رنگ نماد دکمه‌های نمایش',
    'control_fg_dark' => 'رنگ نماد دکمه‌های نمایش — تیره',
];

$colorDefaults = [
    'accent' => '#18b7a5', 'accent_dark' => '#22d3ee',
    'accent2' => '#0f3d6e', 'accent2_dark' => '#38bdf8',
    'ring_seen' => '#cbd5e1', 'ring_seen_dark' => '#475569',
    'surface' => '#ffffff', 'surface_dark' => '#0f172a',
    'overlay_color' => '#020617', 'overlay_color_dark' => '#000000',
    'text_color' => '#0f172a', 'text_color_dark' => '#f1f5f9',
    'progress_color' => '#ffffff', 'progress_color_dark' => '#ffffff',
    'control_bg' => '#ffffff', 'control_bg_dark' => '#0f172a',
    'control_fg' => '#0f172a', 'control_fg_dark' => '#f8fafc',
];

$fields = [
    // ——— content ———
    'stories' => Fields::repeater('استوری‌ها', [
        'media' => [
            'type' => 'upload',
            'kind' => AssetStorage::KIND_MEDIA,
            'label' => 'فایل استوری (تصویر یا ویدیو عمودی ۹:۱۶)',
            'default' => '',
        ],
        // NOTE: never call this subfield `type` — the repeater editor
        // hard-codes form-field options for a subfield named `type`.
        'media_type' => [
            'type' => 'select',
            'label' => 'نوع فایل',
            'options' => ['auto' => 'تشخیص خودکار', 'image' => 'تصویر', 'video' => 'ویدیو'],
            'default' => 'auto',
        ],
        'title' => ['type' => 'text', 'label' => 'عنوان (زیر دایره و بالای رسانه)', 'default' => ''],
        'link' => ['type' => 'text', 'label' => 'لینک دکمه «مشاهده» (اختیاری)', 'default' => ''],
        'duration' => ['type' => 'number', 'label' => 'مدت نمایش این تصویر (ثانیه)', 'default' => 5],
    ], [], 'content') + [
        'base_only' => true,
        'item_label' => 'استوری',
        'add_label' => 'افزودن استوری',
    ],

    'heading' => Fields::text('عنوان بالای استوری‌ها (اختیاری)', '', 'content') + ['base_only' => true],
    'show_labels' => Fields::switch('نمایش عنوان زیر دایره‌ها', true, 'content') + ['base_only' => true],

    'image_duration' => Fields::number('مدت نمایش هر تصویر (ثانیه)', 5, 'content', 1, 60) + ['base_only' => true],
    'autoplay' => Fields::switch('شروع خودکار نمایش پس از باز شدن', true, 'content') + ['base_only' => true],
    'loop' => Fields::switch('ادامه از اول پس از آخرین استوری', true, 'content') + ['base_only' => true],
    'muted' => Fields::switch('ویدیوها بی‌صدا پخش شوند (پیشنهادی مرورگر)', true, 'content') + ['base_only' => true],

    'show_progress' => Fields::switch('نوار پیشرفت بالای استوری', true, 'content') + ['base_only' => true],
    'show_counter' => Fields::switch('شمارنده «۲ از ۵»', true, 'content') + ['base_only' => true],
    'show_arrows' => Fields::switch('فلش‌های قبلی/بعدی', true, 'content') + ['base_only' => true],
    'show_close' => Fields::switch('دکمه بستن', true, 'content') + ['base_only' => true],
    'show_mute' => Fields::switch('دکمه صدا/بی‌صدا', true, 'content') + ['base_only' => true],
    'show_caption' => Fields::switch('نمایش عنوان پایین رسانه در نمایشگر', true, 'content') + ['base_only' => true],

    // ——— shape & size ———
    'circle_size' => Fields::number('اندازه دایره (پیکسل)', 72, 'style', 40, 200),
    'ring_width' => Fields::number('ضخامت حلقه (پیکسل)', 3, 'style', 0, 12),
    'gap' => Fields::number('فاصله بین دایره‌ها (پیکسل)', 16, 'style', 0, 80),
    'label_size' => Fields::number('اندازه فونت عنوان زیر دایره (پیکسل)', 12, 'style', 8, 24),
    'icon_size' => Fields::number('اندازه نماد دکمه‌های نمایشگر (پیکسل)', 16, 'style', 10, 36),
    'progress_height' => Fields::number('ضخامت نوار پیشرفت (پیکسل)', 3, 'style', 1, 12),
    'align' => Fields::select('چیدمان افقی', [
        'start' => 'به سمت راست', 'center' => 'وسط‌چین', 'end' => 'به سمت چپ',
    ], 'center', 'style'),
    'overlay_opacity' => Fields::number('شفافیت پرده پشت استوری (درصد)', 80, 'style', 0, 100),
    'styles' => Fields::styles(),
];

foreach ($colorFields as $key => $label) {
    $fields[$key] = Fields::color($label, $colorDefaults[$key], 'style');
}

return [
    'story' => ComponentBlueprint::make('استوری', 'رسانه', 'fas fa-clone', 'story', $fields, [
        'description' => 'دایره‌های استوری مثل اینستاگرام: تصویر یا ویدیوی عمودی، باز شدن در یک نمایشگر تمام‌صفحه، نوار پیشرفت زمان‌دار و پخش خودکار؛ تعداد، زمان، رنگ و رفتار همه دست کاربر است.',
    ]),
];
