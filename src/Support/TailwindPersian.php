<?php

namespace Elearnac\PageBuilder\Support;

/**
 * Persian labels for every Tailwind token shown to a non-technical user.
 *
 * The editor never shows a raw class name; it shows these labels. The stored
 * value stays the exact Tailwind token, and TailwindCatalog turns it into a
 * class on the container tag — the user never types class syntax.
 */
final class TailwindPersian
{
    /** keyword value => Persian label, keyed by property. */
    public const KEYWORD_LABELS = [
        'display' => ['block' => 'بلوک', 'inline' => 'درون‌خط', 'inline-block' => 'درون‌خط بلوکی', 'flex' => 'فلکس', 'inline-flex' => 'فلکس درون‌خط', 'grid' => 'گرید', 'inline-grid' => 'گرید درون‌خط', 'table' => 'جدول', 'inline-table' => 'جدول درون‌خط', 'table-row' => 'سطر جدول', 'table-cell' => 'سلول جدول', 'table-caption' => 'عنوان جدول', 'flow-root' => 'بلوک جریان', 'contents' => 'فقط محتوا', 'list-item' => 'آیتم لیست', 'hidden' => 'مخفی'],
        'position' => ['static' => 'ثابت', 'relative' => 'نسبی', 'absolute' => 'مطلق', 'fixed' => 'چسبان', 'sticky' => 'چسبنده'],
        'overflow' => ['visible' => 'نمایان', 'hidden' => 'مخفی', 'clip' => 'بریده', 'auto' => 'خودکار', 'scroll' => 'اسکرول'],
        'overflow_x' => ['visible' => 'نمایان', 'hidden' => 'مخفی', 'clip' => 'بریده', 'auto' => 'خودکار', 'scroll' => 'اسکرول'],
        'overflow_y' => ['visible' => 'نمایان', 'hidden' => 'مخفی', 'clip' => 'بریده', 'auto' => 'خودکار', 'scroll' => 'اسکرول'],
        'visibility' => ['visible' => 'نمایان', 'hidden' => 'مخفی', 'collapse' => 'جمع‌شده'],
        'float' => ['left' => 'چپ', 'right' => 'راست', 'none' => 'بدون'],
        'clear' => ['left' => 'چپ', 'right' => 'راست', 'both' => 'هر دو', 'none' => 'بدون'],
        'isolation' => ['auto' => 'خودکار', 'isolate' => 'ایزوله'],
        'flex_direction' => ['row' => 'افقی', 'column' => 'عمودی', 'row-reverse' => 'افقی معکوس', 'column-reverse' => 'عمودی معکوس'],
        'flex_wrap' => ['nowrap' => 'بدون شکست', 'wrap' => 'شکست', 'wrap-reverse' => 'شکست معکوس'],
        'justify_content' => ['flex-start' => 'شروع', 'flex-end' => 'انتها', 'start' => 'شروع', 'end' => 'انتها', 'center' => 'وسط', 'space-between' => 'فاصله بین', 'space-around' => 'فاصله اطراف', 'space-evenly' => 'فاصله یکسان', 'stretch' => 'کشش', 'normal' => 'معمولی'],
        'justify_items' => ['start' => 'شروع', 'end' => 'انتها', 'center' => 'وسط', 'stretch' => 'کشش', 'normal' => 'معمولی'],
        'align_items' => ['flex-start' => 'شروع', 'flex-end' => 'انتها', 'start' => 'شروع', 'end' => 'انتها', 'center' => 'وسط', 'stretch' => 'کشش', 'baseline' => 'خط کرسی'],
        'align_self' => ['auto' => 'خودکار', 'flex-start' => 'شروع', 'flex-end' => 'انتها', 'start' => 'شروع', 'end' => 'انتها', 'center' => 'وسط', 'stretch' => 'کشش', 'baseline' => 'خط کرسی'],
        'align_content' => ['flex-start' => 'شروع', 'flex-end' => 'انتها', 'start' => 'شروع', 'end' => 'انتها', 'center' => 'وسط', 'space-between' => 'فاصله بین', 'space-around' => 'فاصله اطراف', 'space-evenly' => 'فاصله یکسان', 'stretch' => 'کشش', 'normal' => 'معمولی'],
        'grid_auto_flow' => ['row' => 'سطری', 'col' => 'ستونی', 'dense' => 'متراکم', 'row-dense' => 'سطری متراکم', 'col-dense' => 'ستونی متراکم'],
        'text_align' => ['left' => 'چپ', 'center' => 'وسط', 'right' => 'راست', 'justify' => 'تراز', 'start' => 'شروع', 'end' => 'انتها'],
        'text_transform' => ['none' => 'بدون', 'uppercase' => 'حروف بزرگ', 'lowercase' => 'حروف کوچک', 'capitalize' => 'حرف اول بزرگ'],
        'text_decoration' => ['none' => 'بدون', 'underline' => 'زیرخط', 'line-through' => 'خط‌خورده', 'overline' => 'خط‌رو'],
        'text_overflow' => ['ellipsis' => 'سه‌نقطه', 'clip' => 'بریده'],
        'white_space' => ['normal' => 'معمولی', 'nowrap' => 'بدون شکست', 'pre' => 'پیش‌فرمت', 'pre-line' => 'شکست خط', 'pre-wrap' => 'شکست + فضا'],
        'word_break' => ['normal' => 'معمولی', 'words' => 'شکست کلمه'],
        'list_style' => ['none' => 'بدون', 'disc' => 'نقطه', 'decimal' => 'عدد'],
        'background_size' => ['auto' => 'خودکار', 'cover' => 'پوشاندن', 'contain' => 'دربرگرفتن'],
        'background_position' => ['center' => 'وسط', 'top' => 'بالا', 'right' => 'راست', 'bottom' => 'پایین', 'left' => 'چپ'],
        'background_repeat' => ['repeat' => 'تکرار', 'no-repeat' => 'بدون تکرار', 'repeat-x' => 'تکرار افقی', 'repeat-y' => 'تکرار عمودی', 'repeat-round' => 'تکرار گرد', 'repeat-space' => 'تکرار با فاصله'],
        'background_attachment' => ['fixed' => 'چسبان', 'local' => 'محلی', 'scroll' => 'اسکرول'],
        'background_clip' => ['border' => 'حاشیه', 'padding' => 'فاصله داخلی', 'content' => 'محتوا', 'text' => 'متن'],
        'background_origin' => ['border' => 'حاشیه', 'padding' => 'فاصله داخلی', 'content' => 'محتوا'],
        'background_blend_mode' => ['normal' => 'معمولی', 'multiply' => 'ضرب', 'screen' => 'روشن', 'overlay' => 'همپوشانی', 'darken' => 'تیره', 'lighten' => 'روشن', 'color-dodge' => 'رنگ روشن', 'color-burn' => 'رنگ سوزی', 'hard-light' => 'نور سخت', 'soft-light' => 'نور نرم', 'difference' => 'تفاوت', 'exclusion' => 'استثنا', 'hue' => 'فام', 'saturation' => 'اشباع', 'color' => 'رنگ', 'luminosity' => 'درخشش'],
        'mix_blend_mode' => ['normal' => 'معمولی', 'multiply' => 'ضرب', 'screen' => 'روشن', 'overlay' => 'همپوشانی', 'darken' => 'تیره', 'lighten' => 'روشن', 'color-dodge' => 'رنگ روشن', 'color-burn' => 'رنگ سوزی', 'hard-light' => 'نور سخت', 'soft-light' => 'نور نرم', 'difference' => 'تفاوت', 'exclusion' => 'استثنا', 'hue' => 'فام', 'saturation' => 'اشباع', 'color' => 'رنگ', 'luminosity' => 'درخشش'],
        'border_style' => ['solid' => 'یکدست', 'dashed' => 'خط‌چین', 'dotted' => 'نقطه‌چین', 'double' => 'دوخط', 'none' => 'بدون', 'groove' => 'حفره', 'ridge' => 'برجسته', 'inset' => 'داخلی', 'outset' => 'بیرونی'],
        'outline_style' => ['none' => 'بدون', 'solid' => 'یکدست', 'dashed' => 'خط‌چین', 'dotted' => 'نقطه‌چین', 'double' => 'دوخط', 'hidden' => 'مخفی'],
        'font_style' => ['italic' => 'مورب', 'normal' => 'معمولی'],
        'transform_origin' => ['center' => 'وسط', 'top' => 'بالا', 'right' => 'راست', 'bottom' => 'پایین', 'left' => 'چپ', 'top-left' => 'بالا-چپ', 'top-right' => 'بالا-راست', 'bottom-left' => 'پایین-چپ', 'bottom-right' => 'پایین-راست'],
        'transition_property' => ['none' => 'بدون', 'all' => 'همه', 'colors' => 'رنگ‌ها', 'opacity' => 'شفافیت', 'shadow' => 'سایه', 'transform' => 'تبدیل', 'border-color' => 'رنگ حاشیه', 'background-color' => 'رنگ پس‌زمینه', 'fill' => 'رنگ پر', 'stroke' => 'رنگ خط'],
        'pointer_events' => ['none' => 'بدون', 'auto' => 'خودکار'],
        'user_select' => ['none' => 'بدون', 'text' => 'متن', 'all' => 'همه', 'auto' => 'خودکار'],
        'resize' => ['none' => 'بدون', 'y' => 'عمودی', 'x' => 'افقی', 'both' => 'هر دو'],
        'scroll_behavior' => ['auto' => 'خودکار', 'smooth' => 'نرم'],
        'touch_action' => ['auto' => 'خودکار', 'none' => 'بدون', 'pan-x' => 'حرکت افقی', 'pan-y' => 'حرکت عمودی', 'pinch-zoom' => 'زوم پینچ', 'manipulation' => 'دست‌کاری'],
        'flex' => ['1' => '۱ (رشد مساوی)', 'auto' => 'خودکار', 'initial' => 'اولیه', 'none' => 'بدون'],
        'border_collapse' => ['collapse' => 'ادغام', 'separate' => 'جدا'],
        'table_layout' => ['auto' => 'خودکار', 'fixed' => 'ثابت'],
        'scroll_snap_align' => ['none' => 'بدون', 'start' => 'شروع', 'end' => 'انتها', 'center' => 'وسط'],
        'scroll_snap_stop' => ['normal' => 'معمولی', 'always' => 'همیشه'],
        'scroll_snap_type' => ['none' => 'بدون', 'x' => 'افقی', 'y' => 'عمودی', 'both' => 'هر دو'],
        'overscroll' => ['auto' => 'خودکار', 'contain' => 'دربرداشت', 'none' => 'بدون'],
        'overscroll_x' => ['auto' => 'خودکار', 'contain' => 'دربرداشت', 'none' => 'بدون'],
        'overscroll_y' => ['auto' => 'خودکار', 'contain' => 'دربرداشت', 'none' => 'بدون'],
        'object_fit' => ['contain' => 'دربرگرفتن', 'cover' => 'پوشاندن', 'fill' => 'پر', 'none' => 'بدون', 'scale-down' => 'کوچک‌سازی'],
        'object_position' => ['center' => 'وسط', 'top' => 'بالا', 'right' => 'راست', 'bottom' => 'پایین', 'left' => 'چپ'],
        'appearance' => ['none' => 'بدون', 'auto' => 'خودکار'],
        'hyphens' => ['none' => 'بدون', 'manual' => 'دستی', 'auto' => 'خودکار'],
        'text_wrap' => ['wrap' => 'شکست', 'nowrap' => 'بدون شکست', 'balance' => 'متوازن', 'pretty' => 'زیبا'],
        'will_change' => ['auto' => 'خودکار', 'scroll-position' => 'موقعیت اسکرول', 'contents' => 'محتوا', 'transform' => 'تبدیل'],
    ];

