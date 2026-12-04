<?php

namespace Elearnac\PageBuilder\Support;

final class SliderCardPresets
{
    public static function options(): array
    {
        return [
            'course' => 'کارت دوره و محصول',
            'article' => 'کارت مقاله',
            'image' => 'فقط تصویر',
            'minimal' => 'عنوان و دکمه',
            'blank' => 'کارت خالی',
        ];
    }

    public static function make(string $preset): array
    {
        return match ($preset) {
            'article' => self::article(),
            'image' => self::imageOnly(),
            'minimal' => self::minimal(),
            'blank' => [],
            default => self::course(),
        };
    }

    private static function course(): array
    {
        return [self::container([
            self::imageBlock(),
            self::container([
                self::heading(),
                self::text('short_description', 2),
                self::price(),
                self::button('مشاهده'),
            ], [
                ['property' => 'display', 'value' => 'flex', 'unit' => ''],
                ['property' => 'flex_direction', 'value' => 'column', 'unit' => ''],
                ['property' => 'gap', 'value' => '8', 'unit' => 'px'],
                ['property' => 'padding', 'value' => '16', 'unit' => 'px'],
                ['property' => 'flex_grow', 'value' => '1', 'unit' => ''],
            ]),
        ], self::cardStyles())];
    }

    private static function article(): array
    {
        return [self::container([
            self::imageBlock(),
            self::container([
                self::heading(),
                self::text('text', 3),
                self::button('ادامه مطلب'),
            ], [
                ['property' => 'display', 'value' => 'flex', 'unit' => ''],
                ['property' => 'flex_direction', 'value' => 'column', 'unit' => ''],
                ['property' => 'gap', 'value' => '12', 'unit' => 'px'],
                ['property' => 'padding', 'value' => '16', 'unit' => 'px'],
                ['property' => 'flex_grow', 'value' => '1', 'unit' => ''],
            ]),
        ], self::cardStyles())];
    }

    private static function imageOnly(): array
    {
        return [self::container([
            self::imageBlock(),
        ], [
            ['property' => 'overflow', 'value' => 'hidden', 'unit' => ''],
            ['property' => 'border_radius', 'value' => '12', 'unit' => 'px'],
            ['property' => 'background_color', 'value' => 'slate-100', 'unit' => ''],
        ])];
    }

    private static function minimal(): array
    {
        return [self::container([
            self::heading(),
            self::text('text', 3),
            self::button('مشاهده'),
        ], self::cardStyles([
            ['property' => 'display', 'value' => 'flex', 'unit' => ''],
            ['property' => 'flex_direction', 'value' => 'column', 'unit' => ''],
            ['property' => 'gap', 'value' => '12', 'unit' => 'px'],
            ['property' => 'padding', 'value' => '20', 'unit' => 'px'],
        ]))];
    }

    private static function container(array $children, array $styles): array
    {
        return self::block('container', ['styles' => $styles], $children);
    }

    private static function imageBlock(): array
    {
        return self::block('image', [
            'bind_field' => 'image',
            'alt_field' => 'title',
            'link_to_item' => true,
            'styles' => [
                ['property' => 'width', 'value' => '100%', 'unit' => ''],
                ['property' => 'height', 'value' => '190', 'unit' => 'px'],
                ['property' => 'object_fit', 'value' => 'cover', 'unit' => ''],
            ],
        ]);
    }

    private static function heading(): array
    {
        return self::block('heading', [
            'title' => 'عنوان نمونه',
            'bind_field' => 'title',
            'level' => 'h3',
            'styles' => [
                ['property' => 'font_size', 'value' => '16', 'unit' => 'px'],
                ['property' => 'font_weight', 'value' => '700', 'unit' => ''],
                ['property' => 'line_clamp', 'value' => '2', 'unit' => ''],
            ],
        ]);
    }

    private static function text(string $field, int $lines): array
    {
        return self::block('text', [
            'body' => 'متن نمونه',
            'value_mode' => 'field',
            'bind_field' => $field,
            'styles' => [
                ['property' => 'font_size', 'value' => '13', 'unit' => 'px'],
                ['property' => 'text_color', 'value' => 'slate-500', 'unit' => ''],
                ['property' => 'text_color', 'value' => 'slate-400', 'unit' => '', 'dark' => true],
                ['property' => 'line_clamp', 'value' => (string) $lines, 'unit' => ''],
            ],
        ]);
    }

    private static function price(): array
    {
        return self::block('text', [
            'value_mode' => 'price',
            'price_role' => 'full',
            'styles' => [
                ['property' => 'margin_top', 'value' => 'auto', 'unit' => ''],
                ['property' => 'padding_top', 'value' => '8', 'unit' => 'px'],
            ],
        ]);
    }

    private static function button(string $label): array
    {
        return self::block('button', [
            'label' => $label,
            'link_mode' => 'item',
            'styles' => [
                ['property' => 'display', 'value' => 'inline-flex', 'unit' => ''],
                ['property' => 'align_items', 'value' => 'center', 'unit' => ''],
                ['property' => 'justify_content', 'value' => 'center', 'unit' => ''],
                ['property' => 'width', 'value' => '100%', 'unit' => ''],
                ['property' => 'padding_top', 'value' => '8', 'unit' => 'px'],
                ['property' => 'padding_bottom', 'value' => '8', 'unit' => 'px'],
                ['property' => 'border_radius', 'value' => '8', 'unit' => 'px'],
                ['property' => 'background_color', 'value' => 'brand-500', 'unit' => ''],
                ['property' => 'text_color', 'value' => 'white', 'unit' => ''],
                ['property' => 'font_size', 'value' => '12', 'unit' => 'px'],
                ['property' => 'font_weight', 'value' => '700', 'unit' => ''],
            ],
        ]);
    }

    private static function cardStyles(array $extra = []): array
    {
        return array_merge([
            ['property' => 'display', 'value' => 'flex', 'unit' => ''],
            ['property' => 'flex_direction', 'value' => 'column', 'unit' => ''],
            ['property' => 'height', 'value' => '100%', 'unit' => ''],
            ['property' => 'overflow', 'value' => 'hidden', 'unit' => ''],
            ['property' => 'background_color', 'value' => 'white', 'unit' => ''],
            ['property' => 'background_color', 'value' => 'slate-900', 'unit' => '', 'dark' => true],
            ['property' => 'border_width', 'value' => 'DEFAULT', 'unit' => ''],
            ['property' => 'border_color', 'value' => 'slate-200', 'unit' => ''],
            ['property' => 'border_color', 'value' => 'slate-700', 'unit' => '', 'dark' => true],
            ['property' => 'border_radius', 'value' => '12', 'unit' => 'px'],
        ], $extra);
    }

    private static function block(string $type, array $settings, array $children = []): array
    {
        return [
            'type' => $type,
            'settings' => $settings,
            'children' => $children,
            'devices' => ['desktop' => true, 'tablet' => true, 'mobile' => true, 'wide' => true],
        ];
    }
}
