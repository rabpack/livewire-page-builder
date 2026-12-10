<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;

/**
 * Custom code — HTML + CSS + Alpine.js in one element.
 *
 * The owner writes the markup (Tailwind classes allowed), scoped CSS and the
 * Alpine state/methods. Plain JavaScript is deliberately not offered: the
 * Alpine field is injected as the element's own `x-data`, so anything runnable
 * is Alpine by construction — and the HTML field is stripped of `<script>` and
 * native inline handlers before it reaches the page.
 */
$codeFields = Fields::merge(
    [
        'html_code' => array_merge(Fields::textarea('کد HTML', ''), ['rows' => 10, 'mono' => true]),
        'css_code' => array_merge(Fields::textarea('کد CSS', ''), ['rows' => 8, 'mono' => true]),
        'alpine_code' => array_merge(Fields::textarea('کد الپاین (وضعیت و توابع)', ''), ['rows' => 5, 'mono' => true]),
    ],
    ['styles' => Fields::styles()]
);

return [
    'code' => ComponentBlueprint::make('کد سفارشی', 'پیشرفته', 'fas fa-code', 'code', $codeFields),
];
