<?php

namespace Elearnac\PageBuilder\Support;

/**
 * The single source of truth for the form-builder palette: which field types
 * exist, how they are grouped and which defaults a freshly created field gets.
 *
 * Runtime validation/rendering still reads FormSchema, so a field created here
 * and a field stored by hand behave identically.
 *
 * Only the display strings are localized (the keys never are — validation and
 * rendering match on the type key): Persian is the built-in default and
 * resources/lang/<locale>/form-fields.php overrides it for other languages.
 */
final class FormFieldCatalog
{
    /**
     * @return array<string, array{label: string, icon: string, types: array<string, string>}>
     */
    public static function groups(): array
    {
        $groups = [
            'text' => [
                'label' => 'متن و عدد',
                'icon' => 'far fa-font',
                'types' => [
                    'text' => 'متن کوتاه',
                    'textarea' => 'متن طولانی',
                    'email' => 'ایمیل',
                    'password' => 'رمز عبور',
                    'number' => 'عدد',
                    'tel' => 'تلفن',
                    'url' => 'آدرس وب',
                    'search' => 'جستجو',
                ],
            ],
            'choice' => [
                'label' => 'انتخاب',
                'icon' => 'far fa-list',
                'types' => [
                    'select' => 'لیست کشویی',
                    'multiselect' => 'چند انتخابی',
                    'radio' => 'رادیو باتن',
                    'checkbox' => 'چک باکس',
                    'switch' => 'سوییچ',
                ],
            ],
            'date' => [
                'label' => 'تاریخ و زمان',
                'icon' => 'far fa-calendar-alt',
                'types' => [
                    'date' => 'تاریخ (شمسی/میلادی/قمری)',
                    'daterange' => 'بازه تاریخ',
                    'datetimelocal' => 'تاریخ و زمان',
                    'time' => 'ساعت',
                    'month' => 'ماه',
                    'week' => 'هفته',
                ],
            ],
            'range' => [
                'label' => 'اسلایدر',
                'icon' => 'far fa-sliders-h',
                'types' => [
                    'slider' => 'اسلایدر تک مقداری',
                    'dualslider' => 'اسلایدر دو دستگیره (حداقل/حداکثر)',
                ],
            ],
            'upload' => [
                'label' => 'آپلود',
                'icon' => 'far fa-file',
                'types' => [
                    'file' => 'آپلود فایل',
                    'image' => 'آپلود تصویر',
                ],
            ],
            'structure' => [
                'label' => 'ساختار و امنیت',
                'icon' => 'far fa-layer-group',
                'types' => [
                    'heading' => 'تیتر / متن راهنما',
                    'divider' => 'خط جداکننده',
                    'hidden' => 'فیلد مخفی',
                    'recaptcha' => 'reCAPTCHA',
                    'honeypot' => 'هانی پات (ضد ربات)',
                ],
            ],
        ];

        foreach ($groups as $key => $group) {
            $groups[$key]['label'] = LocalizedText::get("page-builder::form-fields.groups.{$key}", $group['label']);

            foreach ($group['types'] as $type => $label) {
                $groups[$key]['types'][$type] = LocalizedText::get("page-builder::form-fields.types.{$type}", $label);
            }
        }

        return $groups;
    }

    /**
     * @return array<string, string>
     */
    public static function types(): array
    {
        $types = [];

        foreach (self::groups() as $group) {
            $types = [...$types, ...$group['types']];
        }

        return $types;
    }

    public static function label(string $type): string
    {
        return self::types()[$type] ?? $type;
    }

    public static function icon(string $type): string
    {
        foreach (self::groups() as $group) {
            if (isset($group['types'][$type])) {
                return $group['icon'];
            }
        }

        return 'far fa-cube';
    }

    public static function groupOf(string $type): string
    {
        foreach (self::groups() as $key => $group) {
            if (isset($group['types'][$type])) {
                return $key;
            }
        }

        return 'structure';
    }

    public static function isChoice(string $type): bool
    {
        return in_array($type, ['select', 'multiselect', 'radio', 'checkbox'], true);
    }

    public static function isDate(string $type): bool
    {
        return in_array($type, FormSchema::DATE_TYPES, true);
    }

    public static function isRange(string $type): bool
    {
        return in_array($type, ['slider', 'dualslider'], true);
    }

    public static function isUpload(string $type): bool
    {
        return in_array($type, ['file', 'image'], true);
    }

    public static function isTextual(string $type): bool
    {
        return in_array($type, FormSchema::TEXT_TYPES, true);
    }

    /**
     * A complete field definition so the editor can bind to every property
     * immediately, without waiting for FormSchema::normalize().
     *
     * @return array<string, mixed>
     */
    public static function defaults(string $type, string $name = ''): array
    {
        $field = FormSchema::DEFAULTS;
        $field['type'] = $type;
        $field['label'] = self::label($type);
        $field['name'] = $name;

        if (self::isChoice($type)) {
            $field['options'] = self::sampleOptions();
        }

        if ($type === 'daterange') {
            $field['date_mode'] = 'range';
        }

        if (self::isRange($type)) {
            $field['min_value'] = $type === 'dualslider' ? 0 : 0;
            $field['max_value'] = $type === 'dualslider' ? 1000 : 100;
            $field['step'] = 1;
        }

        if ($type === 'heading') {
            $field['label'] = 'تیتر راهنما';
            $field['heading_level'] = 'h3';
        }

        if ($type === 'divider') {
            $field['label'] = '';
        }

        if ($type === 'hidden' || $type === 'honeypot') {
            $field['label'] = '';
        }

        if ($type === 'image') {
            $field['accept'] = 'image/*';
        }

        return $field;
    }

    /**
     * @return array<int, array{value: string, label: string, selected: bool, disabled: bool}>
     */
    public static function sampleOptions(): array
    {
        return [
            ['value' => 'option_1', 'label' => 'گزینه ۱', 'selected' => false, 'disabled' => false],
            ['value' => 'option_2', 'label' => 'گزینه ۲', 'selected' => false, 'disabled' => false],
        ];
    }
}
