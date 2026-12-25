<?php

namespace Elearnac\PageBuilder\Support;

/**
 * Site-wide design tokens (colors, fonts, sizes) shared by every element.
 *
 * Tokens are stored in page settings and emitted as CSS custom properties on
 * the page root. Controls reference them as `var(--pb-token-{id})`, so changing
 * one token updates every element that uses it — like Elementor global colors.
 */
final class DesignTokens
{
    public const TYPES = [
        'color' => 'رنگها',
        'font' => 'فونتها',
        'size' => 'اندازهها',
    ];

    public static function defaults(): array
    {
        return [
            'color' => [
                'brand' => ['label' => 'رنگ برند', 'value' => '#18b7a5'],
                'brand-dark' => ['label' => 'برند تیره', 'value' => '#0f3d6e'],
                'ink' => ['label' => 'متن اصلی', 'value' => '#0f172a'],
                'muted' => ['label' => 'متن کمرنگ', 'value' => '#64748b'],
                'surface' => ['label' => 'سطح کارت', 'value' => '#ffffff'],
                'danger' => ['label' => 'هشدار', 'value' => '#e11d48'],
            ],
            'font' => [
                'body' => ['label' => 'فونت متن', 'value' => (string) config('page-builder.fonts.default', 'system')],
                'display' => ['label' => 'فونت عنوان', 'value' => (string) config('page-builder.fonts.display', config('page-builder.fonts.default', 'system'))],
            ],
            'size' => [
                'sm' => ['label' => 'کوچک', 'value' => '12px'],
                'md' => ['label' => 'متوسط', 'value' => '16px'],
                'lg' => ['label' => 'بزرگ', 'value' => '24px'],
                'xl' => ['label' => 'خیلی بزرگ', 'value' => '40px'],
            ],
        ];
    }

    public static function normalize(mixed $tokens): array
    {
        $result = self::defaults();
        if (! is_array($tokens)) {
            return $result;
        }

        foreach (self::TYPES as $type => $label) {
            $group = $tokens[$type] ?? [];
            if (! is_array($group)) {
                continue;
            }
            foreach ($group as $id => $token) {
                if (! is_array($token) || ! isset($token['value']) || ! is_scalar($token['value'])) {
                    continue;
                }
                $cleanId = preg_replace('/[^a-zA-Z0-9\-]/', '', (string) $id);
                if ($cleanId === '') {
                    continue;
                }
                $result[$type][$cleanId] = [
                    'label' => is_string($token['label'] ?? null) ? $token['label'] : $cleanId,
                    'value' => (string) $token['value'],
                ];
            }
        }

        return $result;
    }

    public static function reference(string $type, string $id): string
    {
        return 'var(--pb-token-'.$type.'-'.preg_replace('/[^a-zA-Z0-9\-]/', '', $id).')';
    }

    public static function cssVariables(array $tokens): string
    {
        $declarations = [];
        foreach (self::normalize($tokens) as $type => $group) {
            foreach ($group as $id => $token) {
                $value = self::sanitizeValue((string) $token['value'], $type);
                if ($value !== '') {
                    $declarations[] = '--pb-token-'.$type.'-'.$id.':'.$value;
                }
            }
        }

        return implode(';', $declarations);
    }

    public static function options(array $tokens, string $type): array
    {
        $options = [];
        foreach (self::normalize($tokens)[$type] ?? [] as $id => $token) {
            $options[self::reference($type, (string) $id)] = $token['label'];
        }

        return $options;
    }

    private static function sanitizeValue(string $value, string $type): string
    {
        $value = trim($value);
        if ($type === 'color') {
            if (preg_match('/^#[0-9a-fA-F]{3,8}$/', $value)) {
                return $value;
            }
            if (preg_match('/^(rgba?|hsla?)\([\d.,%\s]+\)$/i', $value)) {
                return $value;
            }

            return '';
        }

        return preg_match('/^[\w\s\-\.,%()"\']{1,120}$/u', $value) ? $value : '';
    }
}
