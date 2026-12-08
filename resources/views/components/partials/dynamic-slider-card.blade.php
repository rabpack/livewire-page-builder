@php
    use Elearnac\PageBuilder\Support\FontAwesomeIcon;
    use Elearnac\PageBuilder\Support\TailwindCatalog;
    use Illuminate\Support\Str;

    $catalog = app(TailwindCatalog::class);
    $priceCalculator = app(\Elearnac\PageBuilder\Services\SliderPriceCalculator::class);
    $safeUrl = static function (mixed $value): string {
        $value = is_string($value) ? trim($value) : '';
        return $value !== '' && (str_starts_with($value, '/') || str_starts_with($value, '#') || preg_match('/^https?:\/\//i', $value)) ? $value : '#';
    };
    $isSpaLink = static function (mixed $value, string $target = '_self') use ($spaLinks): bool {
        if (! $spaLinks || $target !== '_self' || ! is_string($value)) {
            return false;
        }

        return preg_match('#^/(?!/)#', $value) === 1
            || str_starts_with($value, rtrim(url('/'), '/').'/');
    };
@endphp

@foreach ($blocks as $index => $block)
    @php
        $type = (string) ($block['type'] ?? '');
        $settings = (array) ($block['settings'] ?? []);
        $children = (array) ($block['children'] ?? []);
        $childPath = $path.'.'.$index;
        $classes = $catalog->classes($settings);
        $bindField = (string) ($settings['bind_field'] ?? '');
        $boundValue = $bindField !== '' ? ($item[$bindField] ?? '') : '';
        $style = app(\Elearnac\PageBuilder\Services\StyleCompiler::class)->variables($settings, $device);
        $editableAttributes = $editable
            ? 'data-pb-slider-card-element="1" data-pb-select-path="'.htmlspecialchars($childPath, ENT_QUOTES, 'UTF-8').'" onclick="event.preventDefault();event.stopPropagation();window.dispatchEvent(new CustomEvent(\'pb-select\',{detail:{path:this.dataset.pbSelectPath}}))"'
            : '';
    @endphp

    @if ($type === 'container')
        <div class="{{ $classes }}" style="{{ $style }}" data-pb-path="{{ $childPath }}" {!! $editableAttributes !!}>
            @include('page-builder::components.partials.dynamic-slider-card', [
                'blocks' => $children, 'item' => $item, 'path' => $childPath.'.children',
                'pricing' => $pricing, 'editable' => $editable, 'spaLinks' => $spaLinks, 'device' => $device,
                'badgeConfig' => $badgeConfig ?? null,
            ])
        </div>
    @elseif ($type === 'heading')
        @php
            $level = (string) ($settings['level'] ?? 'h3');
            $level = in_array($level, ['h2', 'h3', 'h4', 'h5', 'p', 'div'], true) ? $level : 'h3';
            $value = $bindField !== '' ? $boundValue : ($settings['title'] ?? '');
        @endphp
        <{{ $level }} class="{{ $classes }}" style="{{ $style }}" data-pb-path="{{ $childPath }}" {!! $editableAttributes !!}>{{ $value }}</{{ $level }}>
    @elseif ($type === 'text')
        @if (($settings['value_mode'] ?? '') === 'price')
            <div class="{{ $classes }}" style="{{ $style }}" data-pb-path="{{ $childPath }}" {!! $editableAttributes !!}>
                @include('page-builder::components.partials.dynamic-slider-price', [
                    'item' => $item, 'pricing' => $pricing, 'settings' => $settings,
                    'badge' => $badgeConfig ?? null,
                ])
            </div>
        @else
            @php
                $value = ($settings['value_mode'] ?? 'field') === 'static' || $bindField === ''
                    ? ($settings['body'] ?? '')
                    : $boundValue;
                $limit = (int) ($settings['text_limit'] ?? 0);
                $value = $limit > 0 ? Str::limit(strip_tags((string) $value), $limit, '…') : (string) $value;
            @endphp
            <div class="{{ $classes }}" style="{{ $style }}" data-pb-path="{{ $childPath }}" {!! $editableAttributes !!}>{{ ($settings['prefix'] ?? '').$value.($settings['suffix'] ?? '') }}</div>
        @endif
    @elseif ($type === 'image')
        @php
            $rawImage = $bindField !== '' ? $boundValue : ($settings['image'] ?? null);
            $rawImage = is_array($rawImage) ? ($rawImage[0] ?? null) : $rawImage;
            $image = $bindField !== '' ? $rawImage : app(\Elearnac\PageBuilder\Services\MediaResolver::class)->url($rawImage);
            $altField = (string) ($settings['alt_field'] ?? 'title');
            $alt = (string) ($item[$altField] ?? ($settings['alt'] ?? ($settings['title'] ?? 'تصویر اسلاید')));
            $imageLink = ! empty($settings['link_to_item']) ? $safeUrl($item['url'] ?? '#') : '';
        @endphp
        @if ($image)
            @if ($imageLink !== '' && $imageLink !== '#')
                <a href="{{ $editable ? '#' : $imageLink }}" class="block" data-pb-path="{{ $childPath }}" @if ($isSpaLink($imageLink)) wire:navigate @endif {!! $editableAttributes !!}>
                    <img src="{{ $image }}" alt="{{ $alt }}" loading="lazy" decoding="async" class="{{ $classes }}" style="{{ $style }}">
                </a>
            @else
                <img src="{{ $image }}" alt="{{ $alt }}" loading="lazy" decoding="async" class="{{ $classes }}" style="{{ $style }}" data-pb-path="{{ $childPath }}" {!! $editableAttributes !!}>
            @endif
        @elseif ($editable)
            <div class="grid min-h-24 place-items-center bg-slate-100 text-xs text-slate-400 {{ $classes }}" style="{{ $style }}" data-pb-path="{{ $childPath }}" {!! $editableAttributes !!}>
                <span><i class="far fa-image mb-1 block text-xl"></i>تصویر این فیلد خالی است</span>
            </div>
        @endif
    @elseif ($type === 'button')
        @php
            $label = $bindField !== '' ? $boundValue : ($settings['label'] ?? 'مشاهده');
            $url = ($settings['link_mode'] ?? 'item') === 'item' ? $safeUrl($item['url'] ?? '#') : $safeUrl($settings['link'] ?? '#');
            $target = ($settings['target'] ?? '') === '_blank' ? '_blank' : '_self';
        @endphp
        <a href="{{ $editable ? '#' : $url }}" target="{{ $target }}" @if ($target === '_blank') rel="noopener noreferrer" @endif @if ($isSpaLink($url, $target)) wire:navigate @endif
           class="{{ $classes }}" style="{{ $style }}" data-pb-path="{{ $childPath }}" {!! $editableAttributes !!}>{{ $label }}</a>
    @elseif ($type === 'icon')
        <div class="{{ $classes }}" style="{{ $style }}" data-pb-path="{{ $childPath }}" {!! $editableAttributes !!}>
            <i class="{{ FontAwesomeIcon::normalize($settings['icon'] ?? '') }}" aria-hidden="true"></i>
        </div>
    @elseif ($type === 'divider')
        <hr class="{{ $classes }}" style="{{ $style }}" data-pb-path="{{ $childPath }}" {!! $editableAttributes !!}>
    @elseif ($type === 'spacer')
        <div aria-hidden="true" class="{{ $classes }}" style="{{ $style }}" data-pb-path="{{ $childPath }}" {!! $editableAttributes !!}></div>
    @endif
@endforeach
