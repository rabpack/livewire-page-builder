<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;
use Elearnac\PageBuilder\Support\SocialNetworks;

/**
 * شبکه‌های اجتماعی — one element with two jobs:
 *
 *  - «اشتراک‌گذاری صفحه»: buttons that share the page a visitor is reading
 *    (URL + sentence), built from the network intent URLs in SocialNetworks.
 *  - «لینک شبکه‌های اجتماعی»: the owner's own profile links as icon buttons.
 *
 * The owner's four standing rules apply in full: every colour ships as a
 * light/dark pair, nothing is hardcoded (size, shape, gap, radius, labels,
 * brand colours are all controls), the row must hold up at 390px, and the
 * element has to be usable on a shop, a school or a blog alike — so it has
 * no wording, colour or platform baked into the markup.
 *
 * Layout follows the counter / accordion elements: content group, then the
 * shape group, then the colour pairs.
 */

$whenShare = ['visible_when' => ['key' => 'social_mode', 'value' => 'share', 'default' => 'share']];
$whenLinks = ['visible_when' => ['key' => 'social_mode', 'value' => 'links', 'default' => 'share']];

$colorFields = [
    'icon_color' => 'رنگ نماد',
    'icon_color_dark' => 'رنگ نماد (تیره)',
    'icon_bg' => 'پس‌زمینه نماد',
    'icon_bg_dark' => 'پس‌زمینه نماد (تیره)',
    'icon_bg_hover' => 'پس‌زمینه نماد هنگام هاور',
    'icon_bg_hover_dark' => 'پس‌زمینه نماد هنگام هاور (تیره)',
    'icon_hover' => 'رنگ نماد هنگام هاور',
    'icon_hover_dark' => 'رنگ نماد هنگام هاور (تیره)',
    'label_color' => 'رنگ برچسب',
    'label_color_dark' => 'رنگ برچسب (تیره)',
    'title_color' => 'رنگ عنوان',
    'title_color_dark' => 'رنگ عنوان (تیره)',
    'border_color' => 'رنگ کادر',
    'border_color_dark' => 'رنگ کادر (تیره)',
    'background' => 'پس‌زمینه ردیف',
    'background_dark' => 'پس‌زمینه ردیف (تیره)',
];

$colorDefaults = [
    'icon_color' => '#ffffff', 'icon_color_dark' => '#f8fafc',
    'icon_bg' => '#0f172a', 'icon_bg_dark' => '#e2e8f0',
    'icon_bg_hover' => '#18b7a5', 'icon_bg_hover_dark' => '#22d3ee',
    'icon_hover' => '#ffffff', 'icon_hover_dark' => '#083344',
    'label_color' => '#334155', 'label_color_dark' => '#cbd5e1',
    'title_color' => '#0f172a', 'title_color_dark' => '#f1f5f9',
    'border_color' => '#e2e8f0', 'border_color_dark' => '#334155',
    'background' => '#ffffff', 'background_dark' => '#0f172a',
];

