<?php

namespace Elearnac\PageBuilder\Support;

final class SliderCardElements
{
    public static function options(): array
    {
        return [
            'container' => ['label' => 'گروه', 'icon' => 'far fa-layer-group'],
            'heading' => ['label' => 'عنوان', 'icon' => 'far fa-heading'],
            'text' => ['label' => 'متن', 'icon' => 'far fa-align-right'],
            'price' => ['label' => 'قیمت', 'icon' => 'far fa-tag'],
            'image' => ['label' => 'تصویر', 'icon' => 'far fa-image'],
            'button' => ['label' => 'دکمه', 'icon' => 'far fa-mouse-pointer'],
            'icon' => ['label' => 'آیکون', 'icon' => 'far fa-star'],
            'divider' => ['label' => 'جداکننده', 'icon' => 'far fa-minus'],
            'spacer' => ['label' => 'فاصله خالی', 'icon' => 'far fa-arrows-alt-v'],
        ];
    }

    public static function make(string $type): ?array
    {
        if (! isset(self::options()[$type])) {
            return null;
        }

        $settings = match ($type) {
            'heading' => ['bind_field' => 'title', 'title' => 'عنوان', 'level' => 'h3'],
            'text' => ['value_mode' => 'field', 'bind_field' => 'text', 'body' => 'متن نمونه', 'prefix' => '', 'suffix' => '', 'text_limit' => 0],
            'price' => ['value_mode' => 'price', 'price_role' => 'full'],
            'image' => ['bind_field' => 'image', 'image' => [], 'alt_field' => 'title', 'alt' => '', 'link_to_item' => true],
            'button' => ['bind_field' => '', 'label' => 'مشاهده', 'link_mode' => 'item', 'link' => '/', 'target' => '_self'],
            'icon' => ['icon' => 'far fa-star'],
            default => [],
        };
        $settings['styles'] = [];

        return [
            'type' => $type === 'price' ? 'text' : $type,
            'settings' => $settings,
            'children' => [],
            'devices' => ['desktop' => true, 'tablet' => true, 'mobile' => true, 'wide' => true],
        ];
    }

    public static function label(string $type, array $settings = []): string
    {
        $type = $type === 'text' && ($settings['value_mode'] ?? '') === 'price' ? 'price' : $type;

        return self::options()[$type]['label'] ?? 'المان کارت';
    }

    public static function icon(string $type, array $settings = []): string
    {
        $type = $type === 'text' && ($settings['value_mode'] ?? '') === 'price' ? 'price' : $type;

        return self::options()[$type]['icon'] ?? 'far fa-cube';
    }

    public static function fields(string $type, array $settings, array $fieldOptions, array $fieldTypes): array
    {
        $type = $type === 'text' && ($settings['value_mode'] ?? '') === 'price' ? 'price' : $type;
        $select = static fn (string $label, array $options, mixed $default = ''): array => ['type' => 'select', 'label' => $label, 'options' => $options, 'default' => $default, 'base_only' => true];
        $text = static fn (string $label, mixed $default = ''): array => ['type' => 'text', 'label' => $label, 'default' => $default, 'base_only' => true];
        $styles = ['styles' => ['type' => 'styles', 'label' => 'استایل المان', 'default' => [], 'section' => 'style']];
        $textFields = ['' => 'بدون اتصال'] + self::onlyTypes($fieldOptions, $fieldTypes, ['text', 'textarea', 'number', 'money', 'date', 'boolean']);
        $imageFields = ['' => 'تصویر ثابت از مدارک'] + self::onlyTypes($fieldOptions, $fieldTypes, ['image']);

        $fields = match ($type) {
            'heading' => [
                'bind_field' => $select('فیلد عنوان', $textFields, 'title'),
                'title' => $text('عنوان ثابت', 'عنوان') + ['visible_when' => ['key' => 'bind_field', 'value' => '']],
                'level' => $select('تگ عنوان', ['h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'h5' => 'H5', 'p' => 'پاراگراف', 'div' => 'Div'], 'h3'),
            ],
            'text' => [
                'value_mode' => $select('محتوای متن', ['field' => 'یک فیلد از داده', 'static' => 'متن ثابت'], 'field'),
                'bind_field' => $select('فیلد متن', $textFields, 'text') + ['visible_when' => ['key' => 'value_mode', 'value' => 'field']],
                'body' => ['type' => 'textarea', 'label' => 'متن ثابت', 'default' => 'متن نمونه', 'base_only' => true, 'visible_when' => ['key' => 'value_mode', 'value' => 'static']],
                'prefix' => $text('متن قبل از مقدار'),
                'suffix' => $text('متن بعد از مقدار'),
                'text_limit' => ['type' => 'number', 'label' => 'حداکثر حروف (۰ یعنی نامحدود)', 'default' => 0, 'min' => 0, 'max' => 2000, 'base_only' => true],
            ],
            'price' => [
                'price_role' => $select('مقدار قیمت', [
                    'full' => 'نمایش کامل با تخفیف', 'final' => 'قیمت نهایی', 'original' => 'قیمت قبل از تخفیف',
                    'discount_amount' => 'مبلغ تخفیف', 'discount_percent' => 'درصد تخفیف',
                ], 'full'),
            ],
            'image' => [
                'bind_field' => $select('تصویر از کدام فیلد؟', $imageFields, 'image'),
                'image' => ['type' => 'files', 'label' => 'تصویر ثابت', 'default' => [], 'multiple' => false, 'base_only' => true, 'visible_when' => ['key' => 'bind_field', 'value' => '']],
                'alt_field' => $select('متن جایگزین از فیلد', $textFields, 'title'),
                'alt' => $text('متن جایگزین ثابت'),
                'link_to_item' => ['type' => 'switch', 'label' => 'لینک تصویر به صفحه مورد', 'default' => true, 'base_only' => true],
            ],
            'button' => [
                'bind_field' => $select('متن دکمه از فیلد (اختیاری)', $textFields),
                'label' => $text('متن دکمه', 'مشاهده') + ['visible_when' => ['key' => 'bind_field', 'value' => '']],
                'link_mode' => $select('مقصد دکمه', ['item' => 'لینک خود مورد', 'custom' => 'لینک دلخواه'], 'item'),
                'link' => $text('لینک دلخواه', '/') + ['visible_when' => ['key' => 'link_mode', 'value' => 'custom']],
                'target' => $select('باز شدن لینک', ['_self' => 'در همان صفحه', '_blank' => 'در صفحه جدید'], '_self'),
            ],
            'icon' => ['icon' => ['type' => 'icon', 'label' => 'آیکون', 'default' => 'far fa-star', 'base_only' => true]],
            default => [],
        };

        return $fields + $styles;
    }

    private static function onlyTypes(array $options, array $types, array $allowed): array
    {
        return array_filter($options, fn (string $key): bool => in_array($types[$key] ?? 'text', $allowed, true), ARRAY_FILTER_USE_KEY);
    }
}
