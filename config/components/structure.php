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

return [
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
];
