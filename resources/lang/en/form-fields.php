<?php

/*
 * English names for the standalone form fields (the «فیلدهای فرم» palette
 * section and the form's own field editor).
 *
 * The Persian names stay in src/Support/FormFieldCatalog.php as the default;
 * this file only overrides them when the application locale is `en`. Any other
 * locale can add resources/lang/<locale>/form-fields.php the same way.
 *
 * palette_group — the palette section that holds every input:* entry
 * groups         — <group key> => section title
 * types          — <field type> => field name
 */

return [
    'palette_group' => 'Form fields',

    // :count is the number of fields in the form currently being edited.
    'fields_count' => ':count fields',

    'groups' => [
        'text' => 'Text & numbers',
        'choice' => 'Choice',
        'date' => 'Date & time',
        'range' => 'Slider',
        'upload' => 'Upload',
        'structure' => 'Structure & security',
    ],

    'types' => [
        'text' => 'Short text',
        'textarea' => 'Long text',
        'email' => 'Email',
        'password' => 'Password',
        'number' => 'Number',
        'tel' => 'Phone',
        'url' => 'URL',
        'search' => 'Search',
        'select' => 'Dropdown',
        'multiselect' => 'Multi-select',
        'radio' => 'Radio button',
        'checkbox' => 'Checkbox',
        'switch' => 'Switch',
        'date' => 'Date (Jalali / Gregorian / Hijri)',
        'daterange' => 'Date range',
        'datetimelocal' => 'Date and time',
        'time' => 'Time',
        'month' => 'Month',
        'week' => 'Week',
        'slider' => 'Single-handle slider',
        'dualslider' => 'Dual-handle slider (min / max)',
        'file' => 'File upload',
        'image' => 'Image upload',
        'heading' => 'Heading / helper text',
        'divider' => 'Divider line',
        'hidden' => 'Hidden field',
        'recaptcha' => 'reCAPTCHA',
        'honeypot' => 'Honeypot (anti-spam)',
    ],
];
