<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;

/**
 * Ticker — a seamlessly scrolling band of short phrases (news, offers,
 * trust signals) that never stops and never shows a gap.
 *
 * The owner's four standing rules apply in full: every colour ships as a
 * light/dark pair, nothing is hardcoded (items, direction, speed, separator,
 * size, colours are all controls), it holds up at 390px, and the wording is
 * generic for any project.
 *
 * Motion is pure CSS — the markup renders the item list twice and the track
 * slides by exactly one copy, so the loop is seamless without a single line
 * of JavaScript (no timer, no observer, nothing to re-init after navigation).
 * `prefers-reduced-motion` pauses it, and the hover pause is a control.
 *
 * Layout follows the counter element: content group, shape group, colours.
 */
$fields = [
    // ——— content ———
    'items' => Fields::repeater('موارد تیکر', [
        'text' => ['type' => 'text', 'label' => 'متن', 'default' => 'ارسال رایگان برای سفارش‌های بالای ۵ میلیون تومان'],
        'icon' => ['type' => 'text', 'label' => 'آیکون (اختیاری) — مثال: fas fa-bolt', 'default' => ''],
    ], [
        ['text' => 'ارسال رایگان برای سفارش‌های بالای ۵ میلیون تومان', 'icon' => 'fas fa-truck'],
        ['text' => 'پشتیبانی تلفنی و تلگرامی از ۹ صبح تا ۹ شب', 'icon' => 'fas fa-headset'],
        ['text' => 'ضمانت بازگشت وجه تا ۷ روز', 'icon' => 'fas fa-shield-alt'],
    ], 'content'),
    'separator' => Fields::select('جداکننده بین موارد', [
        'dot' => 'نقطه', 'star' => 'ستاره', 'line' => 'خط عمودی', 'none' => 'بدون جداکننده',
    ], 'star', 'content'),
    'direction' => Fields::select('جهت حرکت', [
        'left' => 'به سمت چپ', 'right' => 'به سمت راست',
    ], 'left', 'content'),

    // ——— shape & motion ———
    'variant' => Fields::select('شکل', [
        'band' => 'نوار با پس‌زمینه', 'plain' => 'متن ساده بدون نوار',
    ], 'band', 'style'),
    'duration' => Fields::number('مدت یک دور کامل (ثانیه) — هرچه کمتر، سریعتر', 18, 'style', 3, 300),
    'pause_on_hover' => Fields::switch('توقف هنگام بردن ماوس روی تیکر', true, 'style'),
    'font_size' => Fields::number('اندازه فونت (پیکسل)', 14, 'style', 8, 60),
    'bold' => Fields::switch('متن ضخیم', true, 'style'),
    'padding' => Fields::number('پدینگ عمودی (پیکسل)', 10, 'style', 0, 100),
    'gap' => Fields::number('فاصله بین موارد (پیکسل)', 28, 'style', 0, 200),
    'border_width' => Fields::number('ضخامت خط بالا و پایین (پیکسل)', 0, 'style', 0, 20),
    'align' => Fields::select('چیدمان', [
        'start' => 'به سمت راست', 'center' => 'وسط‌چین', 'end' => 'به سمت چپ',
    ], 'center', 'style'),

    // ——— colors (all light/dark pairs) ———
    'background' => Fields::color('پس‌زمینه نوار', '#0f172a', 'style'),
    'background_dark' => Fields::color('پس‌زمینه نوار (تیره)', '#020617', 'style'),
    'text_color' => Fields::color('رنگ متن', '#f8fafc', 'style'),
    'text_color_dark' => Fields::color('رنگ متن (تیره)', '#f1f5f9', 'style'),
    'accent_color' => Fields::color('رنگ جداکننده و آیکون', '#18b7a5', 'style'),
    'accent_color_dark' => Fields::color('رنگ جداکننده و آیکون (تیره)', '#22d3ee', 'style'),
    'border_color' => Fields::color('رنگ خط بالا و پایین', '#1e293b', 'style'),
    'border_color_dark' => Fields::color('رنگ خط بالا و پایین (تیره)', '#334155', 'style'),
    'styles' => Fields::styles(),
];

return [
    'ticker' => ComponentBlueprint::make('تیکر متحرک', 'عمومی', 'fas fa-arrows-alt-h', 'ticker', $fields, [
        'description' => 'نواری که متنها را پیوسته و بدون وقفه حرکت میدهد؛ برای اخبار، پیشنهادها یا نوار اعتماد. جهت، سرعت، جداکننده و همهٔ رنگها در دسترس شماست.',
    ]),
];
