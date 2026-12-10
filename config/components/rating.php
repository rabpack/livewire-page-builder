<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;
use Elearnac\PageBuilder\Support\RatingPresets;

/**
 * Star rating — a read-only rating of N glyphs, or a live score a
 * signed-in visitor records for a configured target.
 *
 * Everything the owner asked for is a control: how many glyphs, which shape,
 * how the filled and the empty state are drawn (solid / outlined / hidden),
 * the colour of each state in light and dark, and a decimal value with a
 * configurable number of digits. `input_mode` switches the element to the
 * collecting variant, whose target models are declared by the app config.
 *
 * Colour pairs, size presets with a manual override and the behaviour group
 * follow the same layout as the accordion element.
 */
$colorFields = [
    'filled_color' => 'رنگ پرشده',
    'filled_color_dark' => 'رنگ پرشده (تیره)',
    'empty_color' => 'رنگ خالی',
    'empty_color_dark' => 'رنگ خالی (تیره)',
    'value_color' => 'رنگ عدد',
    'value_color_dark' => 'رنگ عدد (تیره)',
    'label_color' => 'رنگ عنوان',
    'label_color_dark' => 'رنگ عنوان (تیره)',
    'border_color' => 'رنگ کادر',
    'border_color_dark' => 'رنگ کادر (تیره)',
];

$colorDefaults = [
    'filled_color' => '#f59e0b', 'filled_color_dark' => '#fbbf24',
    'empty_color' => '#cbd5e1', 'empty_color_dark' => '#475569',
    'value_color' => '#0f172a', 'value_color_dark' => '#f1f5f9',
    'label_color' => '#475569', 'label_color_dark' => '#94a3b8',
    'border_color' => '#e2e8f0', 'border_color_dark' => '#334155',
];

/**
 * "score entry" — the target list comes from the app config, so the package
 * never learns which models exist on the site. Read at require time (the app
 * config file is already loaded by then) with a package-level fallback for a
 * site that has not published its own list yet.
 */
$targetDefinitions = config('page-builder.rating.targets') ?: ['page' => ['label' => 'همین صفحه', 'model' => null]];
$targetOptions = [];
foreach ($targetDefinitions as $targetKey => $definition) {
    $targetOptions[(string) $targetKey] = (string) ($definition['label'] ?? $targetKey);
}
if ($targetOptions === []) {
    $targetOptions = ['page' => 'همین صفحه'];
}

/** The score entry settings only exist while the element actually collects a score. */
$whenCollecting = ['key' => 'input_mode', 'value' => 'input', 'default' => 'display'];

