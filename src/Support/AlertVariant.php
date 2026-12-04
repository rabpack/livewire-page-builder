<?php

namespace Elearnac\PageBuilder\Support;

final class AlertVariant
{
    public const DEFAULT = 'info';

    public const LABELS = [
        'info' => 'اطلاعات',
        'success' => 'موفقیت',
        'warning' => 'هشدار',
        'danger' => 'خطر',
        'primary' => 'اصلی',
        'secondary' => 'ثانویه',
    ];

    private const ICONS = [
        'info' => 'fas fa-info-circle',
        'success' => 'fas fa-check-circle',
        'warning' => 'fas fa-exclamation-triangle',
        'danger' => 'fas fa-exclamation-circle',
        'primary' => 'fas fa-bell',
        'secondary' => 'fas fa-comment-dots',
    ];

    public static function normalize(mixed $variant): string
    {
        $variant = is_string($variant) ? $variant : '';

        return array_key_exists($variant, self::LABELS) ? $variant : self::DEFAULT;
    }

    public static function icon(mixed $variant): string
    {
        return self::ICONS[self::normalize($variant)];
    }
}
