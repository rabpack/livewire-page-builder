<?php

use Elearnac\PageBuilder\Livewire\Components\FormBlock;
use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;

/**
 * Form Builder Component
 * Comprehensive form system with all input types, validation, and submission management
 */

// ── Basic Form Settings ──
$formGeneralFields = Fields::merge(
    [
        'form_id' => Fields::text('شناسه منحصر به فرد فرم', 'form-' . uniqid(), 'content'),
        'submit_label' => Fields::text('متن دکمه ارسال', 'ارسال', 'content'),
        'submit_type' => Fields::select('نوع دکمه ارسال', [
            'submit' => 'ارسال معمولی',
            'ajax' => 'ارسال آجاکس (بدون رفرش)',
        ], 'ajax', 'content'),
        'success_message' => Fields::textarea('پیام موفقیت', 'فرم شما با موفقیت ارسال شد. با تشکر.', 'content'),
        'error_message' => Fields::textarea('پیام خطا', 'خطایی رخ داد. لطفاً دوباره تلاش کنید.', 'content'),
        'redirect_url' => Fields::text('لینک هدایت بعد از ارسال (اختیاری)', '', 'content'),
        'show_recaptcha' => Fields::switch('نمایش reCAPTCHA', false, 'content'),
        'recaptcha_site_key' => array_merge(Fields::text('کلید سایت reCAPTCHA', ''), [
            'visible_when' => ['key' => 'show_recaptcha', 'value' => true],
            'base_only' => true,
        ]),
        'recaptcha_secret_key' => array_merge(Fields::text('کلید مخفی reCAPTCHA', ''), [
            'visible_when' => ['key' => 'show_recaptcha', 'value' => true],
            'base_only' => true,
        ]),
    ],
    ['styles' => Fields::styles()]
);

// ── Form Fields Repeater ──
$formFieldsRepeater = require __DIR__.'/form-fields.php';

// ── Form Submit Button Styles ──
$submitButtonStyles = Fields::merge(
    [
        'submit_text' => Fields::text('متن دکمه', 'ارسال', 'content'),
        'submit_loading_text' => Fields::text('متن در حالت ارسال', 'در حال ارسال...', 'content'),
        'submit_icon' => Fields::icon('آیکون دکمه', 'far fa-paper-plane', 'content'),
        'icon_position' => Fields::select('موقعیت آیکون', [
            'left' => 'چپ متن',
            'right' => 'راست متن',
            'only' => 'فقط آیکون',
        ], 'left', 'style'),
        'submit_width' => Fields::select('عرض دکمه', [
            'auto' => 'خودکار',
            'full' => 'تمام عرض',
            'fit' => 'بر اساس محتوا',
        ], 'auto', 'style'),
    ],
    ['styles' => Fields::styles()]
);

// ── Form Layout ──
$formLayoutFields = [
    'layout' => Fields::select('چیدمان فرم', [
        'vertical' => 'عمودی (فیلدها زیر هم)',
        'horizontal' => 'افقی (برچسب در کنار فیلد)',
        'grid' => 'شبکه‌ای (استفاده از عرض فیلدها)',
        'inline' => 'در یک خط',
    ], 'vertical', 'style'),
    'label_position' => Fields::select('موقعیت برچسب', [
        'top' => 'بالای فیلد',
        'left' => 'چپ فیلد',
        'right' => 'راست فیلد',
        'placeholder' => 'جایگزین placeholder',
        'floating' => 'شناور (Floating label)',
    ], 'top', 'style'),
    'columns' => Fields::number('تعداد ستون‌ها (در حالت شبکه)', 2, 'style', 1, 4),
    'gap' => Fields::number('فاصله بین فیلدها', 16, 'style', 0, 100),
    'field_gap' => Fields::number('فاصله برچسب و فیلد', 8, 'style', 0, 50),
];

return [
    'form' => ComponentBlueprint::make('فرم پیشرفته', 'فرم', 'far fa-window-restore', 'form', Fields::merge(
        $formGeneralFields,
        ['fields' => $formFieldsRepeater],
        $submitButtonStyles,
        $formLayoutFields
    ), [
        'variant' => 'form',
        'description' => 'سازنده فرم کامل با تمام انواع فیلدها، اعتبارسنجی، آپلود، تقویم شمسی/قمری/میلادی، اسلایدرها و مدیریت ارسال‌ها.',
        'class' => FormBlock::class,
        'children' => true,
    ]),
];