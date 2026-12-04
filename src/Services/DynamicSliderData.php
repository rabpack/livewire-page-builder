<?php

namespace Elearnac\PageBuilder\Services;

use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Throwable;

final class DynamicSliderData
{
    public function __construct(
        private SliderSourceCatalog $catalog,
        private MediaResolver $media,
        private SliderUrlGenerator $urls
    ) {
    }

    public function items(array $settings): Collection
    {
        $sourceKey = is_string($settings['source'] ?? null) && $settings['source'] !== ''
            ? $settings['source']
            : 'manual';
        $source = $this->catalog->source($sourceKey);

        if ($source === null) {
            return collect();
        }

        if ($sourceKey === 'manual') {
            return $this->manualItems($settings, $source);
        }

        if ($sourceKey === 'images') {
            return $this->imageItems($settings, $source);
        }

        return $this->dynamicItems($settings, $source);
    }

    private function manualItems(array $settings, array $source): Collection
    {
        $rows = is_array($settings['items'] ?? null) ? $settings['items'] : [];

        return collect($rows)
            ->filter(fn ($row) => is_array($row))
            ->take($this->limit($settings))
            ->map(fn (array $row) => $this->normalize($row, $source))
            ->values();
    }

    private function imageItems(array $settings, array $source): Collection
    {
        $images = $settings['images'] ?? [];
        if (is_string($images)) {
            $images = preg_split('/[\r\n,]+/', $images) ?: [];
        }
        if (! is_array($images)) {
            return collect();
        }

        $titles = is_array($settings['titles'] ?? null) ? $settings['titles'] : [];

        return collect($images)
            ->values()
            ->take($this->limit($settings))
            ->map(function ($image, int $index) use ($titles, $source) {
                $title = $titles[$index] ?? '';
                $row = $this->normalize([
                    'title' => is_scalar($title) ? $title : '',
                    'image' => $image,
                ], $source);

                return $row['image'] === null ? null : $row;
            })
            ->filter()
            ->values();
    }

    private function dynamicItems(array $settings, array $source): Collection
    {
        $modelClass = $source['model'];
        if (! is_string($modelClass) || ! class_exists($modelClass) || ! is_subclass_of($modelClass, Model::class)) {
            return collect();
        }

        try {
            $model = new $modelClass;
            $query = $modelClass::query();
            $this->applyScopes($query, $model, $source['scopes']);
            $this->applyFilters($query, $settings, $source);

            $relations = $this->relations($model, $source);
            if ($relations !== []) {
                $query->with($relations);
            }

            $this->applyOrder($query, $model, $settings, $source);
            $records = $query->limit($this->limit($settings))->get();
        } catch (Throwable) {
            return collect();
        }

        return $records
            ->map(fn (Model $record) => $this->normalize($record, $source))
            ->values();
    }

    private function applyScopes($query, Model $model, array $scopes): void
    {
        foreach ($scopes as $scope) {
            if (method_exists($model, 'scope'.Str::studly($scope))) {
                $query->{$scope}();
            }
        }
    }

    private function applyFilters($query, array $settings, array $source): void
    {
        $this->applyConstraints($query, $source['where']);
        foreach ($source['where_has'] as $relation => $constraints) {
            $query->whereHas($relation, fn ($related) => $this->applyConstraints($related, $constraints));
        }

        $category = $settings['category_id'] ?? null;
        if (is_scalar($category) && $category !== '') {
            if ($source['category_relation']) {
                $key = $source['category_relation_key'];
                $query->whereHas($source['category_relation'], fn ($related) => $related->where($key, $category));
            } elseif ($source['category_key']) {
                $query->where($source['category_key'], $category);
            }
        }

        $featured = filter_var($settings['featured_only'] ?? false, FILTER_VALIDATE_BOOLEAN);
        if ($featured && $source['featured_key']) {
            $query->where($source['featured_key'], true);
        }
    }

    private function applyConstraints($query, array $constraints): void
    {
        foreach ($constraints as $column => $value) {
            is_array($value) ? $query->whereIn($column, $value) : $query->where($column, $value);
        }
    }

    private function applyOrder($query, Model $model, array $settings, array $source): void
    {
        $requested = $settings['order'] ?? $settings['order_column'] ?? 'latest';
        $requested = is_string($requested) ? $requested : 'latest';
        $direction = strtolower((string) ($settings['order_direction'] ?? $settings['direction'] ?? 'asc'));
        $direction = $direction === 'desc' ? 'desc' : 'asc';

        if ($requested === 'latest' || $requested === 'oldest') {
            $column = $model->usesTimestamps() ? $model->getCreatedAtColumn() : $model->getKeyName();
            $query->orderBy($column, $requested === 'latest' ? 'desc' : 'asc');

            return;
        }

        if ($requested === 'title') {
            $column = $source['fields']['title']['path'] ?? null;
            if ($this->isColumn($column)) {
                $query->orderBy($column, $direction);
            }

            return;
        }

        if (in_array($requested, $source['order_fields'], true) && $this->isColumn($requested)) {
            $query->orderBy($requested, $direction);
        }
    }

    private function limit(array $settings): int
    {
        $limit = is_numeric($settings['limit'] ?? null) ? (int) $settings['limit'] : 8;

        return max(1, min(100, $limit));
    }

