<?php

use Elearnac\PageBuilder\Support\Fields;

$fields = Fields::repeater('فیلدهای فرم', [
    // ── Field Type Selector ──
    'type' => Fields::select('نوع فیلد', [
        'text' => 'متن کوتاه (Text)',
        'textarea' => 'متن طولانی (Textarea)',
        'email' => 'ایمیل',
        'password' => 'رمز عبور',
        'number' => 'عدد',
        'tel' => 'تلفن',
        'url' => 'آدرس وب',
        'search' => 'جستجو',
        'select' => 'لیست انتخابی (Select)',
        'multiselect' => 'چند انتخابی (Multi Select)',
        'radio' => 'راديو باتن',
        'checkbox' => 'چک باکس',
        'switch' => 'سویچ',
        'date' => 'انتخاب تاریخ (شمسی/قمری/میلادی)',
        'daterange' => 'بازه تاریخی',
        'datetimelocal' => 'تاریخ و زمان',
        'time' => 'انتخاب زمان',
        'month' => 'انتخاب ماه',
        'week' => 'انتخاب هفته',
        'slider' => 'اسلایدر (Range)',
        'dualslider' => 'اسلایدر دوgriffen (حداقل/حداکثر)',
        'file' => 'آپلود فایل',
        'image' => 'آپلود تصویر',
        'hidden' => 'فیلد مخفی',
        'heading' => 'تیتر/متن راهنما',
        'divider' => 'خط جداکننده',
        'recaptcha' => 'reCAPTCHA',
        'honeypot' => 'فیلد هانی پات (مخفی برای باتها)',
    ], 'text', 'content'),

    // ── Common Field Properties ──
    'name' => Fields::text('نام فیلد (کلید)', '', 'content'),
    'label' => Fields::text('برچسب', '', 'content'),
    'placeholder' => Fields::text('متن.placeholder', '', 'content'),
    'help_text' => Fields::text('متن راهنما (زیر فیلد)', '', 'content'),
    'required' => Fields::switch('اجباری', false, 'content'),
    'disabled' => Fields::switch('غیرفعال', false, 'content'),
    'readonly' => Fields::switch('فقط خواندنی', false, 'content'),
    'default_value' => Fields::text('مقدار پیش‌فرض', '', 'content'),
    'validation' => Fields::textarea('قوانین اعتبارسنجی (Laravel validation)', '', 'content'),
    'width' => Fields::select('عرض فیلد', [
        'full' => 'تمام عرض',
        'half' => 'نصف عرض',
        'third' => 'یک سوم',
        'quarter' => 'یک چهارم',
        'auto' => 'خودکار',
    ], 'full', 'style'),

    // ── Text/Number/Email/Password/etc Options ──
    'min_length' => array_merge(Fields::number('حداقل کاراکتر', 0, 'content', 0, 10000), [
        'visible_when' => ['key' => 'type', 'in' => ['text', 'textarea', 'password', 'search', 'url', 'tel']],
    ]),
    'max_length' => array_merge(Fields::number('حداکثر کاراکتر', 255, 'content', 0, 10000), [
        'visible_when' => ['key' => 'type', 'in' => ['text', 'textarea', 'password', 'search', 'url', 'tel']],
    ]),
    'min_value' => array_merge(Fields::number('حداقل مقدار', 0, 'content', -999999, 999999), [
        'visible_when' => ['key' => 'type', 'in' => ['number', 'slider', 'dualslider']],
    ]),
    'max_value' => array_merge(Fields::number('حداکثر مقدار', 100, 'content', -999999, 999999), [
        'visible_when' => ['key' => 'type', 'in' => ['number', 'slider', 'dualslider']],
    ]),
    'step' => array_merge(Fields::number('قدم (Step)', 1, 'content', 0.01, 1000), [
        'visible_when' => ['key' => 'type', 'in' => ['number', 'slider', 'dualslider']],
    ]),
    'prefix' => array_merge(Fields::text('پیشوند (مثال: تومان)', '', 'content'), [
        'visible_when' => ['key' => 'type', 'in' => ['number', 'slider', 'dualslider']],
    ]),
    'suffix' => array_merge(Fields::text('پسوند (مثال: تومان)', '', 'content'), [
        'visible_when' => ['key' => 'type', 'in' => ['number', 'slider', 'dualslider']],
    ]),

    // ── Select/MultiSelect/Radio/Checkbox Options ──
    'options' => array_merge(Fields::repeater('گزینه‌ها', [
        'value' => Fields::text('مقدار', ''),
        'label' => Fields::text('نمایش', ''),
        'selected' => Fields::switch('پیش‌فرض انتخاب شده', false),
        'disabled' => Fields::switch('غیرفعال', false),
    ], [], 'content'), [
        'visible_when' => ['key' => 'type', 'in' => ['select', 'multiselect', 'radio', 'checkbox']],
    ]),
    'allow_clear' => array_merge(Fields::switch('امکان پاک کردن انتخاب', true, 'content'), [
        'visible_when' => ['key' => 'type', 'in' => ['select', 'multiselect']],
    ]),
    'searchable' => array_merge(Fields::switch('قابل جستجو', true, 'content'), [
        'visible_when' => ['key' => 'type', 'in' => ['select', 'multiselect']],
    ]),
    'max_selections' => array_merge(Fields::number('حداکثر تعداد انتخاب', 0, 'content', 0, 100), [
        'visible_when' => ['key' => 'type', 'value' => 'multiselect'],
    ]),
    'option_layout' => array_merge(Fields::select('چیدمان گزینه‌ها', [
        'vertical' => 'عمودی',
        'horizontal' => 'افقی',
        'grid' => 'شبکه‌ای',
    ], 'vertical', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['radio', 'checkbox']],
    ]),
    'inline' => array_merge(Fields::switch('در یک خط (اینلاین)', false, 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['radio', 'checkbox']],
    ]),

    // ── Switch Options ──
    'switch_size' => array_merge(Fields::select('اندازه سوئیچ', [
        'sm' => 'کوچک',
        'md' => 'متوسط',
        'lg' => 'بزرگ',
    ], 'md', 'style'), [
        'visible_when' => ['key' => 'type', 'value' => 'switch'],
    ]),
    'switch_color' => array_merge(Fields::color('رنگ فعال', '#18b7a5', 'style'), [
        'visible_when' => ['key' => 'type', 'value' => 'switch'],
    ]),
    'switch_color_dark' => array_merge(Fields::color('رنگ فعال (تاریک)', '#14b8a6', 'style'), [
        'visible_when' => ['key' => 'type', 'value' => 'switch'],
    ]),
    'on_label' => array_merge(Fields::text('برچسب فعال', 'بله', 'content'), [
        'visible_when' => ['key' => 'type', 'value' => 'switch'],
    ]),
    'off_label' => array_merge(Fields::text('برچسب غیرفعال', 'خیر', 'content'), [
        'visible_when' => ['key' => 'type', 'value' => 'switch'],
    ]),

    // ── Date/Time Picker Options ──
    'date_type' => array_merge(Fields::select('نوع تقویم', [
        'jalali' => 'شمسی (خورشیدی)',
        'gregorian' => 'میلادی',
        'hijri' => 'قمری (هجری)',
    ], 'jalali', 'content'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'time', 'month', 'week']],
    ]),
    'date_mode' => array_merge(Fields::select('حالت انتخاب', [
        'single' => 'تک تاریخ',
        'range' => 'بازه تاریخ',
        'multiple' => 'چند تاریخ (غیر متوالی)',
        'multiple_range' => 'چند بازه',
    ], 'single', 'content'), [
        'visible_when' => ['key' => 'type', 'value' => 'date'],
    ]),
    'show_time' => array_merge(Fields::switch('نمایش زمان', false, 'content'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange']],
    ]),
    'time_format' => array_merge(Fields::select('فرمت زمان', [
        '24' => '24 ساعته',
        '12' => '12 ساعته (AM/PM)',
    ], '24', 'content'), [
        'visible_when' => ['key' => 'show_time', 'value' => true],
    ]),
    'min_date' => array_merge(Fields::text('حداقل تاریخ (YYYY/MM/DD)', '', 'content'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal']],
    ]),
    'max_date' => array_merge(Fields::text('حداکثر تاریخ (YYYY/MM/DD)', '', 'content'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal']],
    ]),
    'disabled_dates' => array_merge(Fields::textarea('تاریخهای غیرفعال (جدا شده با کاما)', '', 'content'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange']],
    ]),
    'disabled_days' => array_merge(Fields::select('روزهای هفته غیرفعال', [
        '' => 'هیچکدام',
        '0' => 'یکشنبه',
        '1' => 'دوشنبه',
        '2' => 'سه‌شنبه',
        '3' => 'چهارشنبه',
        '4' => 'پنج‌شنبه',
        '5' => 'جمعه',
        '6' => 'شنبه',
        '0,6' => 'آخر هفته (جمعه، شنبه)',
        '1,2,3,4,5' => 'روزهای هفته',
    ], '', 'content'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange']],
    ]),
    'locale' => array_merge(Fields::select('زبان تقویم', [
        'fa' => 'فارسی',
        'en' => 'انگلیسی',
        'ar' => 'عربی',
    ], 'fa', 'content'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'time', 'month', 'week']],
    ]),
    'first_day_of_week' => array_merge(Fields::number('اولین روز هفته (0=یکشنبه)', 6, 'content', 0, 6), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'month', 'week']],
    ]),
    'show_week_numbers' => array_merge(Fields::switch('نمایش شماره هفته', false, 'content'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'month']],
    ]),
    'today_button' => array_merge(Fields::switch('دکمه امروز', true, 'content'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange']],
    ]),
    'clear_button' => array_merge(Fields::switch('دکمه پاک کردن', true, 'content'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange']],
    ]),
    'range_separator' => array_merge(Fields::text('جداکننده بازه', ' تا ', 'content'), [
        'visible_when' => ['key' => 'type', 'value' => 'daterange'],
    ]),
    'picker_position' => array_merge(Fields::select('موقعیت نمایش', [
        'auto' => 'خودکار',
        'bottom' => 'پایین',
        'top' => 'بالا',
        'left' => 'چپ',
        'right' => 'راست',
    ], 'auto', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal']],
    ]),
    'picker_theme' => array_merge(Fields::select('تم تقویم', [
        'light' => 'روشن',
        'dark' => 'تاریک',
        'auto' => 'هماهنگ با سیستم',
    ], 'auto', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'time', 'month', 'week']],
    ]),
    'rtl' => array_merge(Fields::switch('جهت RTL', true, 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'time', 'month', 'week']],
    ]),
    'picker_z_index' => array_merge(Fields::number('Z-Index تقویم', 9999, 'style', 100, 99999), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'time', 'month', 'week']],
    ]),
    'show_persian_digits' => array_merge(Fields::switch('نمایش ارقام فارسی', true, 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'time', 'month', 'week']],
    ]),
    'highlight_holidays' => array_merge(Fields::switch('برجسته کردن تعطیلات', true, 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'month']],
        'base_only' => true,
    ]),
    'holiday_color' => array_merge(Fields::color('رنگ تعطیلات', '#ef4444', 'style'), [
        'visible_when' => ['key' => 'highlight_holidays', 'value' => true],
        'base_only' => true,
    ]),
    'enable_time_picker' => array_merge(Fields::switch('انتخاب دقیق زمان', true, 'content'), [
        'visible_when' => ['key' => 'type', 'value' => 'datetimelocal'],
    ]),
    'time_step' => array_merge(Fields::number('فاصله زمانی (دقیقه)', 15, 'content', 1, 60), [
        'visible_when' => ['key' => 'enable_time_picker', 'value' => true],
        'base_only' => true,
    ]),
    'time_min' => array_merge(Fields::text('حداقل زمان (HH:MM)', '00:00', 'content'), [
        'visible_when' => ['key' => 'enable_time_picker', 'value' => true],
        'base_only' => true,
    ]),
    'time_max' => array_merge(Fields::text('حداکثر زمان (HH:MM)', '23:59', 'content'), [
        'visible_when' => ['key' => 'enable_time_picker', 'value' => true],
        'base_only' => true,
    ]),
    'time_24hr' => array_merge(Fields::switch('فرمت ۲۴ ساعته', true, 'content'), [
        'visible_when' => ['key' => 'enable_time_picker', 'value' => true],
        'base_only' => true,
    ]),

    // ── Slider Options ──
    'slider_tooltip' => array_merge(Fields::select('نحوه نمایش مقدار', [
        'always' => 'همیشه',
        'hover' => 'در هاور',
        'never' => 'نمایش نده',
    ], 'always', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['slider', 'dualslider']],
    ]),
    'slider_ticks' => array_merge(Fields::switch('نمایش نشانه‌ها (Ticks)', false, 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['slider', 'dualslider']],
    ]),
    'slider_tick_step' => array_merge(Fields::number('فاصله نشانه‌ها', 10, 'style', 1, 100), [
        'visible_when' => ['key' => 'slider_ticks', 'value' => true],
    ]),
    'slider_color' => array_merge(Fields::color('رنگ اسلایدر', '#18b7a5', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['slider', 'dualslider']],
    ]),
    'slider_color_dark' => array_merge(Fields::color('رنگ اسلایدر (تاریک)', '#14b8a6', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['slider', 'dualslider']],
    ]),
    'slider_track_color' => array_merge(Fields::color('رنگ تراک', '#e2e8f0', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['slider', 'dualslider']],
    ]),
    'slider_thumb_size' => array_merge(Fields::number('اندازه دستگیره', 18, 'style', 10, 40), [
        'visible_when' => ['key' => 'type', 'in' => ['slider', 'dualslider']],
    ]),
    'slider_thumb_border' => array_merge(Fields::number('ضخامت حاشیه دستگیره', 2, 'style', 0, 10), [
        'visible_when' => ['key' => 'type', 'in' => ['slider', 'dualslider']],
    ]),
    'dual_min_label' => array_merge(Fields::text('برچسب حداقل', 'حداقل', 'content'), [
        'visible_when' => ['key' => 'type', 'value' => 'dualslider'],
    ]),
    'dual_max_label' => array_merge(Fields::text('برچسب حداکثر', 'حداکثر', 'content'), [
        'visible_when' => ['key' => 'type', 'value' => 'dualslider'],
    ]),
    'dual_values_display' => array_merge(Fields::select('نمایش مقادیر', [
        'both' => 'هر دو',
        'min' => 'فقط حداقل',
        'max' => 'فقط حداکثر',
        'none' => 'هیچکدام',
    ], 'both', 'style'), [
        'visible_when' => ['key' => 'type', 'value' => 'dualslider'],
    ]),

    // ── File/Image Upload Options ──
    'accept' => array_merge(Fields::text('انواع فایل مجاز (MIME)', 'image/*,application/pdf', 'content'), [
        'visible_when' => ['key' => 'type', 'in' => ['file', 'image']],
    ]),
    'max_file_size' => array_merge(Fields::number('حداکثر حجم (مگابایت)', 10, 'content', 1, 1000), [
        'visible_when' => ['key' => 'type', 'in' => ['file', 'image']],
    ]),
    'multiple_files' => array_merge(Fields::switch('چند فایل', false, 'content'), [
        'visible_when' => ['key' => 'type', 'in' => ['file', 'image']],
    ]),
    'max_files' => array_merge(Fields::number('حداکثر تعداد فایل', 5, 'content', 1, 50), [
        'visible_when' => ['key' => 'multiple_files', 'value' => true],
    ]),
    'upload_dir' => array_merge(Fields::text('پوشه آپلود', 'form-uploads', 'content'), [
        'visible_when' => ['key' => 'type', 'in' => ['file', 'image']],
    ]),
    'image_preview' => array_merge(Fields::switch('پیش‌نمایش تصویر', true, 'style'), [
        'visible_when' => ['key' => 'type', 'value' => 'image'],
    ]),
    'image_crop' => array_merge(Fields::switch('قابلیت برش تصویر', false, 'content'), [
        'visible_when' => ['key' => 'type', 'value' => 'image'],
    ]),
    'image_aspect_ratio' => array_merge(Fields::select('نسبت ابعاد برش', [
        'free' => 'آزاد',
        '1:1' => 'مربع',
        '16:9' => 'واید',
        '4:3' => 'استاندارد',
        '3:2' => 'عکاسی',
    ], 'free', 'content'), [
        'visible_when' => ['key' => 'image_crop', 'value' => true],
    ]),

    // ── Heading/Divider Options ──
    'heading_level' => array_merge(Fields::select('سطح تیتر', [
        'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6', 'p' => 'پاراگراف',
    ], 'h3', 'style'), [
        'visible_when' => ['key' => 'type', 'value' => 'heading'],
    ]),
    'divider_style' => array_merge(Fields::select('استایل خط', [
        'solid' => 'خط مستقیم',
        'dashed' => 'خط چین',
        'dotted' => 'خط نقطه‌چین',
        'double' => 'خط دوگانه',
        'gradient' => 'گرادیان',
    ], 'solid', 'style'), [
        'visible_when' => ['key' => 'type', 'value' => 'divider'],
    ]),
    'divider_color' => array_merge(Fields::color('رنگ خط', '#e2e8f0', 'style'), [
        'visible_when' => ['key' => 'type', 'value' => 'divider'],
    ]),
    'divider_thickness' => array_merge(Fields::number('ضخامت خط', 1, 'style', 1, 10), [
        'visible_when' => ['key' => 'type', 'value' => 'divider'],
    ]),
    'divider_width' => array_merge(Fields::select('عرض خط', [
        'full' => 'تمام عرض',
        'half' => 'نصف',
        'quarter' => 'یک چهارم',
        'custom' => 'سفارشی',
    ], 'full', 'style'), [
        'visible_when' => ['key' => 'type', 'value' => 'divider'],
    ]),
    'divider_custom_width' => array_merge(Fields::text('عرض سفارشی (پیکسل یا %)', '200px', 'style'), [
        'visible_when' => ['key' => 'divider_width', 'value' => 'custom'],
    ]),

    // ── Switch Appearance ──
    'switch_thumb_color' => array_merge(Fields::color('رنگ دکمه کشویی', '#ffffff', 'style'), [
        'visible_when' => ['key' => 'type', 'value' => 'switch'],
    ]),
    'switch_label_color' => array_merge(Fields::color('رنگ متن کنار کلید', '', 'style'), [
        'visible_when' => ['key' => 'type', 'value' => 'switch'],
    ]),

    // ── Slider Appearance ──
    'slider_thumb_color' => array_merge(Fields::color('رنگ دستگیره', '', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['slider', 'dualslider']],
    ]),
    'slider_thumb_border_color' => array_merge(Fields::color('رنگ حاشیه دستگیره', '#ffffff', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['slider', 'dualslider']],
    ]),
    'slider_label_color' => array_merge(Fields::color('رنگ عنوان اسلایدر', '', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['slider', 'dualslider']],
    ]),
    'slider_label_size' => array_merge(Fields::number('اندازه فونت عنوان (px)', 0, 'style', 0, 40), [
        'visible_when' => ['key' => 'type', 'in' => ['slider', 'dualslider']],
    ]),
    'slider_value_color' => array_merge(Fields::color('رنگ مقدار عددی', '', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['slider', 'dualslider']],
    ]),
    'slider_value_size' => array_merge(Fields::number('اندازه فونت مقدار (px)', 0, 'style', 0, 40), [
        'visible_when' => ['key' => 'type', 'in' => ['slider', 'dualslider']],
    ]),

    // ── Date & Time Picker Appearance ──
    'dp_background' => array_merge(Fields::color('رنگ پس‌زمینه تقویم', '#ffffff', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'time', 'month', 'week']],
    ]),
    'dp_text' => array_merge(Fields::color('رنگ اعداد تقویم', '#0f172a', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'time', 'month', 'week']],
    ]),
    'dp_border' => array_merge(Fields::color('رنگ کادر تقویم', '#e2e8f0', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'time', 'month', 'week']],
    ]),
    'dp_radius' => array_merge(Fields::number('گردی گوشه‌های تقویم (px)', 12, 'style', 0, 40), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'time', 'month', 'week']],
    ]),
    'dp_header_bg' => array_merge(Fields::color('رنگ نوار ماه و سال', '', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'month', 'week']],
    ]),
    'dp_header_text' => array_merge(Fields::color('رنگ متن ماه و سال', '', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'month', 'week']],
    ]),
    'dp_weekday_color' => array_merge(Fields::color('رنگ روزهای هفته', '#64748b', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'month', 'week']],
    ]),
    'dp_selected_bg' => array_merge(Fields::color('رنگ پس‌زمینه روز انتخاب‌شده', '#18b7a5', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'month', 'week']],
    ]),
    'dp_selected_text' => array_merge(Fields::color('رنگ متن روز انتخاب‌شده', '#ffffff', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'month', 'week']],
    ]),
    'dp_hover_bg' => array_merge(Fields::color('رنگ پس‌زمینه روز هنگام رفتن موس', '#e2e8f0', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'month', 'week']],
    ]),
    'dp_today_bg' => array_merge(Fields::color('رنگ پس‌زمینه روز امروز', '#f1f5f9', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'month', 'week']],
    ]),
    'dp_disabled_text' => array_merge(Fields::color('رنگ روزهای غیرفعال', '#cbd5e1', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'month', 'week']],
    ]),
    'dp_nav_color' => array_merge(Fields::color('رنگ دکمه‌های قبلی و بعدی', '#64748b', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'month', 'week']],
    ]),
    'time_background' => array_merge(Fields::color('رنگ پس‌زمینه انتخاب ساعت', '#ffffff', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'time']],
    ]),
    'time_text' => array_merge(Fields::color('رنگ متن انتخاب ساعت', '#0f172a', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'time']],
    ]),
    'time_border' => array_merge(Fields::color('رنگ کادر انتخاب ساعت', '#e2e8f0', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'time']],
    ]),
    'time_input_bg' => array_merge(Fields::color('رنگ پس‌زمینه کادر ساعت', '#f8fafc', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'time']],
    ]),
    'time_input_text' => array_merge(Fields::color('رنگ متن کادر ساعت', '#0f172a', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'time']],
    ]),
    'time_btn_bg' => array_merge(Fields::color('رنگ پس‌زمینه دکمه‌های تقویم', '#18b7a5', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'time']],
    ]),
    'time_btn_text' => array_merge(Fields::color('رنگ متن دکمه‌های تقویم', '#ffffff', 'style'), [
        'visible_when' => ['key' => 'type', 'in' => ['date', 'daterange', 'datetimelocal', 'time']],
    ]),

    // ── Styles per Field ──
    'field_styles' => Fields::styles('استایل فیلد', 'style'),
], [], 'content');

$fields['editor'] = 'form_fields';

// A form field is content, not a per-screen style: its type, name and options
// must stay identical on every device, so the editor never writes them into
// the responsive override tree.
foreach (array_keys($fields['subfields'] ?? []) as $key) {
    $fields['subfields'][$key] = array_merge(['base_only' => true], (array) $fields['subfields'][$key]);
}

return $fields;
