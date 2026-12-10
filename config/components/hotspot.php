<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;

/**
 * Image hotspot — a photo with tappable dots that open a small tooltip
 * (title / text / optional link). Every position is a percentage of the
 * image, so the element survives any crop and any screen.
 *
 * The owner's four standing rules hold: every colour ships as a light/dark
 * pair, every size and the wording are controls, the tooltip is clamped and
 * auto-flipped so nothing leaves the frame at 390px, and nothing here names
 * a particular trade or project.
 */
$hotspotPlacement = Fields::select('جای توضیح نقطه', [
    'bottom' => 'زیر نقطه',
    'top' => 'بالای نقطه',
], 'bottom', 'content');

$fields = [
    // ——— content ———
    'image' => Fields::image('تصویر', []),
    'alt' => Fields::text('متن جایگزین تصویر (سئو)', '', 'content'),
    'hotspots' => Fields::repeater('نقطههای تعامل', [
        'x' => ['type' => 'number', 'label' => 'افقی (درصد از سمت راست)', 'default' => 30, 'min' => 0, 'max' => 100],
        'y' => ['type' => 'number', 'label' => 'عمودی (درصد از بالا)', 'default' => 40, 'min' => 0, 'max' => 100],
        'icon' => ['type' => 'icon', 'label' => 'آیکون نقطه', 'default' => 'fas fa-info-circle'],
        'title' => ['type' => 'text', 'label' => 'عنوان توضیح', 'default' => 'عنوان نقطه'],
        'text' => ['type' => 'textarea', 'label' => 'متن توضیح', 'default' => ''],
        'link' => ['type' => 'text', 'label' => 'لینک (اختیاری)', 'default' => ''],
        'placement' => $hotspotPlacement,
        'always_show' => ['type' => 'switch', 'label' => 'نمایش دائمی توضیح', 'default' => false],
    ], [], 'content'),
    'empty_message' => Fields::text('پیام وقتی تصویری انتخاب نشده', 'تصویر انتخاب نشده؛ از تنظیمات المان، تصویر را بارگذاری کنید.', 'content'),

    // ——— image shape ———
    'aspect' => Fields::select('نسبت تصویر', [
        'auto' => 'مانند تصویر اصلی',
        '16/9' => '۱۶ به ۹',
        '4/3' => '۴ به ۳',
        '1/1' => 'مربع',
        '3/4' => '۳ به ۴',
        '4/5' => '۴ به ۵',
    ], 'auto', 'style'),
    'object_fit' => Fields::select('نحوه پر شدن قاب', [
        'cover' => 'پر کردن (کراپ)',
        'contain' => 'نمایش کامل',
    ], 'cover', 'style'),
    'container_radius' => Fields::number('گردی گوشه تصویر (پیکسل)', 16, 'style', 0, 48),
    'border_width' => Fields::number('ضخامت کادر تصویر (پیکسل)', 0, 'style', 0, 8),
    'border_color' => Fields::color('رنگ کادر تصویر', '#e2e8f0', 'style'),
    'border_color_dark' => Fields::color('رنگ کادر تصویر (تیره)', '#334155', 'style'),
    'shadow' => Fields::switch('سایه تصویر', true, 'style'),
    'shadow_color' => Fields::color('رنگ سایه تصویر', '#0f172a', 'style'),
    'shadow_color_dark' => Fields::color('رنگ سایه تصویر (تیره)', '#000000', 'style'),

    // ——— hotspot dot ———
    'dot_size' => Fields::number('اندازه نقطه (پیکسل)', 26, 'style', 12, 64),
    'dot_bg' => Fields::color('پس‌زمینه نقطه', '#18b7a5', 'style'),
    'dot_bg_dark' => Fields::color('پس‌زمینه نقطه (تیره)', '#22d3ee', 'style'),
    'dot_fg' => Fields::color('آیکون نقطه', '#ffffff', 'style'),
    'dot_fg_dark' => Fields::color('آیکون نقطه (تیره)', '#0f172a', 'style'),
    'pulse' => Fields::switch('موج متحرک دور نقطه', true, 'style'),
    'pulse_color' => Fields::color('رنگ موج', '#18b7a5', 'style'),
    'pulse_color_dark' => Fields::color('رنگ موج (تیره)', '#22d3ee', 'style'),

    // ——— hint (tooltip) ———
    'tooltip_bg' => Fields::color('پس‌زمینه توضیح', '#0f172a', 'style'),
    'tooltip_bg_dark' => Fields::color('پس‌زمینه توضیح (تیره)', '#f1f5f9', 'style'),
    'tooltip_fg' => Fields::color('متن توضیح', '#ffffff', 'style'),
    'tooltip_fg_dark' => Fields::color('متن توضیح (تیره)', '#0f172a', 'style'),
    'tooltip_radius' => Fields::number('گردی گوشه توضیح (پیکسل)', 12, 'style', 0, 40),
    'tooltip_font' => Fields::number('اندازه فونت توضیح (پیکسل)', 13, 'style', 10, 24),
    'tooltip_width' => Fields::number('حداکثر عرض توضیح (پیکسل)', 220, 'style', 140, 360),
    'tooltip_padding' => Fields::number('پدینگ داخلی توضیح (پیکسل)', 12, 'style', 4, 32),
    'tip_shadow' => Fields::switch('سایه توضیح', true, 'style'),

    'styles' => Fields::styles(),
];

return [
    'image-hotspot' => ComponentBlueprint::make('نقطه تعامل تصویر', 'رسانه', 'fas fa-bullseye', 'image-hotspot', $fields, [
        'description' => 'روی تصویر نقطه بگذارید؛ با کلیک (یا لمس) توضیح، عنوان و لینک باز میشود. جای توضیح خودکار بالا/پایین میشود تا از قاب بیرون نزند.',
    ]),
];
