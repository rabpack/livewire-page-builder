<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;

/**
 * Content and behaviour never vary per screen size, so every one of these
 * fields is `base_only`: the design panel would otherwise copy the whole item
 * list into each device override and the owner would edit a stale copy.
 */
$base = static function (array $field): array {
    $field['base_only'] = true;

    return $field;
};

$menuItemFields = [
    'menu_source' => $base(Fields::select('منبع آیتم‌ها', [
        'manual' => 'ساخت دستی — خودم می‌سازم',
        'categories' => 'دسته‌بندی‌های سایت',
    ], 'manual')),
    'menu_items' => $base([
        'type' => 'menu_items',
        'label' => 'آیتم‌های منو',
        'default' => [],
        'section' => 'content',
        'visible_when' => ['key' => 'menu_source', 'value' => 'manual', 'default' => 'manual'],
    ]),
    'trigger' => $base(Fields::select('باز شدن زیرمنو', [
        'hover' => 'با حرکت ماوس (هاور)',
        'click' => 'با کلیک',
    ], 'hover')),
    'show_icons' => $base(Fields::switch('نمایش آیکون کنار آیتم‌ها', true)),
];

$menuStyleFields = [
    'hover_style' => Fields::select('حالت هاور آیتم', [
        'background' => 'پس‌زمینه رنگی',
        'underline' => 'خط زیر آیتم',
        'pill' => 'قرمز/کپسولی رنگی',
        'color' => 'فقط تغییر رنگ متن',
    ], 'background', 'style'),
    'hover_color' => Fields::color('رنگ هاور', '#18b7a5', 'style'),
    'item_padding_x' => Fields::number('فاصله افقی آیتم (px)', 14, 'style', 0, 60),
    'item_padding_y' => Fields::number('فاصله عمودی آیتم (px)', 9, 'style', 0, 40),
    'item_gap' => Fields::number('فاصله بین آیتم‌ها (px)', 4, 'style', 0, 40),
    'item_radius' => Fields::number('گردی گوشه آیتم (px)', 10, 'style', 0, 60),
    'item_font_size' => Fields::number('اندازه فونت آیتم (px)', 15, 'style', 10, 30),
];

$panelFields = [
    'panel_width' => Fields::number('عرض منوی بازشده (px، 0 = خودکار)', 0, 'style', 0, 900),
    'panel_padding' => Fields::number('فاصله داخلی پنل (px)', 10, 'style', 0, 60),
    'panel_radius' => Fields::number('گردی گوشه پنل (px)', 14, 'style', 0, 60),
    'panel_bg' => Fields::color('رنگ پس‌زمینه پنل', '#ffffff', 'style'),
    'panel_bg_dark' => Fields::color('رنگ پنل در حالت تاریک', '#0f172a', 'style'),
    'panel_border' => Fields::color('رنگ حاشیه پنل', '#e2e8f0', 'style'),
];

$barFields = Fields::merge(
    $menuItemFields,
    [
        'menu_mode' => $base(Fields::select('نوع منو', [
            'simple' => 'منوی ساده (لیست کشویی)',
            'mega' => 'مگا منو (چند ستونه)',
        ], 'simple')),
    ],
    $panelFields,
    $menuStyleFields,
    ['styles' => Fields::styles()]
);

$sideFields = Fields::merge(
    $menuItemFields,
    [
        'accordion' => $base(Fields::switch('آکاردئونی (باز شدن یکی، بستن بقیه)', true)),
    ],
    [
        'indent' => Fields::number('تورفتگی هر سطح (px)', 14, 'style', 0, 60),
        'panel_bg' => Fields::color('رنگ پس‌زمینه منو', '#ffffff', 'style'),
        'panel_bg_dark' => Fields::color('رنگ منو در حالت تاریک', '#0f172a', 'style'),
        'panel_border' => Fields::color('رنگ حاشیه منو', '#e2e8f0', 'style'),
        'panel_padding' => Fields::number('فاصله داخلی (px)', 10, 'style', 0, 60),
        'panel_radius' => Fields::number('گردی گوشه (px)', 14, 'style', 0, 60),
        'panel_width' => Fields::number('عرض (px، 0 = خودکار)', 0, 'style', 0, 900),
    ],
    $menuStyleFields,
    ['styles' => Fields::styles()]
);

return [
    'menu' => ComponentBlueprint::make(
        'منوی افقی',
        'منو',
        'far fa-bars',
        'menu',
        $barFields,
        [
            'variant' => 'menu',
            'description' => 'منوی افقی با زیرمنوی ساده یا مگا منو؛ از دسته‌بندی‌های سایت بخوانید یا خودتان بسازید.',
        ]
    ),
    'side-menu' => ComponentBlueprint::make(
        'منوی کناری',
        'منو',
        'far fa-stream',
        'side-menu',
        $sideFields,
        [
            'variant' => 'side-menu',
            'description' => 'منوی عمودی/کناری با زیرمنوهای آکاردئونی؛ برای ستون کناری صفحات.',
        ]
    ),
];
