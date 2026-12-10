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

$sourceFields = [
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
];

// Every colour ships a light + dark twin: the site flips `.dark` on <html>
// and a menu painted for one theme must not stay unreadable in the other.
$hoverFields = [
    'hover_style' => Fields::select('حالت هاور آیتم', [
        'background' => 'پس‌زمینه رنگی',
        'underline' => 'خط زیر آیتم',
        'pill' => 'قرمز/کپسولی رنگی',
        'color' => 'فقط تغییر رنگ متن',
    ], 'background', 'style'),
    'hover_color' => Fields::color('رنگ هاور', '#18b7a5', 'style'),
    'hover_color_dark' => Fields::color('رنگ هاور در حالت تاریک', '#2dd4bf', 'style'),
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
    'panel_border_dark' => Fields::color('رنگ حاشیه پنل در حالت تاریک', '#334155', 'style'),
];

$showFields = [
    'show_icons' => $base(Fields::switch('نمایش آیکون کنار آیتم‌ها', true)),
    'show_text' => $base(Fields::switch('نمایش متن کنار آیتم‌ها', true)),
];

/** Open/close animation of a submenu, shared by the bar and the accordion. */
$animationField = $base(Fields::select('انیمیشن باز و بسته شدن زیرمنو', [
    'fade' => 'محو شدن',
    'soft' => 'نرم (حرکت از بالا)',
    'zoom' => 'بزرگ‌نمایی',
    'slide' => 'لغزش از کنار',
    'hard' => 'تند و تیز',
    'none' => 'بدون انیمیشن',
], 'fade', 'style'));

/**
 * The phone trigger every menu shape folds into. A standalone "mega menu" or
 * "vertical menu" becomes the same burger + drawer the bar already has, so it
 * needs the very same controls.
 */
$burgerFields = [
    'burger_label' => $base(Fields::text('متن دکمه منو در موبایل', 'منو')),
    'burger_icon' => $base(Fields::text('آیکون دکمه منو (far fa-…)', 'far fa-bars')),
    'drawer_width' => Fields::number('عرض کشوی موبایل (px)', 320, 'style', 240, 480),
    'burger_color' => Fields::color('رنگ دکمه منو', '#0f172a', 'style'),
    'burger_color_dark' => Fields::color('رنگ دکمه منو در حالت تاریک', '#e2e8f0', 'style'),
    'burger_bg' => Fields::color('پس‌زمینه دکمه منو', '#ffffff', 'style'),
    'burger_bg_dark' => Fields::color('پس‌زمینه دکمه منو در حالت تاریک', '#0f172a', 'style'),
];

$barFields = Fields::merge(
    $sourceFields,
    [
        'trigger' => $base(Fields::select('باز شدن زیرمنو', [
            'hover' => 'با حرکت ماوس (هاور)',
            'click' => 'با کلیک',
        ], 'hover')),
        'animation' => $animationField,
    ],
    $showFields,
    $panelFields,
    $hoverFields,
    $burgerFields,
    ['styles' => Fields::styles()]
);

// No panel controls: when this element hangs under a bar item, the skin of the
// opened area belongs to the bar that hosts it.
$verticalFields = Fields::merge(
    $sourceFields,
    [
        'accordion' => $base(Fields::switch('آکاردئونی (باز شدن یکی، بستن بقیه)', true)),
        'animation' => $animationField,
    ],
    $showFields,
    [
        'indent' => Fields::number('تورفتگی هر سطح (px)', 14, 'style', 0, 60),
    ],
    $hoverFields,
    $burgerFields,
    ['styles' => Fields::styles()]
);

$megaFields = Fields::merge(
    $sourceFields,
    $showFields,
    [
        'columns' => Fields::number('تعداد ستون‌ها (0 = خودکار)', 0, 'style', 0, 8),
        'column_min' => Fields::number('حداقل عرض ستون (px)', 200, 'style', 140, 480),
        'indent' => Fields::number('تورفتگی زیرمجموعه‌ها (px)', 14, 'style', 0, 60),
        'heading_color' => Fields::color('رنگ تیتر ستون‌ها', '#0f172a', 'style'),
        'heading_color_dark' => Fields::color('رنگ تیتر ستون‌ها در حالت تاریک', '#e2e8f0', 'style'),
        'heading_size' => Fields::number('اندازه تیتر ستون (px)', 15, 'style', 10, 30),
    ],
    $panelFields,
    $hoverFields,
    $burgerFields,
    ['styles' => Fields::styles()]
);

return [
    'menu' => ComponentBlueprint::make(
        'منو',
        'منو',
        'far fa-bars',
        'menu',
        $barFields,
        [
            'children' => true,
            'variant' => 'menu',
            'responsive' => 'auto',
            'description' => 'منوی افقی با زیرمنوی متصل به المان فرزند؛ در موبایل خودکار به دکمه و کشوی کناری تبدیل میشود.',
        ]
    ),
    'vertical-menu' => ComponentBlueprint::make(
        'منوی عمودی',
        'منو',
        'far fa-stream',
        'vertical-menu',
        $verticalFields,
        [
            'variant' => 'vertical-menu',
            'responsive' => 'auto',
            'description' => 'منوی عمودی با زیرمنوهای آکاردئونی و تورفتگی نامحدود؛ در موبایل خودکار به دکمه و کشوی کناری تبدیل میشود.',
        ]
    ),
    'mega-menu' => ComponentBlueprint::make(
        'مگا منو',
        'منو',
        'far fa-columns',
        'mega-menu',
        $megaFields,
        [
            'variant' => 'mega-menu',
            'responsive' => 'auto',
            'description' => 'مگا منوی چندستونه مثل سایت؛ هر آیتم بالایی یک ستون میشود و در موبایل خودکار به دکمه و کشوی کناری تبدیل میشود.',
        ]
    ),
];
