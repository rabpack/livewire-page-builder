<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;

/**
 * Counter — one number that counts up (or down) when it scrolls into view,
 * with one title, one subtitle and one optional icon.
 *
 * The owner asked for full control of the shape and the look, so every
 * colour is a light/dark pair, every size has a preset plus a manual
 * override, and the card itself (background, border, radius, padding,
 * alignment) is a control. Counters are cheap to repeat: drag the element
 * as many times as wanted — one counter lives in one element.
 *
 * Layout follows the accordion / rating elements: content group first,
 * then the shape group, then the colour pairs.
 */
$whenAnimating = ['visible_when' => ['key' => 'animate', 'value' => true, 'default' => true]];

$colorFields = [
    'value_color' => 'رنگ عدد',
    'value_color_dark' => 'رنگ عدد (تیره)',
    'title_color' => 'رنگ عنوان',
    'title_color_dark' => 'رنگ عنوان (تیره)',
    'subtitle_color' => 'رنگ زیرعنوان',
    'subtitle_color_dark' => 'رنگ زیرعنوان (تیره)',
    'icon_color' => 'رنگ نماد',
    'icon_color_dark' => 'رنگ نماد (تیره)',
    'icon_bg' => 'پس‌زمینه نماد',
    'icon_bg_dark' => 'پس‌زمینه نماد (تیره)',
    'border_color' => 'رنگ کادر',
    'border_color_dark' => 'رنگ کادر (تیره)',
];

$colorDefaults = [
    'value_color' => '#0f172a', 'value_color_dark' => '#f8fafc',
    'title_color' => '#334155', 'title_color_dark' => '#e2e8f0',
    'subtitle_color' => '#64748b', 'subtitle_color_dark' => '#94a3b8',
    'icon_color' => '#ffffff', 'icon_color_dark' => '#083344',
    'icon_bg' => '#18b7a5', 'icon_bg_dark' => '#22d3ee',
    'border_color' => '#e2e8f0', 'border_color_dark' => '#334155',
];

$fields = [
    // ——— content ———
    'title' => Fields::text('عنوان', 'کاربر فعال', 'content'),
    'subtitle' => Fields::text('زیرعنوان', '', 'content'),
    'value' => Fields::number('عدد نهایی', 12500, 'content', -999999999, 999999999),
    'start_value' => Fields::number('عدد شروع', 0, 'content', -999999999, 999999999),
    'prefix' => Fields::text('متن قبل از عدد (مثلاً +)', '', 'content'),
    'suffix' => Fields::text('متن بعد از عدد (مثلاً ٪)', '', 'content'),
    'separator' => Fields::switch('جداکنندهٔ هزارگان', true, 'content'),
    'digits' => Fields::select('ارقام عدد', ['fa' => 'فارسی (۱۲۳)', 'en' => 'لاتین (123)'], 'fa', 'content'),
    'icon' => Fields::icon('آیکون', 'fas fa-arrow-up', 'content'),
    'show_icon' => Fields::switch('نمایش آیکون', true, 'content'),
    'icon_position' => Fields::select('جای آیکون', [
        'start' => 'کنار عدد (سمت راست)', 'end' => 'کنار عدد (سمت چپ)', 'top' => 'بالای عدد',
    ], 'start', 'content'),
    'animate' => Fields::switch('شمارش هنگام دیده‌شدن المان', true, 'content'),
    'duration' => Fields::number('مدت شمارش (میلی‌ثانیه)', 2000, 'content', 200, 20000)
        + $whenAnimating,
    'delay' => Fields::number('تاخیر شروع (میلی‌ثانیه)', 0, 'content', 0, 10000)
        + $whenAnimating,
    'easing' => Fields::select('منحنی شتاب', [
        'easeOut' => 'شروع تند، پایان آرام',
        'easeInOut' => 'نرم در هر دو سو',
        'linear' => 'یکنواخت',
    ], 'easeOut', 'content') + $whenAnimating,

    // ——— shape & size ———
    'size' => Fields::select('اندازه', [
        'sm' => 'کوچک', 'md' => 'متوسط (پیش‌فرض)', 'lg' => 'بزرگ', 'xl' => 'خیلی بزرگ',
    ], 'md', 'style'),
    'value_font_size' => Fields::number('اندازه دستی عدد (پیکسل) — خالی = از روی اندازه', null, 'style', 0, 400),
    'title_font_size' => Fields::number('اندازه دستی عنوان (پیکسل) — خالی = از روی اندازه', null, 'style', 0, 120),
    'subtitle_font_size' => Fields::number('اندازه دستی زیرعنوان (پیکسل) — خالی = از روی اندازه', null, 'style', 0, 100),
    'icon_size' => Fields::number('اندازه دستی نماد (پیکسل) — خالی = از روی اندازه', null, 'style', 0, 200),
    'icon_shape' => Fields::select('شکل نماد', [
        'circle' => 'دایره', 'square' => 'مربع گرد', 'plain' => 'بدون قاب',
    ], 'circle', 'style'),
    'align' => Fields::select('چیدمان افقی', [
        'start' => 'به سمت راست', 'center' => 'وسط‌چین', 'end' => 'به سمت چپ',
    ], 'center', 'style'),
    'gap' => Fields::number('فاصله بین بخشها (پیکسل) — خالی = از روی اندازه', null, 'style', 0, 100),
    'padding' => Fields::number('پدینگ داخل کادر (پیکسل) — خالی = از روی اندازه', null, 'style', 0, 200),
    'radius' => Fields::number('گردی گوشه‌ها (پیکسل)', 16, 'style', 0, 80),
    'border_width' => Fields::number('ضخامت کادر (پیکسل)', 1, 'style', 0, 20),
    'background' => Fields::color('پس‌زمینه کادر', '', 'style'),
    'background_dark' => Fields::color('پس‌زمینه کادر (تیره)', '', 'style'),
    'styles' => Fields::styles(),
];

foreach ($colorFields as $key => $label) {
    $fields[$key] = Fields::color($label, $colorDefaults[$key], 'style');
}

return [
    'counter' => ComponentBlueprint::make('شمارشگر', 'عمومی', 'fas fa-calculator', 'counter', $fields, [
        'description' => 'عددی که هنگام دیده‌شدن المان رو به بالا یا رو به پایین شمارش میشود؛ با عنوان، زیرعنوان و نماد، در هر تعداد که خواستید.',
    ]),
];
