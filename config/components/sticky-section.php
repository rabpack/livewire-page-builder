<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;

/**
 * Sticky section — a wrapper that keeps its content pinned to the top while the
 * page scrolls. The element owns no content of its own: the header, the
 * filter bar or the action row the owner drops inside it is what sticks.
 *
 * The "is it stuck yet" signal comes from a tiny guarded script that only
 * flips `data-stuck`, so the shadow and the border can appear exactly when
 * the bar floats over the content — and never while it is still in the flow.
 *
 * Owner's four standing rules hold: complete light/dark colour pairs, every
 * size a control, and the sticky offset is a real number so a page with its
 * own top bar can pin below it instead of under it.
 */
$fields = [
    'enabled' => Fields::switch('چسبان شدن هنگام اسکرول', true, 'style'),
    'top' => Fields::number('فاصله از بالای صفحه (پیکسل)', 0, 'style', 0, 400),
    'z_index' => Fields::number('اولویت نمایش (z-index)', 50, 'style', 1, 1000),
    'blur' => Fields::switch('پس‌زمینه نیمه‌شفاف با بلور', false, 'style'),
    'blur_amount' => array_merge(
        Fields::number('شدت بلور (پیکسل)', 12, 'style', 0, 40),
        ['visible_when' => ['key' => 'blur', 'value' => true]]
    ),
    'stuck_shadow' => Fields::switch('سایه هنگام چسبیدن', true, 'style'),
    'bar_bg' => Fields::color('پس‌زمینه', '#ffffff', 'style'),
    'bar_bg_dark' => Fields::color('پس‌زمینه (تیره)', '#0f172a', 'style'),
    'bar_border' => Fields::color('حاشیه پایین هنگام چسبیدن', '#e2e8f0', 'style'),
    'bar_border_dark' => Fields::color('حاشیه پایین هنگام چسبیدن (تیره)', '#334155', 'style'),
    'styles' => Fields::styles(),
];

return [
    'sticky-section' => ComponentBlueprint::make('بخش چسبان', 'عمومی', 'fas fa-thumbtack', 'sticky-section', $fields, [
        'children' => true,
        'description' => 'المانهای داخل این بخش هنگام اسکرول بالای صفحه میمانند؛ برای هدر، نوار فیلتر یا دکمههای اصلی.',
    ]),
];
