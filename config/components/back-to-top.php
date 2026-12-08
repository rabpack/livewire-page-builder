<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;

/**
 * بازگشت به بالا — a floating button that appears once the page has been
 * scrolled far enough and returns to the top on click.
 *
 * Owner's four standing rules hold: complete light/dark colour pairs, every
 * size/position/colour a control, it sits clear of the mobile browser chrome
 * and never covers page content at 390px, and the wording fits any project.
 *
 * One guarded script serves every instance on the page (and survives
 * `wire:navigate`), so ten buttons still cost one scroll listener.
 */
$fields = [
    'show' => Fields::switch('نمایش دکمه', true, 'content'),
    'icon' => Fields::text('آیکون — مثال: fas fa-arrow-up', 'fas fa-arrow-up', 'content'),
    'label' => Fields::text('متن کنار آیکون (اختیاری)', '', 'content'),

    // The floating contact stack also lives in a bottom corner and its own
    // default is «پایین سمت چپ», so this one starts on the opposite side:
    // two floating controls must never be born on top of each other.
    'position' => Fields::select('جایگاه دکمه', [
        'br' => 'پایین سمت راست',
        'bl' => 'پایین سمت چپ',
        'tr' => 'بالا سمت راست',
        'tl' => 'بالا سمت چپ',
    ], 'br', 'style'),
    'offset' => Fields::number('فاصله از لبه صفحه (پیکسل)', 20, 'style', 4, 120),
    'show_after' => Fields::number('پس از اسکرول چند پیکسل نمایش داده شود', 400, 'style', 0, 5000),
    'size' => Fields::number('اندازه دکمه (پیکسل)', 46, 'style', 28, 120),
    'font_size' => Fields::number('اندازه فونت (پیکسل)', 16, 'style', 10, 40),
    'radius' => Fields::number('گردی گوشه (پیکسل)', 999, 'style', 0, 999),

    'bg' => Fields::color('پس‌زمینه', '#18b7a5', 'style'),
    'bg_dark' => Fields::color('پس‌زمینه (تیره)', '#22d3ee', 'style'),
    'text' => Fields::color('متن و آیکون', '#ffffff', 'style'),
    'text_dark' => Fields::color('متن و آیکون (تیره)', '#04212b', 'style'),
    'hover_bg' => Fields::color('پس‌زمینه هنگام هاور', '#0f766e', 'style'),
    'hover_bg_dark' => Fields::color('پس‌زمینه هنگام هاور (تیره)', '#67e8f9', 'style'),
    'styles' => Fields::styles(),
];

return [
    'back-to-top' => ComponentBlueprint::make('بازگشت به بالا', 'عمومی', 'fas fa-arrow-up', 'back-to-top', $fields, [
        'description' => 'دکمه شناور که پس از اسکرول نمایان میشود و کاربر را به بالای صفحه برمیگرداند.',
    ]),
];