    private function relations(Model $model, array $source): array
    {
        $candidates = array_merge($source['relations'], array_keys($source['where_has']));
        foreach ($source['route_parameters'] as $path) {
            if (str_contains($path, '.')) {
                $candidates[] = Str::beforeLast($path, '.');
            }
        }
        foreach ($source['fields'] as $field) {
            if (isset($field['relation'])) {
                $candidates[] = $field['relation'];
            } elseif (str_contains($field['path'], '.')) {
                $candidates[] = Str::beforeLast($field['path'], '.');
            }
        }

        return array_values(array_unique(array_filter(
            $candidates,
            fn (string $relation) => $this->relationExists($model, $relation)
        )));
    }

    private function relationExists(Model $model, string $path): bool
    {
        try {
            $current = $model;
            foreach (explode('.', $path) as $segment) {
                if (! method_exists($current, $segment)) {
                    return false;
                }

                $relation = $current->{$segment}();
                if (! $relation instanceof Relation) {
                    return false;
                }
                $current = $relation->getRelated();
            }

            return true;
        } catch (Throwable) {
            return false;
        }
    }

    private function normalize(Model|array $record, array $source): array
    {
        $row = [];
        $raw = [];

        foreach ($source['fields'] as $key => $field) {
            $value = data_get($record, $field['path']);
            if ($field['type'] === 'image') {
                $value = $this->mediaValue($value);
            }

            if ($field['type'] === 'url') {
                $value = $this->url($record, $source, $value);
                $raw[$key] = $value;
                $row[$key] = $value;
                continue;
            }

            $raw[$key] = $this->rawValue($value, $field['type']);
            $row[$key] = $this->displayValue($value, $field);
        }

        if (! array_key_exists('url', $row)) {
            $value = $source['url'] ? data_get($record, $source['url']) : null;
            $row['url'] = $this->url($record, $source, $value);
            $raw['url'] = $row['url'];
        }

        $row['_raw'] = $raw;

        return $row;
    }

    private function rawValue(mixed $value, string $type): mixed
    {
        if ($value instanceof DateTimeInterface) {
            return $value->format('Y-m-d H:i:s');
        }
        if ($value instanceof \BackedEnum) {
            $value = $value->value;
        }
        if (! is_scalar($value) && $value !== null) {
            return null;
        }

        return match ($type) {
            'number', 'money' => $this->number($value),
            'boolean' => $value === null || $value === ''
                ? null
                : (filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? false),
            default => $value,
        };
    }

    private function displayValue(mixed $value, array $field): mixed
    {
        $type = $field['type'];
        if ($type === 'image') {
            return $this->image($value);
        }
        if ($type === 'number' || $type === 'money') {
            $number = $this->number($value);

            return $number === null ? null : $this->formatNumber($number);
        }
        if ($type === 'boolean') {
            return $this->rawValue($value, $type);
        }
        if ($type === 'date') {
            return $this->date($value, $field['format'] ?? null);
        }
        if (! is_scalar($value) && ! $value instanceof \Stringable) {
            return '';
        }

        return strip_tags((string) $value);
    }

    private function number(mixed $value): int|float|null
    {
        if (! is_numeric($value) || ! is_finite((float) $value)) {
            return null;
        }

        $number = (float) $value;

        return floor($number) === $number && $number <= PHP_INT_MAX && $number >= PHP_INT_MIN
            ? (int) $number
            : $number;
    }

    private function formatNumber(int|float $number): string
    {
        $decimals = floor((float) $number) === (float) $number ? 0 : 2;

        return number_format((float) $number, $decimals, '.', ',');
    }

    private function date(mixed $value, ?string $format): ?string
    {
        if (! $value instanceof DateTimeInterface && (! is_scalar($value) || trim((string) $value) === '')) {
            return null;
        }

        try {
            $date = $value instanceof DateTimeInterface ? Carbon::instance($value) : Carbon::parse((string) $value);
            if (function_exists('verta')) {
                return verta($date)->format($format ?: 'Y/m/d');
            }

            return $date->format($format ?: 'Y-m-d');
        } catch (Throwable) {
            return null;
        }
    }

    private function mediaValue(mixed $value): mixed
    {
        if (! is_array($value)) {
            return $value;
        }

        if (isset($value['id']) && is_scalar($value['id'])) {
            return $value['id'];
        }

        $first = reset($value);

        return is_scalar($first) ? $first : null;
    }

    private function image(mixed $value): ?string
    {
        if ($url = $this->safeUrl($value, false)) {
            return $url;
        }
        if (! is_scalar($value) || $value === '') {
            return null;
        }

        return $this->media->url($value);
    }

    private function url(Model|array $record, array $source, mixed $value): string
    {
        if ($source['route']) {
            return $this->urls->make($record, $source) ?? '#';
        }

        return $this->safeUrl($value, true) ?? '#';
    }

    private function safeUrl(mixed $value, bool $allowAnchor): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim($value);
        if ($allowAnchor && $value === '#') {
            return '#';
        }
        if (preg_match('#^/(?!/)#', $value)) {
            return $value;
        }
        if (! preg_match('#^https?://#i', $value) || ! filter_var($value, FILTER_VALIDATE_URL)) {
            return null;
        }

        return parse_url($value, PHP_URL_HOST) ? $value : null;
    }

    private function isColumn(mixed $column): bool
    {
        return is_string($column) && preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $column);
    }
}
