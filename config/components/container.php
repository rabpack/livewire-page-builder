<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;

$containerFields = Fields::merge(
    [
        'tag' => Fields::select('تگ HTML (سئو)', [
            'div' => 'div — بلوک',
            'section' => 'section — بخش',
            'article' => 'article — مقاله',
            'aside' => 'aside — کناری',
            'header' => 'header — سربرگ',
            'footer' => 'footer — پابرگ',
            'main' => 'main — محتوای اصلی',
            'nav' => 'nav — ناوبری',
            'figure' => 'figure — تصویر',
            'form' => 'form — فرم',
        ], 'div', 'content'),
        'html_id' => Fields::text('شناسه HTML (برای لنگر و سئو)', '', 'content'),
        'aria_label' => Fields::text('برچسب دسترس‌پذیری (aria-label)', '', 'content'),
        'background_image' => Fields::files('تصویر پس‌زمینه', [], 'content'),
    ],
    // Field key MUST be `styles`: TailwindCatalog reads $settings['styles'].
    ['styles' => Fields::styles()]
);

return [
    'container' => ComponentBlueprint::make('کانتینر', 'ساختار', 'far fa-square', 'container', $containerFields, [
        'variant' => 'container',
        'children' => true,
        'description' => 'بلوک چندمنظوره که میتواند هر المان دیگری را در خود جای دهد و از هر جهت با کلاسهای تیلویند پیکربندی شود.',
    ]),
];
