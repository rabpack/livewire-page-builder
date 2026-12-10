<?php

namespace Elearnac\PageBuilder\Services;

use Illuminate\Support\Collection;
use Throwable;

final class DynamicData
{
    public function __construct(
        private MediaResolver $media,
        private SliderUrlGenerator $urls
    ) {
    }

    public function items(string $source, array $settings): Collection
    {
        if ($source === '' || $source === 'static') {
            return $this->normalize((array) ($settings['items'] ?? []), $settings);
        }

        $definition = config("page-builder.data_sources.{$source}");
        if (! is_array($definition)) {
            return collect();
        }

        $model = data_get($definition, 'model');
        if (! $model || ! class_exists($model)) {
            return collect();
        }

        $query = $model::query();
        foreach ((array) data_get($definition, 'scopes', []) as $scope) {
            if (method_exists($query, $scope)) {
                $query->{$scope}();
            }
        }

        $category = data_get($settings, 'category_id');
        if ($category === '' || $category === null) {
            // The slider blueprint names this one-category filter `category_id`,
            // the cards blueprint names it `category`. Both are the same control,
            // so a card list must honour whichever name its own blueprint uses.
            $category = data_get($settings, 'category');
        }
        if ($category !== '' && $category !== null) {
            $relation = data_get($definition, 'category_relation');
            $categoryColumn = data_get($definition, 'category_key');

            if ($relation) {
                $relationKey = data_get($definition, 'category_relation_key', 'id');
                $query->whereHas($relation, fn ($query) => $query->where($relationKey, $category));
            } elseif ($categoryColumn) {
                $query->where($categoryColumn, $category);
            }
        }

        if (data_get($settings, 'featured_only')) {
            $featuredColumn = data_get($definition, 'featured_key');
            if ($featuredColumn) {
                $query->where($featuredColumn, true);
            }
        }

        foreach (['order' => 'created_at', 'order_column' => 'id'] as $setting => $fallback) {
            $column = data_get($settings, $setting, $fallback);
            if (in_array($column, ['latest', 'oldest', 'title'], true)) {
                $column = $column === 'title' ? (data_get($definition, 'title', 'title')) : 'created_at';
                $query->orderBy($column, $column === 'created_at' && data_get($settings, 'order') === 'oldest' ? 'asc' : 'desc');
                break;
            }
        }

        $limit = max(1, min(100, (int) data_get($settings, 'limit', 8)));
        $records = $query->limit($limit)->get();

        return $this->normalize($records->all(), $settings, $definition);
    }

    private function normalize(array $records, array $settings, array $definition = []): Collection
    {
        return collect($records)->map(function ($record) use ($definition) {
            // Manual (static) items already carry their own keys — preserve them.
            if (is_array($record) && ! ($record instanceof \ArrayAccess)) {
                $item = $record;
                $item['image'] = $this->imageUrl($item['image'] ?? null);
                $item['instructor_image'] = $this->imageUrl($item['instructor_image'] ?? null);
            } else {
            $item = [
                'title' => (string) data_get($record, data_get($definition, 'title', 'title'), ''),
                'text' => (string) data_get($record, data_get($definition, 'text', 'description'), ''),
                'short_text' => (string) data_get($record, data_get($definition, 'short_text', 'short_description'), ''),
                'meta' => (string) data_get($record, data_get($definition, 'meta', ''), ''),
                'price' => (string) data_get($record, data_get($definition, 'price', 'price'), ''),
                'discount' => (string) data_get($record, data_get($definition, 'discount', 'discount'), ''),
                'rating' => (int) data_get($record, data_get($definition, 'rating', 'rating'), 0),
                'instructor' => (string) data_get($record, data_get($definition, 'instructor', 'teacher.name'), ''),
                'instructor_image' => $this->imageUrl(data_get($record, data_get($definition, 'instructor_image', 'teacher.avatar_id'), null)),
                'image' => $this->imageUrl(data_get($record, data_get($definition, 'image', ''), null)),
                'duration' => (string) data_get($record, data_get($definition, 'duration', 'duration'), ''),
                'url' => $this->url($record, $definition),
            ];
            }

            $item['image'] ??= null;
            $item['title'] ??= '';
            $item['text'] ??= '';
            $item['short_text'] ??= '';
            $item['meta'] ??= '';
            $item['price'] ??= '';
            $item['discount'] ??= '';
            $item['rating'] ??= 0;
            $item['instructor'] ??= '';
            $item['instructor_image'] ??= null;
            $item['duration'] ??= '';
            $item['url'] ??= '#';

            // Source rows often store rich HTML (course descriptions) while the
            // cards render text escaped — reduce every text field to plain text.
            foreach (['title', 'text', 'short_text', 'meta'] as $textField) {
                $item[$textField] = $this->plainText($item[$textField]);
            }

            return $item;
        })->filter(fn (array $item) => $item['title'] !== '' || $item['text'] !== '' || $item['image'] !== null || $item['instructor'] !== '' || $item['price'] !== '')->values();
    }

    /**
     * Course/blog rows store rich HTML, but every card renders its text escaped
     * — so tags would show up literally. Reduce a value to readable plain text.
     */
    private function plainText(mixed $value): string
    {
        $text = html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim((string) preg_replace('/\s+/u', ' ', $text));
    }

    public function imageUrl(mixed $value): ?string
    {
        if (is_string($value) && $value !== '' && (str_starts_with($value, 'http') || str_starts_with($value, '/'))) {
            return $value;
        }

        $resolved = $this->media->url($value);
        if ($resolved !== null) {
            return $resolved;
        }

        // Page-builder uploads are stored as paths (`page-builder/images/…`),
        // not site file ids — resolve them through the upload store, so a
        // repeater image picked with the upload widget reaches the page.
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        try {
            return app(AssetStorage::class)->url($value);
        } catch (Throwable) {
            return null;
        }
    }

    private function url($record, array $definition): string
    {
        $generated = $this->urls->make($record, $definition);
        if ($generated !== null) {
            return $generated;
        }

        $attribute = data_get($definition, 'url');
        $url = $attribute ? data_get($record, $attribute) : null;

        return is_string($url) && $url !== '' ? $url : '#';
    }
}
