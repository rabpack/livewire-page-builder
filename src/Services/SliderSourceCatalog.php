<?php

namespace Elearnac\PageBuilder\Services;

final class SliderSourceCatalog
{
    private const TYPES = ['text', 'textarea', 'number', 'money', 'date', 'boolean', 'image', 'url'];

    private const FIELD_LABELS = [
        'title' => 'عنوان',
        'text' => 'متن',
        'short_text' => 'متن کوتاه',
        'meta' => 'اطلاعات تکمیلی',
        'image' => 'تصویر',
        'url' => 'پیوند',
        'price' => 'قیمت',
        'discount' => 'تخفیف',
        'rating' => 'امتیاز',
        'instructor' => 'مدرس',
        'instructor_image' => 'تصویر مدرس',
        'duration' => 'مدت زمان',
    ];

    private const SOURCE_LABELS = [
        'course' => 'دورهها',
        'post' => 'نوشتهها',
        'product' => 'محصولات',
        'page' => 'صفحهها',
        'category' => 'دستهبندیها',
        'user' => 'کاربران',
        'comment' => 'دیدگاهها',
        'lesson' => 'درسها',
        'exam' => 'آزمونها',
        'order' => 'سفارشها',
    ];

    private const LEGACY_PATHS = [
        'title' => 'title',
        'text' => 'description',
        'short_text' => 'short_description',
        'meta' => 'meta',
        'image' => 'poster_id',
        'price' => 'price',
        'discount' => 'discount',
        'rating' => 'rating',
        'instructor' => 'teacher.first_name',
        'instructor_image' => 'teacher.avatar_id',
        'duration' => 'duration',
    ];

    public function sources(): array
    {
        $sources = [
            'manual' => $this->staticSource('محتوای دستی'),
            'images' => $this->staticSource('تصاویر'),
        ];

        $configured = config('page-builder.dynamic_slider_sources', []);
        if (! is_array($configured) || $configured === []) {
            $configured = config('page-builder.data_sources', []);
        }

        if (! is_array($configured)) {
            return $sources;
        }

        foreach ($configured as $key => $definition) {
            if (! is_string($key) || ! $this->validKey($key) || isset($sources[$key]) || ! is_array($definition)) {
                continue;
            }

            $source = $this->normalizeSource($key, $definition);
            if ($source !== null) {
                $sources[$key] = $source;
            }
        }

        return $sources;
    }

    public function source(string $source): ?array
    {
        return $this->sources()[$source] ?? null;
    }

    public function fields(string $source): array
    {
        return $this->source($source)['fields'] ?? [];
    }

    public function fieldOptions(string $source): array
    {
        $options = [];
        foreach ($this->fields($source) as $key => $field) {
            $options[$key] = $field['label'];
        }

        return $options;
    }

    private function staticSource(string $label): array
    {
        return $this->baseSource($label, $this->standardFields(array_keys(self::LEGACY_PATHS), true));
    }

    private function normalizeSource(string $key, array $definition): ?array
    {
        $model = $definition['model'] ?? null;
        if (! is_string($model) || $model === '') {
            return null;
        }

        $label = $definition['label'] ?? null;
        $label = is_string($label) && trim($label) !== ''
            ? trim($label)
            : (self::SOURCE_LABELS[$key] ?? 'منبع داده');

        $fields = isset($definition['fields']) && is_array($definition['fields']) && $definition['fields'] !== []
            ? $this->explicitFields($definition['fields'])
            : $this->legacyFields($definition);

        $source = $this->baseSource($label, $fields);
        $source['model'] = $model;
        $source['route'] = $this->stringValue($definition['route'] ?? null);
        $source['route_parameters'] = $this->routeParameters($definition['route_parameters'] ?? []);
        $source['url'] = $this->path($definition['url'] ?? null);
        $source['scopes'] = $this->identifierList($definition['scopes'] ?? []);
        $source['where'] = $this->constraints($definition['where'] ?? []);
        $source['where_has'] = $this->relationConstraints($definition['where_has'] ?? []);
        $source['relations'] = $this->pathList($definition['relations'] ?? []);
        $source['order_fields'] = $this->identifierList(
            $definition['order_fields'] ?? $definition['order_columns'] ?? []
        );
        $source['category_relation'] = $this->path($definition['category_relation'] ?? null);
        $source['category_relation_key'] = $this->identifier($definition['category_relation_key'] ?? null) ?? 'id';
        $source['category_key'] = $this->identifier($definition['category_key'] ?? null);
        $source['featured_key'] = $this->identifier($definition['featured_key'] ?? null);

        return $source;
    }

    private function baseSource(string $label, array $fields): array
    {
        return [
            'label' => $label,
            'model' => null,
            'fields' => $fields,
            'route' => null,
            'route_parameters' => [],
            'url' => null,
            'scopes' => [],
            'where' => [],
            'where_has' => [],
            'relations' => [],
            'order_fields' => [],
            'category_relation' => null,
            'category_relation_key' => 'id',
            'category_key' => null,
            'featured_key' => null,
        ];
    }

