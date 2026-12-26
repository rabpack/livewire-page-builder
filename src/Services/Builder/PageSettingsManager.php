<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Services\Builder;

use Elearnac\PageBuilder\Services\FontRegistry;
use Elearnac\PageBuilder\Support\PageWidth;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Owns page-level settings, responsive width normalization and validation.
 */
final class PageSettingsManager
{
    public const DEFAULT_SETTINGS = [
        'font' => 'system',
        'background' => '#f8fafc',
        'background_dark' => '#020617',
        'text' => '#0f172a',
        'text_dark' => '#e2e8f0',
        'accent' => '#18b7a5',
        'radius' => 12,
        'container_mode' => 'site',
        'container_width' => PageWidth::DEFAULT_VALUE,
        'container_unit' => PageWidth::DEFAULT_UNIT,
        'site_header' => true,
        'site_footer' => true,
    ];

    public function __construct(private readonly FontRegistry $fonts)
    {
    }

    public function defaults(string $font): array
    {
        return array_merge(self::DEFAULT_SETTINGS, ['font' => $font]);
    }

    public function prepare(array $storedSettings, string $defaultFont): array
    {
        $settings = array_merge($this->defaults($defaultFont), $storedSettings);
        $this->normalizeWidthUnits($settings, $storedSettings);
        $settings = PageWidth::inheritUniformDeviceWidths($settings);
        $this->inheritWidthUnits($settings);

        if (! array_key_exists('container_mode', $storedSettings)) {
            // Older documents only had container_width, so keep them custom.
            $settings['container_mode'] = PageWidth::isValid(
                $storedSettings['container_width'] ?? null,
                $storedSettings['container_unit'] ?? null
            ) ? 'custom' : 'site';
        }

        // Width mode is a page-level choice; device overrides are never kept.
        $this->clearResponsiveOverride($settings, 'container_mode');

        return $settings;
    }

    public function clearResponsiveOverride(array &$settings, string $key): void
    {
        foreach (array_keys((array) ($settings['responsive'] ?? [])) as $device) {
            unset($settings['responsive'][$device][$key]);
        }
    }

    public function normalizeWidthUnits(array &$settings, array $storedSettings): void
    {
        $this->normalizeWidthAt($settings, '', Arr::has($storedSettings, 'container_unit'));

        foreach (array_keys((array) ($settings['responsive'] ?? [])) as $device) {
            $this->normalizeWidthAt(
                $settings,
                'responsive.'.$device.'.',
                Arr::has($storedSettings, 'responsive.'.$device.'.container_unit')
            );
        }
    }

    public function inheritWidthUnits(array &$settings): void
    {
        $unit = (string) ($settings['container_unit'] ?? PageWidth::DEFAULT_UNIT);

        foreach (array_keys((array) ($settings['responsive'] ?? [])) as $device) {
            if (! Arr::has($settings, 'responsive.'.$device.'.container_width')) {
                data_set($settings, 'responsive.'.$device.'.container_unit', $unit);
            }
        }
    }

    private function normalizeWidthAt(array &$settings, string $prefix, bool $unitWasStored): void
    {
        $parsed = PageWidth::parse(
            data_get($settings, $prefix.'container_width'),
            $unitWasStored ? data_get($settings, $prefix.'container_unit') : null
        );

        if ($parsed === null) {
            return;
        }

        data_set($settings, $prefix.'container_width', $parsed['value']);
        data_set($settings, $prefix.'container_unit', $parsed['unit']);
    }

    public function settingKey(string $name): string
    {
        if (str_contains($name, '.responsive.')) {
            return substr($name, (int) strrpos($name, '.') + 1);
        }

        return substr($name, strlen('pageSettings.'));
    }

    public function ruleFor(string $name): mixed
    {
        return $this->rules()['pageSettings.'.$this->settingKey($name)] ?? null;
    }

    /**
     * @return array{reset: array<int, string>, errors: array<string, string>}
     */
    public function widthPairValidation(array $settings, string $name): array
    {
        $relative = substr($name, strlen('pageSettings.'));
        $parent = (string) preg_replace('/\.?(container_width|container_unit)$/', '', $relative);
        $base = $parent === '' ? '' : $parent.'.';
        $widthKey = 'pageSettings.'.$base.'container_width';
        $unitKey = 'pageSettings.'.$base.'container_unit';
        $width = data_get($settings, $base.'container_width');
        $unit = data_get($settings, $base.'container_unit');
        $reset = [$widthKey, $unitKey];

        if ($width === null || $width === '' || PageWidth::isValid($width, $unit)) {
            return ['reset' => $reset, 'errors' => []];
        }

        return ['reset' => $reset, 'errors' => [$widthKey => PageWidth::INVALID_MESSAGE]];
    }

    public function applyResponsiveWidthOverride(array &$settings, string $name): void
    {
        $prefix = substr($name, 0, (int) strrpos($name, '.'));
        $width = data_get($settings, $prefix.'.container_width');
        data_set($settings, $prefix.'.container_override', $width !== null && $width !== '');
    }

    public function markExplicitWidths(array &$settings): void
    {
        foreach ((array) ($settings['responsive'] ?? []) as $device => $item) {
            if (! is_array($item)) {
                continue;
            }

            $width = $item['container_width'] ?? null;

            if ($width === null || $width === '') {
                unset($settings['responsive'][$device]['container_override']);
                continue;
            }

            $settings['responsive'][$device]['container_override'] = true;
        }
    }

    public function validateWidthPairs(array $settings): void
    {
        if (($settings['container_mode'] ?? 'site') !== 'custom') {
            return;
        }

        $errors = [];

        foreach ($this->widthScopes($settings) as $path => $scope) {
            $width = $scope['container_width'] ?? null;

            if ($width === null || $width === '' || PageWidth::isValid($width, $scope['container_unit'] ?? null)) {
                continue;
            }

            $errors[$path.'.container_width'] = PageWidth::INVALID_MESSAGE;
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    private function widthScopes(array $settings): array
    {
        $scopes = ['pageSettings' => $settings];

        foreach ((array) ($settings['responsive'] ?? []) as $device => $scope) {
            $scopes['pageSettings.responsive.'.$device] = (array) $scope;
        }

        return $scopes;
    }

    public function rules(): array
    {
        $color = ['nullable', 'string', 'max:40', 'regex:/^(#[0-9a-fA-F]{3,8}|rgba?\([0-9.,\s%]+\))$/'];

        return [
            'pageSettings.font' => ['nullable', Rule::in(array_keys($this->fonts->options()))],
            'pageSettings.background' => $color,
            'pageSettings.background_dark' => $color,
            'pageSettings.text' => $color,
            'pageSettings.text_dark' => $color,
            'pageSettings.accent' => $color,
            'pageSettings.radius' => 'nullable|numeric|min:0|max:120',
            'pageSettings.container_mode' => ['nullable', Rule::in(['site', 'custom'])],
            'pageSettings.container_width' => ['nullable', static function (string $attribute, mixed $value, \Closure $fail): void {
                if (! PageWidth::isValid($value)) {
                    $fail(PageWidth::INVALID_MESSAGE);
                }
            }],
            'pageSettings.container_unit' => ['nullable', Rule::in(PageWidth::UNITS)],
            'pageSettings.site_header' => 'nullable|boolean',
            'pageSettings.site_footer' => 'nullable|boolean',
        ];
    }
}
