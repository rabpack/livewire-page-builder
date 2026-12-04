<?php

namespace Elearnac\PageBuilder\Support;

use Illuminate\Support\Str;

/**
 * Single source of truth for form field defaults, initial values and
 * server-side validation rules.
 */
final class FormSchema
{
    public const TEXT_TYPES = ['text', 'textarea', 'email', 'password', 'tel', 'url', 'search'];

    public const DATE_TYPES = ['date', 'daterange', 'datetimelocal', 'time', 'month', 'week'];

    private const CHOICE_TYPES = ['select', 'multiselect', 'radio', 'checkbox'];

    /**
     * Presentational or anti-spam controls that must never become a column
     * in the submission payload or an export row.
     */
    public const NON_VALUE_TYPES = ['heading', 'divider', 'honeypot', 'recaptcha'];

    /**
     * Every presentational key the «ظاهر کنترل» editor owns; resetting a field
     * restores exactly these from DEFAULTS.
     */
    public const STYLE_KEYS = [
        'control_size', 'control_shape', 'control_radius', 'control_border_width', 'control_font_size',
        'control_color', 'control_background', 'control_text_color', 'control_border_color',
        'dropdown_background', 'dropdown_text_color', 'dropdown_hover_color',
        'choice_shape', 'choice_size', 'option_columns',
        'switch_shape', 'switch_size', 'switch_color', 'switch_track_color',
        'switch_thumb_color', 'switch_label_color',
        'slider_color', 'slider_track_color', 'slider_height', 'slider_thumb_size', 'slider_thumb_border',
        'slider_thumb_color', 'slider_thumb_border_color',
        'slider_label_color', 'slider_label_size', 'slider_value_color', 'slider_value_size',
        'dp_background', 'dp_text', 'dp_border', 'dp_radius',
        'dp_header_bg', 'dp_header_text', 'dp_weekday_color',
        'dp_selected_bg', 'dp_selected_text', 'dp_hover_bg', 'dp_today_bg',
        'dp_disabled_text', 'dp_nav_color',
        'time_background', 'time_text', 'time_border',
        'time_input_bg', 'time_input_text', 'time_btn_bg', 'time_btn_text',
    ];

    public const DEFAULTS = [
        'type' => 'text',
        'name' => '',
        'label' => '',
        'placeholder' => '',
        'help_text' => '',
        'required' => false,
        'disabled' => false,
        'readonly' => false,
        'default_value' => '',
        'validation' => '',
        'width' => 'full',
        'options' => [],
        'allow_clear' => true,
        'searchable' => true,
        'max_selections' => 0,
        'option_layout' => 'vertical',
        'inline' => false,
        'switch_size' => 'md',
        'switch_color' => '#18b7a5',
        'switch_thumb_color' => '#ffffff',
        'switch_label_color' => '',
        'on_label' => 'بله',
        'off_label' => 'خیر',
        'date_type' => 'jalali',
        'date_mode' => 'single',
        'show_time' => false,
        'time_format' => '24',
        'min_date' => '',
        'max_date' => '',
        'disabled_dates' => '',
        'disabled_days' => '',
        'locale' => 'fa',
        'first_day_of_week' => 6,
        'show_week_numbers' => false,
        'today_button' => true,
        'clear_button' => true,
        'range_separator' => ' تا ',
        'picker_position' => 'auto',
        'picker_theme' => 'auto',
        'rtl' => true,
        'show_persian_digits' => true,
        'highlight_holidays' => true,
        'holiday_color' => '#ef4444',
        'enable_time_picker' => true,
        'time_step' => 15,
        'time_min' => '00:00',
        'time_max' => '23:59',
        'time_24hr' => true,
        'slider_tooltip' => 'always',
        'slider_ticks' => false,
        'slider_tick_step' => 10,
        'slider_color' => '#18b7a5',
        'slider_track_color' => '#e2e8f0',
        'slider_thumb_size' => 18,
        'slider_thumb_border' => 2,
        'slider_thumb_color' => '',
        'slider_thumb_border_color' => '#ffffff',
        'slider_label_color' => '',
        'slider_label_size' => 0,
        'slider_value_color' => '',
        'slider_value_size' => 0,
        'dp_background' => '#ffffff',
        'dp_text' => '#0f172a',
        'dp_border' => '#e2e8f0',
        'dp_radius' => 12,
        'dp_header_bg' => '',
        'dp_header_text' => '',
        'dp_weekday_color' => '#64748b',
        'dp_selected_bg' => '#18b7a5',
        'dp_selected_text' => '#ffffff',
        'dp_hover_bg' => '#e2e8f0',
        'dp_today_bg' => '#f1f5f9',
        'dp_disabled_text' => '#cbd5e1',
        'dp_nav_color' => '#64748b',
        'time_background' => '#ffffff',
        'time_text' => '#0f172a',
        'time_border' => '#e2e8f0',
        'time_input_bg' => '#f8fafc',
        'time_input_text' => '#0f172a',
        'time_btn_bg' => '#18b7a5',
        'time_btn_text' => '#ffffff',
        'dual_min_label' => 'حداقل',
        'dual_max_label' => 'حداکثر',
        'dual_values_display' => 'both',
        'accept' => 'image/*,application/pdf',
        'max_file_size' => 10,
        'multiple_files' => false,
        'max_files' => 5,
        'upload_dir' => 'form-uploads',
        'image_preview' => true,
        'image_crop' => false,
        'image_aspect_ratio' => 'free',
        'heading_level' => 'h3',
        'divider_style' => 'solid',
        'divider_color' => '#e2e8f0',
        'divider_thickness' => 1,
        'divider_width' => 'full',
        'divider_custom_width' => '200px',
        'field_styles' => [],
        'control_size' => 'md',
        'control_shape' => 'rounded',
        'control_radius' => 0,
        'control_border_width' => 1,
        'control_font_size' => 0,
        'control_color' => '',
        'control_background' => '',
        'control_text_color' => '',
        'control_border_color' => '',
        'dropdown_background' => '',
        'dropdown_text_color' => '',
        'dropdown_hover_color' => '',
        'choice_shape' => 'native',
        'choice_size' => 'md',
        'option_columns' => 3,
        'switch_shape' => 'pill',
        'switch_track_color' => '',
        'slider_height' => 6,
        'min_length' => 0,
        'max_length' => 255,
        'min_value' => 0,
        'max_value' => 100,
        'step' => 1,
        'prefix' => '',
        'suffix' => '',
    ];

