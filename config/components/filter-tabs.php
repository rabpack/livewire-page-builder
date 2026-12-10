<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;

/**
 * Filter tabs — a row of tabs that BOTH filters another element by its
 * "category" token AND holds its own child elements, one panel per tab.
 *
 * The cooperation contract is deliberately tiny and entirely declarative:
 * every element on the page already carries an optional `category` token on
 * its wrapper (`data-pb-category`), and this element names the id of the
 * element it drives (`target`). One guarded script matches the two — no
 * Livewire round-trip, no cooperation between blueprints, no coupling to a
 * particular card grid.
 *
 * The second half is the container: each tab owns a panel, and a panel holds
 * real child elements (`children => true`). A child remembers which panel it
 * belongs to in its own `settings.tab`, so duplicating, moving or deleting a
 * child never needs the parent to re-number anything.
 *
 * Owner's four standing rules apply: complete light/dark colour pairs,
 * every size/colour/alignment a control, scrollable and touch friendly at
 * 390px, and wording that fits any project.
 */
$tabDefaults = [
    ['label' => 'همه', 'key' => '', 'icon' => 'fas fa-border-all'],
    ['label' => 'دوره‌ها', 'key' => 'course', 'icon' => 'fas fa-graduation-cap'],
    ['label' => 'مقالات', 'key' => 'article', 'icon' => 'far fa-newspaper'],
];

$fields = [
    // ——— content ———
    'tabs' => Fields::repeater('تبها', [
        'label' => ['type' => 'text', 'label' => 'عنوان تب', 'default' => 'همه'],
        'key' => ['type' => 'text', 'label' => 'کلید دستهبندی (با «دستهبندی» المان هدف یکی باشد)؛ خالی یعنی نمایش همه', 'default' => ''],
        'icon' => ['type' => 'text', 'label' => 'آیکون (اختیاری) — مثال: fas fa-code', 'default' => ''],
    ], $tabDefaults),
    'target' => [
        'type' => 'text',
        'label' => 'شناسه المان هدف (id المانی که فیلتر میشود)',
        'default' => '',
        'section' => 'content',
    ],
    'active_tab' => Fields::number('تب پیشفرض فعال (شماره از صفر)', 0, 'content', 0, 19),

    // ——— shape & layout ———
    'justify' => Fields::select('چیدمان تبها', [
        'start' => 'از سمت شروع',
        'center' => 'وسط‌چین',
        'end' => 'از سمت پایان',
        'between' => 'پراکنده بین تبها',
    ], 'center', 'style'),
    'full_width' => Fields::switch('تبها همعرض باشند و کل عرض نوار را بگیرند', false, 'style'),
    'mobile_scroll' => Fields::switch('در موبایل به صورت افقی قابل اسکرول باشد', true, 'style'),
    'font_size' => Fields::number('اندازه فونت تب (پیکسل)', 14, 'style', 10, 24),
    'font_weight' => Fields::select('وزن فونت تب', [
        '400' => 'معمولی',
        '500' => 'نیمه‌ضخیم',
        '600' => 'ضخیم',
        '700' => 'خیلی ضخیم',
    ], '400', 'style'),
    'icon_size' => Fields::number('اندازه آیکون تب (پیکسل)', 15, 'style', 10, 32),
    'item_pad_x' => Fields::number('فاصله داخلی افقی تب (پیکسل)', 16, 'style', 4, 64),
    'item_pad_y' => Fields::number('فاصله داخلی عمودی تب (پیکسل)', 9, 'style', 2, 40),
    'item_radius' => Fields::number('گردی گوشه تب (پیکسل)', 999, 'style', 0, 999),
    'bar_radius' => Fields::number('گردی گوشه نوار تبها (پیکسل)', 16, 'style', 0, 999),
    'bar_pad' => Fields::number('فاصله داخلی نوار تبها (پیکسل)', 6, 'style', 0, 48),
    'gap' => Fields::number('فاصله بین تبها (پیکسل)', 8, 'style', 0, 48),
    'show_icons' => Fields::switch('نمایش آیکون کنار عنوان', true, 'style'),

    // ——— content panel of each tab ———
    'panel_gap' => Fields::number('فاصله بین نوار تبها و پنل محتوا (پیکسل)', 12, 'style', 0, 64),
    'panel_radius' => Fields::number('گردی گوشه پنل محتوا (پیکسل)', 16, 'style', 0, 999),
    'panel_padding' => Fields::number('فاصله داخلی پنل محتوا (پیکسل)', 16, 'style', 0, 64),
    'panel_min_height' => Fields::number('حداقل ارتفاع پنل محتوا (پیکسل)', 0, 'style', 0, 1200),

    // ——— colors (light/dark pairs) ———
    'bar_bg' => Fields::color('پس‌زمینه نوار تبها', '#ffffff', 'style'),
    'bar_bg_dark' => Fields::color('پس‌زمینه نوار تبها (تیره)', '#0f172a', 'style'),
    'bar_border' => Fields::color('حاشیه نوار تبها', '#e2e8f0', 'style'),
    'bar_border_dark' => Fields::color('حاشیه نوار تبها (تیره)', '#334155', 'style'),
    'active_bg' => Fields::color('پس‌زمینه تب فعال', '#18b7a5', 'style'),
    'active_bg_dark' => Fields::color('پس‌زمینه تب فعال (تیره)', '#22d3ee', 'style'),
    'active_text' => Fields::color('متن تب فعال', '#ffffff', 'style'),
    'active_text_dark' => Fields::color('متن تب فعال (تیره)', '#04212b', 'style'),
    'idle_bg' => Fields::color('پس‌زمینه تب غیرفعال', '#f1f5f9', 'style'),
    'idle_bg_dark' => Fields::color('پس‌زمینه تب غیرفعال (تیره)', '#1e293b', 'style'),
    'idle_text' => Fields::color('متن تب غیرفعال', '#475569', 'style'),
    'idle_text_dark' => Fields::color('متن تب غیرفعال (تیره)', '#cbd5e1', 'style'),
    'idle_border' => Fields::color('حاشیه تب غیرفعال', '#e2e8f0', 'style'),
    'idle_border_dark' => Fields::color('حاشیه تب غیرفعال (تیره)', '#334155', 'style'),
    'idle_hover_bg' => Fields::color('پس‌زمینه تب هنگام هاور', '#e2e8f0', 'style'),
    'idle_hover_bg_dark' => Fields::color('پس‌زمینه تب هنگام هاور (تیره)', '#334155', 'style'),
    'panel_bg' => Fields::color('پس‌زمینه پنل محتوا', '#ffffff', 'style'),
    'panel_bg_dark' => Fields::color('پس‌زمینه پنل محتوا (تیره)', '#0f172a', 'style'),
    'panel_border' => Fields::color('حاشیه پنل محتوا', '#e2e8f0', 'style'),
    'panel_border_dark' => Fields::color('حاشیه پنل محتوا (تیره)', '#334155', 'style'),
    'shadow' => Fields::switch('سایه زیر نوار تبها', false, 'style'),

    'styles' => Fields::styles(),
];

return [
    'filter-tabs' => ComponentBlueprint::make('تبهای دستهبندی', 'عمومی', 'fas fa-filter', 'filter-tabs', $fields, [
        'children' => true,
        'description' => 'ردیفی از تبها که المان هدف را بر اساس «دستهبندی» فیلتر میکند و زیر هر تب میتواند المان دلخواه داشته باشد؛ المانها را داخل پنل همان تب رها کنید.',
    ]),
];
