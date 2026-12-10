<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;

/**
 * Table — a user-built data table.
 *
 * The owner controls the grid itself: columns one by one, rows cell by cell,
 * and every visual detail — light/dark colour pairs, sizes, borders, striping,
 * alignment. The data lives in a single `table_data` setting (columns + rows)
 * edited by the custom `table_data` sidebar control, because a row has exactly
 * as many cells as the table has columns and the generic repeater cannot keep
 * that in sync.
 */
$hexDefaults = [
    'head_bg' => '#0f172a',
    'head_bg_dark' => '#12233a',
    'head_text' => '#ffffff',
    'head_text_dark' => '#ffffff',
    'row_bg' => '#ffffff',
    'row_bg_dark' => '#0f172a',
    'row_alt_bg' => '#f8fafc',
    'row_alt_bg_dark' => '#0b1726',
    'row_text' => '#0f172a',
    'row_text_dark' => '#e2e8f0',
    'border_color' => '#e2e8f0',
    'border_color_dark' => '#1c3350',
    'hover_bg' => '#e8f7f5',
    'hover_bg_dark' => '#134e4a',
    'caption_color' => '#475569',
    'caption_color_dark' => '#94a3b8',
];

$hexLabels = [
    'head_bg' => 'رنگ پس‌زمینه سربرگ',
    'head_bg_dark' => 'رنگ پس‌زمینه سربرگ (تیره)',
    'head_text' => 'رنگ متن سربرگ',
    'head_text_dark' => 'رنگ متن سربرگ (تیره)',
    'row_bg' => 'رنگ پس‌زمینه سطرها',
    'row_bg_dark' => 'رنگ پس‌زمینه سطرها (تیره)',
    'row_alt_bg' => 'رنگ پس‌زمینه سطرهای زوج',
    'row_alt_bg_dark' => 'رنگ پس‌زمینه سطرهای زوج (تیره)',
    'row_text' => 'رنگ متن سلول‌ها',
    'row_text_dark' => 'رنگ متن سلول‌ها (تیره)',
    'border_color' => 'رنگ خطوط جدول',
    'border_color_dark' => 'رنگ خطوط جدول (تیره)',
    'hover_bg' => 'رنگ سطر هنگام حرکت ماوس',
    'hover_bg_dark' => 'رنگ سطر هنگام حرکت ماوس (تیره)',
    'caption_color' => 'رنگ عنوان جدول',
    'caption_color_dark' => 'رنگ عنوان جدول (تیره)',
];

$data = [
    'columns' => [
        ['title' => 'عنوان ۱'],
        ['title' => 'عنوان ۲'],
        ['title' => 'عنوان ۳'],
    ],
    'rows' => [
        ['cells' => ['مقدار ۱', 'مقدار ۲', 'مقدار ۳']],
        ['cells' => ['مقدار ۴', 'مقدار ۵', 'مقدار ۶']],
    ],
];

$alignments = [
    'start' => 'راست (شروع خط)',
    'center' => 'وسط',
    'end' => 'چپ (پایان خط)',
];

$fields = [
    'table_data' => [
        'type' => 'table_data',
        'label' => 'ستون‌ها و سطرها',
        'section' => 'content',
        'base_only' => true,
        'default' => $data,
    ],
    'caption' => Fields::text('عنوان جدول (اختیاری)', '', 'content'),
    'caption_position' => Fields::select('جایگاه عنوان جدول', [
        'top' => 'بالای جدول',
        'bottom' => 'زیر جدول',
    ], 'top', 'content'),
    'striped' => Fields::switch('سطرهای راه‌راه (زوج/فرد)', true, 'content'),
    'bordered' => Fields::switch('نمایش خطوط جدول', true, 'content'),
    'hover_highlight' => Fields::switch('برجسته شدن سطر هنگام حرکت ماوس', true, 'content'),
    'head_bold' => Fields::switch('متن بولد در سربرگ', true, 'content'),
    'head_align' => Fields::select('چیدمان محتوای سربرگ', $alignments, 'start', 'content'),
    'cell_align' => Fields::select('چیدمان محتوای سلول‌ها', $alignments, 'start', 'content'),
    'min_width' => Fields::number('عرض حداقل جدول (پیکسل) — از فشردگی سلول‌ها جلوگیری می‌کند', 480, 'content', 0, 4000),

    'cell_padding_y' => Fields::number('بالا/پایین سلول (پیکسل)', 10, 'style', 0, 80),
    'cell_padding_x' => Fields::number('راست/چپ سلول (پیکسل)', 14, 'style', 0, 80),
    'font_size' => Fields::number('اندازه فونت سلول‌ها (پیکسل)', 15, 'style', 8, 40),
    'head_font_size' => Fields::number('اندازه فونت سربرگ (پیکسل)', 15, 'style', 8, 40),
    'caption_size' => Fields::number('اندازه عنوان جدول (پیکسل)', 14, 'style', 8, 40),
    'radius' => Fields::number('گردی گوشه‌ها (پیکسل)', 10, 'style', 0, 60),
    'border_width' => Fields::number('ضخامت خطوط جدول (پیکسل)', 1, 'style', 0, 10),
];

foreach ($hexLabels as $key => $label) {
    $fields[$key] = Fields::color($label, $hexDefaults[$key], 'style');
}

$fields['styles'] = Fields::styles();

return [
    'table' => ComponentBlueprint::make(
        'جدول',
        'عمومی',
        'fas fa-table',
        'table',
        $fields,
        ['description' => 'جدول داده با تعداد دلخواه ستون و سطر؛ محتوای هر سلول و تمام جزئیات ظاهری (رنگ، اندازه، خطوط، راه‌راه، چیدمان) دست کاربر است.']
    ),
];