    /**
     * @param array<int, array<string, mixed>> $fields
     * @return array<int, array<string, mixed>>
     */
    public static function normalize(array $fields): array
    {
        return array_values(array_map(function ($field, int $index): array {
            $field = array_replace(self::DEFAULTS, (array) $field);
            $field['name'] = self::fieldName($field['name'], $index);
            $field['required'] = (bool) $field['required'];
            $field['disabled'] = (bool) $field['disabled'];
            $field['readonly'] = (bool) $field['readonly'];
            $field['multiple_files'] = (bool) $field['multiple_files'];
            $field['show_time'] = (bool) $field['show_time'];
            $field['options'] = self::options($field['options']);

            return $field;
        }, array_values($fields), array_keys(array_values($fields))));
    }

    /**
     * @return array<string, mixed>
     */
    public static function initialValues(array $fields): array
    {
        $values = [];

        foreach (self::normalize($fields) as $field) {
            $values[$field['name']] = self::initialValue($field);
        }

        return $values;
    }

    /**
     * @return array<string, mixed>
     */
    public static function rules(array $fields, string $valuePrefix = 'formData.', string $uploadPrefix = 'uploads.'): array
    {
        $rules = [];

        foreach (self::normalize($fields) as $field) {
            if (in_array($field['type'], self::NON_VALUE_TYPES, true)) {
                continue;
            }

            $base = $field['required'] ? ['required'] : ['nullable'];
            $name = $field['name'];
            $prefix = in_array($field['type'], ['file', 'image'], true) ? $uploadPrefix : $valuePrefix;

            $fieldRules = match (true) {
                in_array($field['type'], self::TEXT_TYPES, true) => self::textRules($name, $field, $base),
                $field['type'] === 'number' => self::numberRules($name, $field, $base),
                $field['type'] === 'slider' => self::numberRules($name, $field, $base),
                $field['type'] === 'dualslider' => self::dualSliderRules($name, $field, $base),
                in_array($field['type'], ['select', 'radio'], true) => self::singleChoiceRules($name, $field, $base),
                in_array($field['type'], ['multiselect', 'checkbox'], true) => self::multipleChoiceRules($name, $field, $base),
                $field['type'] === 'switch' => [$name => [...$base, 'boolean']],
                in_array($field['type'], self::DATE_TYPES, true) => self::dateRules($name, $field, $base),
                in_array($field['type'], ['file', 'image'], true) => self::uploadRules($name, $field, $base),
                default => [$name => [...$base, 'string', 'max:1000']],
            };

            foreach ($fieldRules as $key => $fieldRule) {
                $rules[$prefix.$key] = $fieldRule;
            }
        }

        return $rules;
    }