$fields = [
    'input_mode' => Fields::select('حالت المان', [
        'display' => 'نمایش ثابت (بدون ورود کاربر)',
        'input' => 'ورود امتیاز توسط بازدیدکننده',
    ], 'display', 'content') + ['base_only' => true],
    'target' => Fields::select('امتیاز برای چه چیزی ثبت شود', $targetOptions, 'page', 'content')
        + ['base_only' => true, 'visible_when' => $whenCollecting],
    'target_id' => Fields::number('شناسه رکورد هدف (برای «همین صفحه» خالی بگذارید)', 0, 'content', 0, 2000000000)
        + ['base_only' => true, 'visible_when' => $whenCollecting],
    'show_votes' => Fields::switch('نمایش میانگین و تعداد رأی', true, 'content')
        + ['visible_when' => $whenCollecting],
    'allow_change' => Fields::switch('اجازه تغییر امتیاز پس از ثبت', true, 'content')
        + ['visible_when' => $whenCollecting],
    'guest_text' => Fields::text('پیام کاربر واردنشده', 'برای امتیاز دادن وارد حساب خود شوید', 'content')
        + ['visible_when' => $whenCollecting],
    'login_label' => Fields::text('متن دکمه ورود', 'ورود / ثبت نام', 'content')
        + ['visible_when' => $whenCollecting],
    'voted_label' => Fields::text('برچسب امتیاز ثبتشده', 'امتیاز شما', 'content')
        + ['visible_when' => $whenCollecting],
    'rating' => Fields::number('مقدار امتیاز', 4.5, 'content', 0, 100) + ['step' => 0.1],
    'max_stars' => Fields::number('تعداد نمادها', 5, 'content', 1, 50),
    'shape' => Fields::select('شکل نماد', RatingPresets::SHAPES, RatingPresets::DEFAULT_SHAPE, 'content'),
    'full_style' => Fields::select('حالت نمادهای پرشده', RatingPresets::STATES, RatingPresets::DEFAULT_STATE, 'content'),
    'empty_style' => Fields::select('حالت نمادهای خالی', RatingPresets::STATES, RatingPresets::EMPTY_STATE, 'content'),
    'half_fill' => Fields::switch('پر شدن جزئی برای اعشار (مثلاً ۴٫۵ یعنی نیمه پر)', true, 'content'),
    'show_value' => Fields::switch('نمایش عدد امتیاز', true, 'content'),
    'decimal_places' => Fields::number('رقم اعشار عدد', 1, 'content', 0, 3)
        + ['visible_when' => ['key' => 'show_value', 'value' => true, 'default' => true]],
    'show_max' => Fields::switch('نمایش «از کل» کنار عدد (۴٫۵ از ۵)', false, 'content')
        + ['visible_when' => ['key' => 'show_value', 'value' => true, 'default' => true]],
    'value_position' => Fields::select('جایگاه عدد نسبت به نمادها', [
        'end' => 'بعد از نمادها', 'start' => 'قبل از نمادها',
    ], 'end', 'content'),
    'label' => Fields::text('عنوان (اختیاری، مثلاً «امتیاز کاربران»)', '', 'content'),
    'label_position' => Fields::select('جایگاه عنوان', [
        'after' => 'زیر نمادها', 'before' => 'بالای نمادها',
    ], 'after', 'content'),
    'aria_label' => Fields::text('نام دسترسی‌پذیری برای صفحه‌خوان', 'امتیاز', 'content'),
    'size' => Fields::select('اندازه', [
        'xs' => 'خیلی کوچک', 'sm' => 'کوچک', 'md' => 'متوسط (پیش‌فرض)', 'lg' => 'بزرگ', 'xl' => 'خیلی بزرگ',
    ], RatingPresets::DEFAULT_SIZE, 'style'),
    'icon_size' => Fields::number('اندازه دستی نماد (پیکسل) — خالی = از روی اندازه', null, 'style', 0, 160),
    'gap' => Fields::number('فاصله بین نمادها (پیکسل) — خالی = از روی اندازه', null, 'style', 0, 80),
    'value_font_size' => Fields::number('اندازه دستی عدد (پیکسل) — خالی = از روی اندازه', null, 'style', 0, 160),
    'align' => Fields::select('چیدمان افقی', [
        'start' => 'به سمت راست', 'center' => 'وسط‌چین', 'end' => 'به سمت چپ',
    ], 'start', 'style'),
    'padding' => Fields::number('پدینگ داخل کادر (پیکسل)', 0, 'style', 0, 200),
    'radius' => Fields::number('گردی گوشه‌ها (پیکسل)', 10, 'style', 0, 80),
    'border_width' => Fields::number('ضخامت کادر (پیکسل)', 0, 'style', 0, 20),
];

foreach ($colorFields as $key => $label) {
    $fields[$key] = Fields::color($label, $colorDefaults[$key], 'style');
}

$fields['background'] = Fields::color('پس‌زمینه کادر', '', 'style');
$fields['background_dark'] = Fields::color('پس‌زمینه کادر (تیره)', '', 'style');
$fields['styles'] = Fields::styles();

return [
    'rating' => ComponentBlueprint::make('امتیاز ستاره‌ای', 'عمومی', 'fas fa-star', 'rating', $fields, [
        'variant' => 'rating',
        'class' => \Elearnac\PageBuilder\Livewire\Components\RatingBlock::class,
        'description' => 'نمایش امتیاز با هر تعداد نماد، هر شکل و هر رنگی؛ یا ثبت امتیاز بازدیدکننده واردشده برای صفحه، دوره، محصول یا هر مدل دیگری که در کانفیگ تعریف شده است.',
    ]),
];
