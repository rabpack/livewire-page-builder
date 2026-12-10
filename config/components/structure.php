<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;

$columnOptions = [];
for ($i = 1; $i <= 12; $i++) {
    $columnOptions[(string) $i] = $i === 12 ? $i.' — تمام عرض' : $i;
}

$rowSpanOptions = [];
for ($i = 1; $i <= 6; $i++) {
    $rowSpanOptions[(string) $i] = $i;
}

$rowColumnsField = Fields::select('تعداد ستون در این دستگاه', $columnOptions, '12', 'content');
$rowColumnsField['ready_columns'] = true;

$rowFields = Fields::merge(
    [
        'columns' => $rowColumnsField,
    ],
    // Field key MUST be `styles`: TailwindCatalog reads $settings['styles'].
    ['styles' => Fields::styles()]
);

$slotOptions = [];
for ($i = 1; $i <= 12; $i++) {
    $slotOptions[(string) $i] = $i === 1 ? '۱ — عادی (پشته)' : $i.' جایگاه کنار هم';
}

$columnFields = Fields::merge(
    [
        'span' => Fields::select('گستره در این دستگاه', $columnOptions, '12', 'content'),
        'row_span' => Fields::select('گستره سطری (row-span)', $rowSpanOptions, '1', 'content'),
        'slots' => Fields::select('تعداد جایگاه المان در این دستگاه', $slotOptions, '1', 'content'),
    ],
    ['styles' => Fields::styles()]
);

// The free canvas is structure only: it has no text/content fields, just the
// board height plus the shared visual styles every element already gets.
$canvasFields = [
    'height' => Fields::number('ارتفاع بوم (پیکسل)', 480, 'style', 120, 4000),
];

// Login gate: its children are only visible after the visitor signs in; for
// guests they are either removed entirely (secure) or blurred and locked.
$loginGateFields = Fields::merge(
    [
        'mode' => array_merge(
            Fields::select('رفتار برای کاربران وارد‌نشده', [
                'hide' => 'کاملاً حذف شود (امن — محتوا اصلاً به مرورگر نمیرسد)',
                'blur' => 'محو شود (blur) و قفل بماند',
            ], 'hide', 'content'),
            ['base_only' => true]
        ),
        'blur_amount' => array_merge(
            Fields::number('شدت محوشدگی (پیکسل)', 10, 'content', 0, 30),
            ['base_only' => true, 'visible_when' => ['key' => 'mode', 'value' => 'blur']]
        ),
        'show_message' => array_merge(
            Fields::switch('نمایش پیام ورود', true, 'content'),
            ['base_only' => true]
        ),
        'message' => array_merge(
            Fields::text('متن پیام', 'برای مشاهده این محتوا باید وارد حساب کاربری خود شوید', 'content'),
            ['base_only' => true]
        ),
        'login_url' => array_merge(
            Fields::text('آدرس صفحه ورود', '', 'content'),
            ['base_only' => true]
        ),
        'login_label' => array_merge(
            Fields::text('متن دکمه ورود', 'ورود به حساب کاربری', 'content'),
            ['base_only' => true]
        ),
    ],
    // Field key MUST be `styles`: TailwindCatalog reads $settings['styles'].
    ['styles' => Fields::styles()]
);

return [
    'canvas' => ComponentBlueprint::make('بوم آزاد', 'ساختار', 'far fa-vector-square', 'canvas', $canvasFields, [
        'variant' => 'canvas',
        'children' => true,
        'free_board' => true,
        'responsive' => 'auto',
        'description' => 'بوم آزاد: هر تعداد المان را در هر نقطه از آن رها کنید؛ هر المان موقعیت، عرض و ترتیب لایهٔ مستقل خودش را دارد و خود بوم فقط استایل‌پذیر است.',
    ]),
    'row' => ComponentBlueprint::make('ردیف گرید', 'ساختار', 'far fa-table', 'row', $rowFields, [
        'variant' => 'row',
        'children' => true,
        'description' => 'چیدمان ستونی بر پایه گرید ۱۲ تایی؛ تعداد ستون را جدا برای موبایل، تبلت، دسکتاپ و نمایش عریض تنظیم کنید و ستونها را داخلش بکشید.',
    ]),
    'column' => ComponentBlueprint::make('ستون گرید', 'ساختار', 'far fa-columns', 'column', $columnFields, [
        'variant' => 'column',
        'children' => true,
        'description' => 'ستون یک ردیف؛ گستره (۱ تا ۱۲) را جدا برای هر دستگاه تعیین کنید و با «تعداد جایگاه» چند المان را کنار هم داخلش بچینید.',
    ]),
    'login-gate' => ComponentBlueprint::make('دروازه ورود', 'ساختار', 'far fa-user-lock', 'login-gate', $loginGateFields, [
        'variant' => 'login-gate',
        'children' => true,
        'description' => 'محتوای داخل این المان فقط برای کاربران وارد‌شده نمایش داده میشود؛ برای وارد‌نشدهها یا کاملاً حذف میشود (امن) یا محو و قفل میماند.',
    ]),
];