    /** shared scale token => Persian label (applied to any scale property). */
    public const TOKEN_LABELS = [
        'auto' => 'خودکار', 'full' => 'کامل', 'screen' => 'صفحه', 'none' => 'بدون',
        'min' => 'حداقل', 'max' => 'حداکثر', 'fit' => 'جاگیر', 'prose' => 'متن پرسر',
        'px' => 'یک پیکسل', '0' => '۰', 'DEFAULT' => 'پیش‌فرض',
        'square' => 'مربع', 'video' => 'ویدیو', '1/2' => 'نیم', '1/3' => 'یک‌سوم', '2/3' => 'دو‌سوم',
        '1/4' => 'یک‌چهارم', '3/4' => 'سه‌چهارم', '1/5' => 'یک‌پنجم', '2/5' => 'دو‌پنجم',
        '3/5' => 'سه‌پنجم', '4/5' => 'چهار‌پنجم', '1/6' => 'یک‌ششم', '5/6' => 'پنج‌ششم',
        '1/12' => 'یک‌دوازدهم', '11/12' => 'یازده‌دوازدهم',
        'left' => 'چپ', 'right' => 'راست', 'center' => 'وسط', 'top' => 'بالا', 'bottom' => 'پایین',
        'start' => 'شروع', 'end' => 'انتها', 'first' => 'اول', 'last' => 'آخر',
        'xs' => 'خیلی کوچک', 'sm' => 'کوچک', 'md' => 'متوسط', 'lg' => 'بزرگ', 'xl' => 'خیلی بزرگ',
        '2xl' => 'بزرگ‌تر', '3xl' => 'خیلی بزرگ‌تر', '4xl' => 'بسیار بزرگ', '5xl' => 'بسیار بزرگ‌تر',
        '6xl' => 'غول‌پیکر', '7xl' => 'غول‌پیکری', '8xl' => 'غول‌پیکرتر', '9xl' => 'غول‌پیکرترین',
        'linear' => 'خطی', 'in' => 'ورود', 'out' => 'خروج', 'in-out' => 'ورود-خروج',
        'sans' => 'بدون سریف', 'serif' => 'سریف', 'mono' => 'تک‌فاصله',
        'thin' => 'نازک', 'extralight' => 'خیلی نازک', 'light' => 'سبک', 'normal' => 'معمولی',
        'medium' => 'متوسط', 'semibold' => 'نیمه‌ضخیم', 'bold' => 'ضخیم', 'extrabold' => 'خیلی ضخیم', 'black' => 'سیاه',
        'tighter' => 'خیلی فشرده', 'tight' => 'فشرده', 'wide' => 'گشاد', 'wider' => 'گشادتر', 'widest' => 'گشادترین',
        'loose' => 'باز', 'snug' => 'جمع', 'relaxed' => 'راحت',
        'all-scroll' => 'اسکرول همه', 'col-resize' => 'اندازه ستون', 'row-resize' => 'اندازه سطر',
        'grab' => 'برداشتن', 'grabbing' => 'در حال برداشتن', 'crosshair' => 'نشانه', 'move' => 'جابه‌جایی',
        'help' => 'راهنما', 'not-allowed' => 'ممنوع', 'pointer' => 'اشاره', 'wait' => 'انتظار',
        'progress' => 'در حال پیشرفت', 'cell' => 'سلول', 'copy' => 'کپی', 'alias' => 'نام مستعار',
        'no-drop' => 'بدون رها', 'zoom-in' => 'زوم ورود', 'zoom-out' => 'زوم خروج', 'text' => 'متن',
    ];