    /**
     * The date picker writes ranges and multi-date selections as strings
     * ("a..b", "a,b"); validation and storage expect arrays.
     *
     * @return array<string, mixed>
     */
    public static function coerceForValidation(array $fields, array $values): array
    {
        foreach (self::normalize($fields) as $field) {
            $name = $field['name'];

            if (! array_key_exists($name, $values)) {
                continue;
            }

            $value = $values[$name];

            if (in_array($field['type'], ['multiselect', 'checkbox'], true) && ! is_array($value)) {
                $values[$name] = $value === null || $value === '' ? [] : [$value];

                continue;
            }

            if (! in_array($field['type'], self::DATE_TYPES, true)) {
                continue;
            }

            $multiple = in_array($field['date_mode'], ['multiple', 'multiple_range', 'range'], true)
                || $field['type'] === 'daterange';

            if (! $multiple) {
                continue;
            }

            if (is_string($value)) {
                $values[$name] = array_values(array_filter(
                    preg_split('/[;,]+|\.\./', $value) ?: [],
                    fn (string $part) => trim($part) !== ''
                ));
                $values[$name] = array_map('trim', $values[$name]);
            }
        }

        return $values;
    }

    /**
     * @return array<string, string>
     */
    public static function attributes(array $fields, string $valuePrefix = 'formData.', string $uploadPrefix = 'uploads.'): array
    {
        $attributes = [];

        foreach (self::normalize($fields) as $field) {
            if (in_array($field['type'], self::NON_VALUE_TYPES, true)) {
                continue;
            }

            $prefix = in_array($field['type'], ['file', 'image'], true) ? $uploadPrefix : $valuePrefix;
            $attributes[$prefix.$field['name']] = $field['label'] ?: $field['name'];
        }

        return $attributes;
    }

    private static function fieldName(mixed $name, int $index): string
    {
        $name = trim((string) $name);

        return $name !== '' ? $name : 'field_'.$index + 1;
    }

    private static function options(mixed $options): array
    {
        return array_values(array_filter(array_map(function ($option): array {
            $option = (array) $option;
            $value = trim((string) ($option['value'] ?? ''));

            return [
                'value' => $value,
                'label' => (string) ($option['label'] ?? $value),
                'selected' => (bool) ($option['selected'] ?? false),
                'disabled' => (bool) ($option['disabled'] ?? false),
            ];
        }, (array) $options), fn (array $option) => $option['value'] !== ''));
    }

    private static function initialValue(array $field): mixed
    {
        $selected = array_values(array_filter(
            $field['options'],
            fn (array $option) => $option['selected']
        ));

        return match ($field['type']) {
            'multiselect', 'checkbox' => array_map(fn (array $option) => $option['value'], $selected),
            'select', 'radio' => $field['default_value'] !== '' ? $field['default_value'] : ($selected[0]['value'] ?? ''),
            'switch' => filter_var($field['default_value'], FILTER_VALIDATE_BOOLEAN),
            // A range input without a numeric value falls back to its midpoint,
            // so an unset slider starts at its lower bound instead.
            'slider' => is_numeric($field['default_value']) ? $field['default_value'] : $field['min_value'],
            'dualslider' => self::dualRange($field),
            default => $field['default_value'],
        };
    }

    private static function dualRange(array $field): array
    {
        $default = $field['default_value'];

        if (is_array($default)) {
            return ['min' => $default['min'] ?? $field['min_value'], 'max' => $default['max'] ?? $field['max_value']];
        }

        $parts = array_map('trim', explode(',', (string) $default));

        return [
            'min' => is_numeric($parts[0] ?? null) ? $parts[0] : $field['min_value'],
            'max' => is_numeric($parts[1] ?? null) ? $parts[1] : $field['max_value'],
        ];
    }

    private static function textRules(string $name, array $field, array $base): array
    {
        $rules = [...$base, 'string'];

        if (in_array($field['type'], ['email', 'url', 'tel'], true)) {
            $rules[] = $field['type'] === 'tel' ? 'regex:/^[\d\s\-\+\(\)]+$/u' : $field['type'];
        }

        if ($field['min_length'] > 0) {
            $rules[] = 'min:'.$field['min_length'];
        }
        if ($field['max_length'] > 0) {
            $rules[] = 'max:'.$field['max_length'];
        }

        return [$name => self::withCustomRules($rules, $field)];
    }