    private function standardFields(array $keys, bool $manual = false): array
    {
        $fields = [];
        foreach ($keys as $key) {
            $fields[$key] = [
                'label' => self::FIELD_LABELS[$key],
                'path' => $key,
                'type' => $this->legacyType($key),
            ];
        }

        if ($manual) {
            $fields = array_intersect_key($fields, array_flip(['title', 'text', 'image', 'price', 'discount']));
            $fields = array_merge(
                array_slice($fields, 0, 2, true),
                ['image' => $fields['image']],
                ['url' => ['label' => self::FIELD_LABELS['url'], 'path' => 'url', 'type' => 'url']],
                array_slice($fields, 3, null, true)
            );
        }

        return $fields;
    }

    private function legacyFields(array $definition): array
    {
        $fields = [];
        foreach (self::LEGACY_PATHS as $key => $defaultPath) {
            $fields[$key] = [
                'label' => self::FIELD_LABELS[$key],
                'path' => $this->path($definition[$key] ?? null) ?? $defaultPath,
                'type' => $this->legacyType($key),
            ];
        }

        $fields['url'] = [
            'label' => self::FIELD_LABELS['url'],
            'path' => $this->path($definition['url'] ?? null) ?? 'url',
            'type' => 'url',
        ];

        return $fields;
    }

    private function explicitFields(array $definitions): array
    {
        $fields = [];
        foreach ($definitions as $key => $definition) {
            if (! is_string($key) || ! $this->validKey($key) || ! is_array($definition)) {
                continue;
            }

            $type = $definition['type'] ?? 'text';
            $type = in_array($type, self::TYPES, true) ? $type : 'text';
            $rawPath = $definition['path'] ?? $key;
            $path = $rawPath === '' && $type === 'url' ? '' : $this->path($rawPath);
            if ($path === null) {
                continue;
            }

            $field = [
                'label' => is_string($definition['label'] ?? null) && trim($definition['label']) !== ''
                    ? trim($definition['label'])
                    : (self::FIELD_LABELS[$key] ?? 'فیلد'),
                'path' => $path,
                'type' => $type,
            ];

            if (is_string($definition['format'] ?? null) && $definition['format'] !== '') {
                $field['format'] = $definition['format'];
            }
            if ($relation = $this->path($definition['relation'] ?? null)) {
                $field['relation'] = $relation;
            }

            $fields[$key] = $field;
        }

        return $fields;
    }

    private function legacyType(string $key): string
    {
        return match ($key) {
            'image', 'instructor_image' => 'image',
            'price', 'discount' => 'money',
            'rating' => 'number',
            default => 'text',
        };
    }

    private function constraints(mixed $values): array
    {
        if (! is_array($values)) {
            return [];
        }

        $constraints = [];
        foreach ($values as $column => $value) {
            if ($this->identifier($column) === null) {
                continue;
            }
            if (is_array($value)) {
                $value = array_values(array_filter($value, fn ($item) => is_scalar($item) || $item === null));
            }
            if (is_scalar($value) || $value === null || is_array($value)) {
                $constraints[$column] = $value;
            }
        }

        return $constraints;
    }

    private function relationConstraints(mixed $values): array
    {
        if (! is_array($values)) {
            return [];
        }

        $relations = [];
        foreach ($values as $relation => $constraints) {
            if ($this->path($relation) === null || ! is_array($constraints)) {
                continue;
            }

            $relations[$relation] = $this->constraints($constraints);
        }

        return $relations;
    }

    private function routeParameters(mixed $values): array
    {
        if (! is_array($values)) {
            return [];
        }

        $parameters = [];
        foreach ($values as $name => $path) {
            if ($this->identifier($name) === null || ($path = $this->path($path)) === null) {
                continue;
            }

            $parameters[$name] = $path;
        }

        return $parameters;
    }

    private function identifierList(mixed $values): array
    {
        if (! is_array($values)) {
            return [];
        }

        return array_values(array_filter(array_map(
            fn ($value) => $this->identifier($value),
            $values
        )));
    }

    private function pathList(mixed $values): array
    {
        if (! is_array($values)) {
            return [];
        }

        return array_values(array_filter(array_map(fn ($value) => $this->path($value), $values)));
    }

    private function path(mixed $value): ?string
    {
        if (! is_string($value) || ! preg_match('/^[A-Za-z_][A-Za-z0-9_]*(\.[A-Za-z_][A-Za-z0-9_]*)*$/', $value)) {
            return null;
        }

        return $value;
    }

    private function identifier(mixed $value): ?string
    {
        return is_string($value) && preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $value) ? $value : null;
    }

    private function validKey(string $key): bool
    {
        return $this->identifier($key) !== null;
    }

    private function stringValue(mixed $value): ?string
    {
        return is_string($value) && $value !== '' ? $value : null;
    }
}