$fields = [
    // ——— محتوا ———
    'social_mode' => Fields::select('حالت', [
        'share' => 'اشتراک‌گذاری صفحه توسط بازدیدکننده',
        'links' => 'لینک شبکه‌های اجتماعی (پروفایل شما)',
    ], 'share', 'content') + ['base_only' => true],

    'title' => Fields::text('عنوان بالای دکمه‌ها (اختیاری)', '', 'content') + ['base_only' => true],
    'show_label' => Fields::switch('نمایش برچسب کنار نماد', false, 'content') + ['base_only' => true],
    'label_position' => Fields::select('جای برچسب', [
        'bottom' => 'زیر نماد', 'start' => 'کنار نماد (سمت راست)', 'end' => 'کنار نماد (سمت چپ)',
    ], 'bottom', 'content') + ['base_only' => true],

    'networks' => Fields::checks('شبکه‌های اشتراک‌گذاری', SocialNetworks::shareOptions(),
        SocialNetworks::defaultShare(), 'content') + $whenShare + ['base_only' => true],
    'share_text' => Fields::text('متن اشتراک‌گذاری (خالی = عنوان صفحه)', '', 'content')
        + $whenShare + ['base_only' => true],
    'share_url' => Fields::text('آدرس اشتراک‌گذاری (خالی = همین صفحه)', '', 'content')
        + $whenShare + ['base_only' => true],

    'links' => Fields::repeater('لینک‌های شبکه‌های اجتماعی', [
        'platform' => ['type' => 'select', 'label' => 'شبکه اجتماعی', 'options' => SocialNetworks::linkOptions(), 'default' => 'telegram'],
        'url' => ['type' => 'text', 'label' => 'آدرس پروفایل', 'default' => 'https://t.me/'],
        'label' => ['type' => 'text', 'label' => 'برچسب (خالی = نام شبکه)', 'default' => ''],
        'icon' => ['type' => 'text', 'label' => 'آیکون دلخواه (کلاس فونت آوسم، خالی = نماد شبکه)', 'default' => ''],
    ], SocialNetworks::defaultLinks(), 'content') + $whenLinks + ['base_only' => true,
        'item_label' => 'لینک', 'add_label' => 'افزودن لینک'],

    // ——— شکل و اندازه ———
    'size' => Fields::select('اندازه', [
        'xs' => 'خیلی کوچک', 'sm' => 'کوچک', 'md' => 'متوسط (پیش‌فرض)', 'lg' => 'بزرگ', 'xl' => 'خیلی بزرگ',
        'custom' => 'اندازه دستی',
    ], 'md', 'style'),
    'icon_size' => Fields::number('اندازه دستی نماد (پیکسل) — فقط در حالت اندازه دستی', null, 'style', 0, 300),
    'label_font_size' => Fields::number('اندازه دستی برچسب (پیکسل) — فقط در حالت اندازه دستی', null, 'style', 0, 100),
    'title_font_size' => Fields::number('اندازه دستی عنوان (پیکسل) — فقط در حالت اندازه دستی', null, 'style', 0, 160),
    'gap' => Fields::number('فاصله بین آیتمها (پیکسل) — فقط در حالت اندازه دستی', null, 'style', 0, 200),
    'padding' => Fields::number('پدینگ داخل نماد (پیکسل) — فقط در حالت اندازه دستی', null, 'style', 0, 200),
    'radius' => Fields::number('گردی گوشه‌ها (پیکسل)', 14, 'style', 0, 200),
    'border_width' => Fields::number('ضخامت کادر (پیکسل)', 1, 'style', 0, 20),
    'button_shape' => Fields::select('شکل نماد', [
        'circle' => 'دایره', 'rounded' => 'مربع گرد', 'square' => 'مربع تیز', 'plain' => 'بدون قاب',
    ], 'circle', 'style'),
    'direction' => Fields::select('چیدمان', [
        'row' => 'ردیفی (کنار هم)', 'column' => 'ستونی (زیر هم)',
    ], 'row', 'style'),
    'align' => Fields::select('چیدمان افقی', [
        'start' => 'به سمت راست', 'center' => 'وسط‌چین', 'end' => 'به سمت چپ',
    ], 'start', 'style'),
    'brand_colors' => Fields::switch('استفاده از رنگ رسمی هر شبکه (به جای رنگ‌های زیر)', false, 'style'),
    'styles' => Fields::styles(),
];

foreach ($colorFields as $key => $label) {
    $fields[$key] = Fields::color($label, $colorDefaults[$key], 'style');
}

return [
    'social' => ComponentBlueprint::make('شبکه‌های اجتماعی', 'عمومی', 'fas fa-share-alt', 'social', $fields, [
        'description' => 'دکمه‌های اشتراک‌گذاری صفحه در شبکه‌های اجتماعی، یا لینک پروفایل شبکه‌های اجتماعی شما؛ با رنگ، اندازه و شکل کاملاً قابل تنظیم.',
    ]),
];
