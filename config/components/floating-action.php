<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;

/**
 * Floating action — a floating action stack (chat, WhatsApp, Telegram,
 * phone, support) that sits clear of the page and expands on tap.
 *
 * The owner's four standing rules apply in full: every colour ships as a
 * light/dark pair (each item carries its own brand colours), nothing is
 * hardcoded (items, place, size, gap, direction, labels, collapse behaviour
 * and device visibility are all controls), it is thumb-sized and clear of
 * the edges at 390px, and the wording fits any project.
 *
 * The only script is a toggle: it flips `data-open` on the stack, so the
 * collapsed state costs nothing and a page with several stacks still binds
 * once.
 */
$items = [
    ['label' => 'گفتگو در واتساپ', 'link' => 'https://wa.me/989120000000', 'icon' => 'fab fa-whatsapp', 'color' => '#25D366', 'color_dark' => '#4ade80'],
    ['label' => 'تلگرام', 'link' => 'https://t.me/example', 'icon' => 'fab fa-telegram-plane', 'color' => '#229ED9', 'color_dark' => '#7dd3fc'],
    ['label' => 'تماس تلفنی', 'link' => 'tel:+982191000000', 'icon' => 'fas fa-phone-alt', 'color' => '#18b7a5', 'color_dark' => '#22d3ee'],
];

$fields = [
    // ——— content ———
    'items' => Fields::repeater('دکمهها', [
        'label' => ['type' => 'text', 'label' => 'عنوان (برای دسترسی و برچسب)', 'default' => 'گفتگو'],
        'link' => ['type' => 'text', 'label' => 'آدرس — مثال: https://wa.me/… یا tel:+98…', 'default' => '#'],
        'icon' => ['type' => 'text', 'label' => 'آیکون — مثال: fab fa-whatsapp', 'default' => 'fas fa-comment-dots'],
        'color' => ['type' => 'color', 'label' => 'رنگ دکمه', 'default' => '#18b7a5', 'section' => 'style'],
        'color_dark' => ['type' => 'color', 'label' => 'رنگ دکمه (تیره)', 'default' => '#22d3ee', 'section' => 'style'],
    ], $items),

    // ——— behavior ———
    'collapsed' => Fields::switch('جمع باشد و با لمس باز شود', true, 'content'),
    'toggle_icon' => Fields::text('آیکون دکمه بازکننده — مثال: fas fa-comment-dots', 'fas fa-comment-dots', 'content'),
    'show_labels' => Fields::switch('نمایش برچسب کنار دکمهها', true, 'content'),

    // ——— shape & layout ———
    'position' => Fields::select('جایگاه', [
        'br' => 'پایین سمت راست',
        'bl' => 'پایین سمت چپ',
        'tr' => 'بالا سمت راست',
        'tl' => 'بالا سمت چپ',
    ], 'bl', 'style'),
    'direction' => Fields::select('جهت باز شدن', [
        'vertical' => 'عمودی (از پایین به بالا)',
        'horizontal' => 'افقی',
    ], 'vertical', 'style'),
    'devices' => Fields::select('در چه دستگاهی نمایش داده شود', [
        'all' => 'همه دستگاهها',
        'mobile' => 'فقط موبایل و تبلت',
        'desktop' => 'فقط دسکتاپ',
    ], 'all', 'style'),
    'offset' => Fields::number('فاصله از لبه صفحه (پیکسل)', 18, 'style', 4, 120),
    'size' => Fields::number('اندازه دکمه (پیکسل)', 52, 'style', 32, 120),
    'gap' => Fields::number('فاصله بین دکمهها (پیکسل)', 10, 'style', 0, 48),
    'radius' => Fields::number('گردی گوشه (پیکسل)', 999, 'style', 0, 999),
    'font_size' => Fields::number('اندازه فونت برچسب (پیکسل)', 13, 'style', 10, 24),
    'z_index' => Fields::number('اولویت نمایش (z-index)', 60, 'style', 1, 1000),

    // ——— colors (light/dark pairs) ———
    'label_bg' => Fields::color('پس‌زمینه برچسب', '#0f172a', 'style'),
    'label_bg_dark' => Fields::color('پس‌زمینه برچسب (تیره)', '#f8fafc', 'style'),
    'label_text' => Fields::color('متن برچسب', '#ffffff', 'style'),
    'label_text_dark' => Fields::color('متن برچسب (تیره)', '#0f172a', 'style'),
    'styles' => Fields::styles(),
];

return [
    'floating-action' => ComponentBlueprint::make('دکمه شناور ارتباط', 'عمومی', 'fas fa-comment-dots', 'floating-action', $fields, [
        'description' => 'دکمههای شناور گفتگو، واتساپ، تلگرام یا تماس که همیشه در دسترسند و با لمس باز میشوند.',
    ]),
];