    /** Tailwind colour family => Persian name. */
    public const FAMILY_LABELS = [
        'slate' => 'خاکی', 'gray' => 'خاکستری', 'zinc' => 'روی', 'neutral' => 'خنثی', 'stone' => 'سنگی',
        'red' => 'قرمز', 'orange' => 'نارنجی', 'amber' => 'کهربایی', 'yellow' => 'زرد', 'lime' => 'لیمویی',
        'green' => 'سبز', 'emerald' => 'زمردی', 'teal' => 'فیروزه‌ای', 'cyan' => 'فیروزه', 'sky' => 'آسمانی',
        'blue' => 'آبی', 'indigo' => 'نیلی', 'violet' => 'بنفش‌نیلی', 'purple' => 'بنفش', 'fuchsia' => 'ارغوانی',
        'pink' => 'صورتی', 'rose' => 'گل‌های روز',
        'transparent' => 'شفاف', 'current' => 'رنگ متن', 'inherit' => 'ارث‌بری', 'black' => 'مشکی', 'white' => 'سفید',
    ];

    public static function keyword(string $key, string $value, string $fallback): string
    {
        return self::KEYWORD_LABELS[$key][$value] ?? $fallback;
    }

    public static function token(string $value, string $fallback): string
    {
        return self::TOKEN_LABELS[$value] ?? $fallback;
    }

    public static function family(string $name): string
    {
        return self::FAMILY_LABELS[$name] ?? $name;
    }
}
