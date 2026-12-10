<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;

/**
 * Accordion — a stack of collapsible panels.
 *
 * The content is a plain repeater (title + body), so a user builds an
 * accordion without any nesting. Everything visual lives next to it: header
 * skin (light/dark colour pairs, like every other element), a full size group
 * and a behaviour group (single/multi open, the item that starts open,
 * animation, number + divider switches).
 */
$hexFields = [
    'header_bg' => 'رنگ پس‌زمینه سربرگ',
    'header_bg_dark' => 'رنگ پس‌زمینه سربرگ (تیره)',
    'header_text' => 'رنگ متن سربرگ',
    'header_text_dark' => 'رنگ متن سربرگ (تیره)',
    'active_bg' => 'رنگ پس‌زمینه سربرگ باز',
    'active_bg_dark' => 'رنگ پس‌زمینه سربرگ باز (تیره)',
    'active_text' => 'رنگ متن سربرگ باز',
    'active_text_dark' => 'رنگ متن سربرگ باز (تیره)',
    'body_bg' => 'رنگ پس‌زمینه بدنه',
    'body_bg_dark' => 'رنگ پس‌زمینه بدنه (تیره)',
    'body_text' => 'رنگ متن بدنه',
    'body_text_dark' => 'رنگ متن بدنه (تیره)',
    'border' => 'رنگ کادر',
    'border_dark' => 'رنگ کادر (تیره)',
    'icon_color' => 'رنگ آیکون',
    'icon_color_dark' => 'رنگ آیکون (تیره)',
    'icon_active' => 'رنگ آیکون (باز)',
    'icon_active_dark' => 'رنگ آیکون باز (تیره)',
];

$defaults = [
    'header_bg' => '#ffffff', 'header_bg_dark' => '#111827',
    'header_text' => '#111827', 'header_text_dark' => '#f1f5f9',
    'active_bg' => '#e0f2fe', 'active_bg_dark' => '#0c4a6e',
    'active_text' => '#0369a1', 'active_text_dark' => '#e0f2fe',
    'body_bg' => '#ffffff', 'body_bg_dark' => '#0f172a',
    'body_text' => '#334155', 'body_text_dark' => '#cbd5e1',
    'border' => '#e2e8f0', 'border_dark' => '#334155',
    'icon_color' => '#0ea5e9', 'icon_color_dark' => '#38bdf8',
    'icon_active' => '#0284c7', 'icon_active_dark' => '#7dd3fc',
];

$fields = [
    'items' => Fields::repeater('آیتم‌های اکاردیون', [
        'title' => ['type' => 'text', 'label' => 'عنوان', 'default' => 'عنوان جدید'],
        'body' => ['type' => 'textarea', 'label' => 'محتوا', 'default' => 'محتوای این بخش را اینجا بنویسید.'],
    ], [], 'content') + ['item_label' => 'آیتم', 'add_label' => 'افزودن آیتم'],
    'size' => Fields::select('اندازه', [
        'xs' => 'خیلی کوچک', 'sm' => 'کوچک', 'md' => 'متوسط (پیش‌فرض)', 'lg' => 'بزرگ', 'xl' => 'خیلی بزرگ',
    ], 'md', 'style'),
    'gap' => Fields::number('فاصله بین آیتم‌ها (پیکسل)', 12, 'style'),
    'header_padding_y' => Fields::number('بالا/پایین سربرگ (پیکسل)', null, 'style'),
    'header_padding_x' => Fields::number('چپ/راست سربرگ (پیکسل)', null, 'style'),
    'font_size' => Fields::number('اندازه فونت عنوان (پیکسل)', null, 'style'),
    'radius' => Fields::number('گردی گوشه‌ها (پیکسل)', 10, 'style'),
    'border_width' => Fields::number('ضخامت کادر (پیکسل)', 1, 'style'),
    'show_chevron' => Fields::switch('نمایش آیکون (فلش)', true, 'content'),
    'icon' => Fields::icon('آیکون باز/بسته', 'far fa-chevron-down', 'content'),
    'icon_size' => Fields::number('اندازه آیکون (پیکسل)', 16, 'style'),
    'icon_position' => Fields::select('جایگاه آیکون', [
        'start' => 'سمت راست (پیش‌فرض)', 'end' => 'سمت چپ',
    ], 'start', 'content'),
    'icon_rotate' => Fields::switch('چرخش آیکون هنگام باز شدن', true, 'content'),
    'show_numbers' => Fields::switch('نمایش شماره کنار عنوان', false, 'content'),
    'single_open' => Fields::switch('باز شدن تکی (بستن بقیه هنگام باز کردن یکی)', true, 'content'),
    'default_open' => Fields::number('شماره آیتم باز در ابتدا (۰ = هیچ‌کدام)', 0, 'content'),
    'open_animation' => Fields::select('انیمیشن باز و بسته', [
        'fade' => 'محو', 'slide' => 'لغزش', 'zoom' => 'بزرگ‌نمایی', 'none' => 'بدون انیمیشن',
    ], 'fade', 'content'),
    'show_dividers' => Fields::switch('خط جداکننده بین آیتم‌ها', true, 'content'),
];

foreach ($hexFields as $key => $label) {
    $fields[$key] = Fields::color($label, $defaults[$key], 'style');
}

$fields['styles'] = Fields::styles();

return [
    'accordion' => ComponentBlueprint::make('اکاردیون', 'ساختار', 'far fa-layer-group', 'accordion', $fields),
];
