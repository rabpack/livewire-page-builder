<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;
use Elearnac\PageBuilder\Support\SocialNetworks;

/**
 * کارت تیم / مدرس — one person: photo, name, role, a short bio and profile
 * links. Works for an instructor, a team member, a speaker or a support agent.
 *
 * The owner's four standing rules apply in full: every colour ships as a
 * light/dark pair, nothing is hardcoded (sizes, shape, alignment, layout,
 * which social links exist are all controls), it holds up at 390px, and the
 * default wording is generic for any project.
 *
 * The platform list and icons come from SocialNetworks — the one catalogue
 * the «شبکه‌های اجتماعی» element already uses — so the two can never drift.
 *
 * Layout follows the counter element: content group, shape group, colours.
 */
$fields = [
    // ——— محتوا ———
    'name' => Fields::text('نام و نام خانوادگی', 'سارا محمدی', 'content'),
    'role' => Fields::text('سمت / عنوان شغلی', 'مدرس دوره', 'content'),
    'bio' => Fields::textarea('معرفی کوتاه', 'بیش از ده سال تجربه در آموزش و طراحی دوره‌های تخصصی.', 'content'),
    'show_bio' => Fields::switch('نمایش معرفی کوتاه', true, 'content'),
    'image' => Fields::image('تصویر پروفایل'),
    'image_shape' => Fields::select('شکل تصویر', [
        'circle' => 'دایره', 'rounded' => 'مربع گرد', 'square' => 'مربع',
    ], 'circle', 'content'),
    'image_size' => Fields::number('اندازه تصویر (پیکسل)', 120, 'content', 40, 400),
    'layout' => Fields::select('چیدمان کارت', [
        'stacked' => 'تصویر بالای متن', 'side' => 'تصویر کنار متن',
    ], 'stacked', 'content'),
    'align' => Fields::select('چیدمان متن', [
        'start' => 'به سمت راست', 'center' => 'وسط‌چین', 'end' => 'به سمت چپ',
    ], 'center', 'content'),
    'social' => Fields::repeater('لینک‌های شبکه اجتماعی', [
        'platform' => [
            'type' => 'select',
            'label' => 'شبکه اجتماعی',
            'options' => SocialNetworks::linkOptions(),
            'default' => 'instagram',
        ],
        'url' => ['type' => 'text', 'label' => 'آدرس پروفایل', 'default' => ''],
    ], [
        ['platform' => 'instagram', 'url' => 'https://instagram.com/'],
        ['platform' => 'telegram', 'url' => 'https://t.me/'],
    ], 'content'),

    // ——— شکل و اندازه ———
    'padding' => Fields::number('پدینگ داخل کارت (پیکسل)', 24, 'style', 0, 200),
    'gap' => Fields::number('فاصله بین بخشها (پیکسل)', 12, 'style', 0, 100),
    'radius' => Fields::number('گردی گوشه‌ها (پیکسل)', 18, 'style', 0, 80),
    'border_width' => Fields::number('ضخامت کارت (پیکسل)', 1, 'style', 0, 20),
    'shadow' => Fields::switch('سایه کارت', true, 'style'),
    'icon_size' => Fields::number('اندازه آیکون شبکه اجتماعی (پیکسل)', 16, 'style', 8, 60),
    'icon_shape' => Fields::select('شکل آیکون شبکه اجتماعی', [
        'circle' => 'دایره', 'square' => 'مربع گرد', 'plain' => 'بدون قاب',
    ], 'circle', 'style'),

    // ——— رنگها (همه جفت روشن/تیره) ———
    'name_color' => Fields::color('رنگ نام', '#0f172a', 'style'),
    'name_color_dark' => Fields::color('رنگ نام (تیره)', '#f8fafc', 'style'),
    'role_color' => Fields::color('رنگ سمت', '#18b7a5', 'style'),
    'role_color_dark' => Fields::color('رنگ سمت (تیره)', '#22d3ee', 'style'),
    'bio_color' => Fields::color('رنگ معرفی', '#64748b', 'style'),
    'bio_color_dark' => Fields::color('رنگ معرفی (تیره)', '#94a3b8', 'style'),
    'background' => Fields::color('پس‌زمینه کارت', '#ffffff', 'style'),
    'background_dark' => Fields::color('پس‌زمینه کارت (تیره)', '#0f172a', 'style'),
    'border_color' => Fields::color('رنگ کادر', '#e2e8f0', 'style'),
    'border_color_dark' => Fields::color('رنگ کادر (تیره)', '#334155', 'style'),
    'icon_color' => Fields::color('رنگ آیکون', '#334155', 'style'),
    'icon_color_dark' => Fields::color('رنگ آیکون (تیره)', '#e2e8f0', 'style'),
    'icon_bg' => Fields::color('پس‌زمینه آیکون', '#f1f5f9', 'style'),
    'icon_bg_dark' => Fields::color('پس‌زمینه آیکون (تیره)', '#1e293b', 'style'),
    'icon_bg_hover' => Fields::color('پس‌زمینه آیکون هنگام هاور', '#18b7a5', 'style'),
    'icon_bg_hover_dark' => Fields::color('پس‌زمینه آیکون هنگام هاور (تیره)', '#22d3ee', 'style'),
    'icon_hover' => Fields::color('رنگ آیکون هنگام هاور', '#ffffff', 'style'),
    'icon_hover_dark' => Fields::color('رنگ آیکون هنگام هاور (تیره)', '#083344', 'style'),
    'styles' => Fields::styles(),
];

return [
    'team-card' => ComponentBlueprint::make('کارت تیم / مدرس', 'عمومی', 'fas fa-user-tie', 'team-card', $fields, [
        'description' => 'کارت یک نفر با تصویر، نام، سمت، معرفی کوتاه و لینک‌های شبکه اجتماعی؛ برای مدرس، عضو تیم، سخنران یا پشتیبانی. رنگ و اندازهٔ همهٔ بخشها در دسترس شماست.',
    ]),
];
