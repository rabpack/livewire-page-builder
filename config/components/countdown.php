<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;

/**
 * Countdown — a standalone countdown to one date the admin picks.
 *
 * The owner's four standing rules apply in full: every colour ships as a
 * light/dark pair, nothing is hardcoded (units, labels, digits, size, shape,
 * alignment are all controls), it holds up at 390px, and the wording is
 * generic so the same element serves a sale, a registration deadline or an
 * event on any project.
 *
 * The deadline itself is a Jalali date field — the same picker the special
 * slider uses — resolved through JalaliDate so both elements parse dates the
 * same way. Unlike the promo countdown, this one has no phases to report to
 * the server: reaching zero only swaps in the "time is up" message.
 *
 * Layout follows the counter element: content group, shape group, colours.
 */
$fields = [
    // ——— content ———
    'title' => Fields::text('عنوان بالای شمارش معکوس', 'زمان باقی‌مانده', 'content'),
    'show_title' => Fields::switch('نمایش عنوان', true, 'content'),
    'ends_at' => [
        'type' => 'jalali',
        'label' => 'زمان پایان (تاریخ و ساعت شمسی)',
        'default' => '',
        'section' => 'content',
        'base_only' => true,
    ],
    'show_days' => Fields::switch('نمایش روز', true, 'content'),
    'show_hours' => Fields::switch('نمایش ساعت', true, 'content'),
    'show_minutes' => Fields::switch('نمایش دقیقه', true, 'content'),
    'show_seconds' => Fields::switch('نمایش ثانیه', true, 'content'),
    'show_labels' => Fields::switch('نمایش برچسب هر واحد (روز، ساعت، …)', true, 'content'),
    'digits' => Fields::select('ارقام', ['fa' => 'فارسی (۱۲۳)', 'en' => 'لاتین (123)'], 'fa', 'content'),
    'expired_text' => Fields::text('متن پس از پایان زمان', 'زمان به پایان رسید', 'content'),
    'pulse_seconds' => Fields::switch('چشمک زدن عدد ثانیه', true, 'content'),

    // ——— shape & size ———
    'style' => Fields::select('شکل نمایش', [
        'boxes' => 'کادرهای جداگانه',
        'inline' => 'در یک خط با جداکننده',
        'minimal' => 'ساده، بدون کادر',
    ], 'boxes', 'style'),
    'size' => Fields::select('اندازه', [
        'sm' => 'کوچک', 'md' => 'متوسط (پیش‌فرض)', 'lg' => 'بزرگ',
    ], 'md', 'style'),
    'digit_size' => Fields::number('اندازه دستی عدد (پیکسل) — خالی = از روی اندازه', null, 'style', 0, 300),
    'box_padding' => Fields::number('پدینگ داخل کادر (پیکسل) — خالی = از روی اندازه', null, 'style', 0, 200),
    'padding' => Fields::number('پدینگ دور المان (پیکسل)', 14, 'style', 0, 200),
    'gap' => Fields::number('فاصله بین واحدها (پیکسل)', 10, 'style', 0, 100),
    'radius' => Fields::number('گردی گوشه‌ها (پیکسل)', 14, 'style', 0, 80),
    'border_width' => Fields::number('ضخامت کادر (پیکسل)', 1, 'style', 0, 20),
    'align' => Fields::select('چیدمان', [
        'start' => 'به سمت راست', 'center' => 'وسط‌چین', 'end' => 'به سمت چپ',
    ], 'center', 'style'),

    // ——— colors (all light/dark pairs) ———
    'digit_color' => Fields::color('رنگ عدد', '#0f172a', 'style'),
    'digit_color_dark' => Fields::color('رنگ عدد (تیره)', '#f8fafc', 'style'),
    'label_color' => Fields::color('رنگ برچسب', '#64748b', 'style'),
    'label_color_dark' => Fields::color('رنگ برچسب (تیره)', '#94a3b8', 'style'),
    'box_bg' => Fields::color('پس‌زمینه کادر', '#f8fafc', 'style'),
    'box_bg_dark' => Fields::color('پس‌زمینه کادر (تیره)', '#1e293b', 'style'),
    'box_border' => Fields::color('رنگ کادر', '#e2e8f0', 'style'),
    'box_border_dark' => Fields::color('رنگ کادر (تیره)', '#334155', 'style'),
    'title_color' => Fields::color('رنگ عنوان', '#334155', 'style'),
    'title_color_dark' => Fields::color('رنگ عنوان (تیره)', '#e2e8f0', 'style'),
    'accent_color' => Fields::color('رنگ جداکننده و چشمک', '#18b7a5', 'style'),
    'accent_color_dark' => Fields::color('رنگ جداکننده و چشمک (تیره)', '#22d3ee', 'style'),
    'background' => Fields::color('پس‌زمینه المان', '', 'style'),
    'background_dark' => Fields::color('پس‌زمینه المان (تیره)', '', 'style'),
    'expired_color' => Fields::color('رنگ متن پایان‌یافته', '#ef4444', 'style'),
    'expired_color_dark' => Fields::color('رنگ متن پایان‌یافته (تیره)', '#f87171', 'style'),
    'styles' => Fields::styles(),
];

return [
    'countdown' => ComponentBlueprint::make('شمارش معکوس', 'عمومی', 'fas fa-hourglass-half', 'countdown', $fields, [
        'description' => 'تا یک تاریخ و ساعت مشخص به عقب شمارش میکند؛ برای پایان تخفیف، مهلت ثبتنام یا شروع یک رویداد. شکل، اندازه و همهٔ رنگها کاملاً در دسترس شماست.',
    ]),
];