    private static function numberRules(string $name, array $field, array $base): array
    {
        $rules = [...$base, 'numeric'];

        if (is_numeric($field['min_value'])) {
            $rules[] = 'min:'.$field['min_value'];
        }
        if (is_numeric($field['max_value'])) {
            $rules[] = 'max:'.$field['max_value'];
        }

        return [$name => self::withCustomRules($rules, $field)];
    }

    private static function dualSliderRules(string $name, array $field, array $base): array
    {
        $bounds = [];
        $bounds[] = is_numeric($field['min_value']) ? 'min:'.$field['min_value'] : 'numeric';
        if (is_numeric($field['max_value'])) {
            $bounds[] = 'max:'.$field['max_value'];
        }

        return [
            $name => [...$base, 'array'],
            $name.'.min' => [...$base, 'numeric', ...$bounds],
            $name.'.max' => [...$base, 'numeric', ...$bounds],
        ];
    }

    private static function singleChoiceRules(string $name, array $field, array $base): array
    {
        return [$name => [...$base, ...self::inRule($field)]];
    }

    private static function multipleChoiceRules(string $name, array $field, array $base): array
    {
        $rules = [...$base, 'array', ...self::inRule($field)];

        if ($field['required']) {
            $rules[] = 'min:1';
        }
        if ($field['max_selections'] > 0) {
            $rules[] = 'max:'.$field['max_selections'];
        }

        return [$name => self::withCustomRules($rules, $field)];
    }

    private static function inRule(array $field): array
    {
        $values = array_column($field['options'], 'value');

        return $values === [] ? [] : ['in:'.implode(',', $values)];
    }

    private static function dateRules(string $name, array $field, array $base): array
    {
        $rule = $field['type'] === 'time'
            ? 'date_format:H:i'
            : ($field['show_time'] || $field['type'] === 'datetimelocal' ? 'date_format:Y-m-d H:i' : 'date');
        $multiple = in_array($field['date_mode'], ['multiple', 'multiple_range'], true)
            || $field['type'] === 'daterange'
            || $field['date_mode'] === 'range';

        if (! $multiple) {
            return [$name => [...$base, $rule]];
        }

        return [
            $name => [...$base, 'array'],
            $name.'.*' => [...$base, $rule],
        ];
    }

    private static function uploadRules(string $name, array $field, array $base): array
    {
        $file = [$field['type'] === 'image' ? 'image' : 'file', 'max:'.((int) $field['max_file_size'] * 1024)];
        $mimetypes = self::mimetypes($field['accept']);

        if ($mimetypes !== []) {
            $file[] = 'mimetypes:'.implode(',', $mimetypes);
        }

        if (! $field['multiple_files']) {
            return [$name => [...$base, ...$file]];
        }

        $container = [...$base, 'array'];
        if ($field['required']) {
            $container[] = 'min:1';
        }
        if ($field['max_files'] > 0) {
            $container[] = 'max:'.$field['max_files'];
        }

        return [
            $name => $container,
            $name.'.*' => [...$base, ...$file],
        ];
    }

    private const MIME_WILDCARDS = [
        'image/*' => ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/bmp', 'image/svg+xml', 'image/tiff', 'image/avif', 'image/heic'],
        'video/*' => ['video/mp4', 'video/webm', 'video/ogg', 'video/quicktime', 'video/x-matroska'],
        'audio/*' => ['audio/mpeg', 'audio/wav', 'audio/ogg', 'audio/webm', 'audio/mp4', 'audio/x-m4a'],
        'application/pdf' => ['application/pdf'],
    ];

    /**
     * Expand browser wildcard accept values ("image/*") into concrete MIME types,
     * because Laravel's mimetypes rule matches MIME types literally.
     */
    private static function mimetypes(mixed $accept): array
    {
        $types = [];

        foreach (explode(',', (string) $accept) as $type) {
            $type = strtolower(trim($type));

            if ($type === '' || $type === '*/*') {
                continue;
            }

            if (isset(self::MIME_WILDCARDS[$type])) {
                $types = [...$types, ...self::MIME_WILDCARDS[$type]];

                continue;
            }

            // An unknown wildcard cannot be validated literally; it must not reject every upload.
            if (str_contains($type, '*')) {
                continue;
            }

            $types[] = $type;
        }

        return array_values(array_unique($types));
    }

    private static function withCustomRules(array $rules, array $field): array
    {
        $custom = array_filter(array_map('trim', explode('|', (string) $field['validation'])));

        return [...$rules, ...$custom];
    }
}
